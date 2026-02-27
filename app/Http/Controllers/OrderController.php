<?php

namespace App\Http\Controllers;

use App\Exceptions\InvalidStateTransitionException;
use App\Http\Requests\StoreOrderRequest;
use App\Models\Menu;
use App\Models\Order;
use App\Services\OrderService;
use Yajra\DataTables\Facades\DataTables;

class OrderController extends Controller
{
    public function __construct(private OrderService $orderService) {}

    /**
     * Tampilkan daftar pesanan berdasarkan role user.
     * - Pelayan  : pesanan yang ia buat sendiri
     * - Koki     : semua pesanan berstatus "processing"
     * - Kasir/Admin : semua pesanan (DataTables)
     */
    public function index()
    {
        $user = auth()->user();

        if (request()->ajax()) {
            $query = Order::with('creator')->latest();

            if ($user->isPelayan()) {
                // $query->where('created_by', $user->id);
            } elseif ($user->isKoki()) {
                $query->where('status', Order::STATUS_PROCESSING);
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('creator_name', fn ($o) => $o->creator->name ?? '-')
                ->addColumn('total_formatted', fn ($o) => 'Rp '.number_format($o->total_amount, 0, ',', '.'))
                ->addColumn('order_date_formatted', fn ($o) => $o->order_date->format('d/m/Y H:i'))
                ->addColumn('status_badge', fn ($o) => self::statusBadge($o->status))
                ->addColumn('actions', fn ($o) => $this->rowActions($o, $user))
                ->rawColumns(['status_badge', 'actions'])
                ->make(true);
        }

        if ($user->isKoki()) {
            return view('koki.orders.index');
        }

        return view('orders.index');
    }

    public function create()
    {
        $user = auth()->user();

        if (! $user->hasRole(['pelayan', 'admin'])) {
            return redirect()->route('dashboard')
                ->with('error', 'Anda tidak memiliki akses untuk membuat pesanan.');
        }

        $menus = Menu::active()->orderBy('name')->get();

        return view('orders.create', compact('menus'));
    }

    public function store(StoreOrderRequest $request)
    {
        try {
            $order = $this->orderService->createOrder(auth()->user(), $request->validated()['items']);

            return redirect()->route('orders.show', $order->id)
                ->with('success', "Pesanan #{$order->id} berhasil dibuat dan sedang diproses dapur.");
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(Order $order)
    {
        $user = auth()->user();

        // if ($user->isPelayan() && $order->created_by !== $user->id) {
        //     return redirect()->route('orders.index')
        //         ->with('error', 'Anda tidak memiliki akses ke pesanan ini.');
        // }

        $order->load(['details.menu', 'creator', 'payment']);

        return view('orders.show', compact('order'));
    }

    /**
     * Update status order via FSM.
     * Setiap role hanya boleh melakukan transisi tertentu.
     */
    public function updateStatus(Order $order)
    {
        $user = auth()->user();
        $newStatus = request('status');

        $allowed = $this->allowedTransitions($user);

        if (! in_array($newStatus, $allowed)) {
            return redirect()->back()
                ->with('error', 'Anda tidak memiliki izin untuk melakukan aksi ini.');
        }

        if (! $order->canTransitionTo($newStatus)) {
            return redirect()->back()
                ->with('error', "Pesanan tidak bisa berpindah ke status [{$newStatus}] dari status [{$order->status}].");
        }

        try {
            $this->orderService->transitionTo($order, $newStatus);
            $label = self::statusLabel($order->fresh()->status);

            return redirect()->back()->with('success', "Status pesanan diperbarui menjadi: {$label}.");
        } catch (InvalidStateTransitionException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Batalkan pesanan (validasi state & role di service).
     */
    public function cancel(Order $order)
    {
        $user = auth()->user();

        if (! $user->hasRole(['pelayan', 'kasir', 'admin'])) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses.');
        }

        try {
            $this->orderService->cancelOrder($order, $user);

            return redirect()->route('orders.index')
                ->with('success', "Pesanan #{$order->id} berhasil dibatalkan.");
        } catch (InvalidStateTransitionException|\Illuminate\Auth\Access\AuthorizationException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    // ---------------------------------------------------------------------------
    // Helpers
    // ---------------------------------------------------------------------------

    /** Status yang boleh di-set oleh masing-masing role */
    private function allowedTransitions(\App\Models\User $user): array
    {
        return match ($user->role) {
            'koki' => [Order::STATUS_READY],
            'pelayan' => [Order::STATUS_DELIVERED],    // delivered → auto awaiting_payment
            'kasir', 'admin' => [Order::STATUS_COMPLETED],
            default => [],
        };
    }

    private function rowActions(Order $order, \App\Models\User $user): string
    {
        $html = '<a href="'.route('orders.show', $order->id).'" class="btn btn-sm btn-info text-white mb-1">
                    <i class="bi bi-eye"></i> Detail
                 </a> ';

        // Koki: Selesai Masak
        if ($user->isKoki() && $order->status === Order::STATUS_PROCESSING) {
            $html .= self::actionForm(route('orders.updateStatus', $order->id), 'ready', 'success', 'check-circle', 'Selesai Masak', $order->id, 'Tandai pesanan ini selesai dimasak?');
        }

        // Pelayan: Konfirmasi Antar
        if ($user->isPelayan() && $order->status === Order::STATUS_READY && $order->created_by === $user->id) {
            $html .= self::actionForm(route('orders.updateStatus', $order->id), 'delivered', 'primary', 'truck', 'Konfirmasi Antar', $order->id, 'Konfirmasi makanan telah diantar ke pelanggan?');
        }

        // Cancel
        $canCancel = $order->canBeCancelled()
            && ($user->isAdmin() || $user->isKasir() || ($user->isPelayan() && $order->created_by === $user->id));

        if ($canCancel) {
            $html .= '
                <form action="'.route('orders.cancel', $order->id).'" method="POST" class="d-inline">
                    '.csrf_field().'
                    <button type="button" class="btn btn-sm btn-danger mb-1 cancel-btn" data-id="'.$order->id.'">
                        <i class="bi bi-x-circle"></i> Batal
                    </button>
                </form>';
        }

        return $html;
    }

    private static function actionForm(string $url, string $status, string $color, string $icon, string $label, int $orderId, string $confirmMsg): string
    {
        return '
            <form action="'.$url.'" method="POST" class="d-inline">
                '.csrf_field().'
                <input type="hidden" name="status" value="'.$status.'">
                <button type="button" class="btn btn-sm btn-'.$color.' mb-1 confirm-action-btn"
                        data-id="'.$orderId.'"
                        data-msg="'.$confirmMsg.'">
                    <i class="bi bi-'.$icon.'"></i> '.$label.'
                </button>
            </form>';
    }

    public static function statusBadge(string $status): string
    {
        $map = [
            Order::STATUS_CREATED => '<span class="badge bg-secondary">Dibuat</span>',
            Order::STATUS_PROCESSING => '<span class="badge bg-primary">Diproses</span>',
            Order::STATUS_READY => '<span class="badge bg-info text-dark">Siap</span>',
            Order::STATUS_DELIVERED => '<span class="badge bg-warning text-dark">Diantar</span>',
            Order::STATUS_AWAITING_PAYMENT => '<span class="badge bg-orange text-white" style="background:#fd7e14">Menunggu Bayar</span>',
            Order::STATUS_COMPLETED => '<span class="badge bg-success">Selesai</span>',
            Order::STATUS_CANCELLED => '<span class="badge bg-danger">Dibatalkan</span>',
        ];

        return $map[$status] ?? "<span class=\"badge bg-secondary\">$status</span>";
    }

    public static function statusLabel(string $status): string
    {
        return [
            Order::STATUS_CREATED => 'Dibuat',
            Order::STATUS_PROCESSING => 'Diproses',
            Order::STATUS_READY => 'Siap Antar',
            Order::STATUS_DELIVERED => 'Diantar',
            Order::STATUS_AWAITING_PAYMENT => 'Menunggu Pembayaran',
            Order::STATUS_COMPLETED => 'Selesai',
            Order::STATUS_CANCELLED => 'Dibatalkan',
        ][$status] ?? $status;
    }
}
