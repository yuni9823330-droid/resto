<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePaymentRequest;
use App\Models\Payment;
use App\Services\PaymentService;
use Yajra\DataTables\Facades\DataTables;

class PaymentController extends Controller
{
    public function __construct(private PaymentService $paymentService) {}

    public function index()
    {
        if (request()->ajax()) {
            $payments = Payment::with(['order.creator'])->latest()
                ->select('payments.*');

            return DataTables::of($payments)
                ->addIndexColumn()
                ->addColumn('order_info', fn ($row) => '#'.str_pad($row->order_id, 4, '0', STR_PAD_LEFT))
                ->addColumn('pelayan', fn ($row) => $row->order->creator->name ?? '-')
                ->addColumn('total', fn ($row) => 'Rp '.number_format($row->order->total_amount ?? 0, 0, ',', '.'))
                ->addColumn('status_badge', function ($row) {
                    $map = [
                        Payment::STATUS_UNPAID => '<span class="badge bg-warning text-dark">Belum Bayar</span>',
                        Payment::STATUS_PROCESSING => '<span class="badge bg-info text-dark">Diproses</span>',
                        Payment::STATUS_PAID => '<span class="badge bg-success">Lunas</span>',
                        Payment::STATUS_FAILED => '<span class="badge bg-danger">Gagal</span>',
                    ];

                    return $map[$row->status] ?? $row->status;
                })
                ->addColumn('actions', function ($row) {
                    $btn = '<a href="'.route('payments.show', $row->id).'" class="btn btn-sm btn-primary">
                        <i class="bi bi-eye"></i> Detail
                    </a>';

                    return $btn;
                })
                ->rawColumns(['status_badge', 'actions'])
                ->make(true);
        }

        return view('kasir.payments.index');
    }

    public function show(Payment $payment)
    {
        $payment->load(['order.creator', 'order.details.menu', 'processor']);

        return view('kasir.payments.show', compact('payment'));
    }

    public function process(StorePaymentRequest $request, Payment $payment)
    {
        try {
            $this->paymentService->process($payment, $request->validated(), $request->user());

            $change = $payment->fresh()->change_amount;

            return redirect()->route('payments.show', $payment->id)
                ->with('success', 'Pembayaran berhasil diproses.')
                ->with('kembalian', $change);
        } catch (\RuntimeException $e) {
            return redirect()->back()
                ->with('error', $e->getMessage())
                ->withInput();
        }
    }
}
