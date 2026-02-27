<x-app-layout>
    <x-slot name="title">Detail Pesanan #{{ $order->id }}</x-slot>

    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Detail Pesanan <span class="text-primary">#{{ $order->id }}</span></h3>
                    <p class="text-subtitle text-muted">{{ $order->order_date->format('d F Y, H:i') }}</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('orders.index') }}">Pesanan</a></li>
                            <li class="breadcrumb-item active">#{{ $order->id }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <div class="page-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="row">
                {{-- Status Timeline --}}
                <div class="col-12 mb-4">
                    <div class="card">
                        <div class="card-body">
                            @php
                                $steps = [
                                    ['key' => 'created', 'label' => 'Dibuat', 'icon' => 'pencil-square'],
                                    ['key' => 'processing', 'label' => 'Diproses Dapur', 'icon' => 'fire'],
                                    ['key' => 'ready', 'label' => 'Siap Antar', 'icon' => 'check-circle'],
                                    ['key' => 'awaiting_payment', 'label' => 'Menunggu Bayar', 'icon' => 'cash-coin'],
                                    ['key' => 'completed', 'label' => 'Selesai', 'icon' => 'patch-check'],
                                ];
                                $statusOrder = ['created', 'processing', 'ready', 'delivered', 'awaiting_payment', 'completed', 'cancelled'];
                                $currentIdx  = array_search($order->status, $statusOrder);
                            @endphp

                            @if($order->status === 'cancelled')
                                <div class="text-center py-2">
                                    <span class="badge bg-danger fs-6 px-4 py-2">
                                        <i class="bi bi-x-circle me-1"></i> Pesanan Dibatalkan
                                    </span>
                                </div>
                            @else
                                <div class="d-flex align-items-center justify-content-between">

                                    @foreach($steps as $i => $step)
                                        @php
                                            $stepIdx = array_search($step['key'], $statusOrder);
                                            $isDone  = $stepIdx < $currentIdx;
                                            $isCurr  = $step['key'] === $order->status
                                                || ($order->status === 'delivered' && $step['key'] === 'awaiting_payment');
                                        @endphp

                                        <div class="d-flex align-items-center flex-fill">

                                            <div class="text-center w-100">
                                                <div class="fs-5 py-1
                                                    {{ $isDone ? 'bg-success' : ($isCurr ? 'bg-primary' : 'bg-light border') }}">
                                                    <i class="bi bi-{{ $step['icon'] }}
                                                        {{ $isDone || $isCurr ? 'text-white' : 'text-muted' }}">
                                                    </i>
                                                </div>

                                                <small class="d-block mt-2
                                                    {{ $isCurr ? 'fw-bold text-primary' : ($isDone ? 'text-success' : 'text-muted') }}">
                                                    {{ $step['label'] }}
                                                </small>
                                            </div>

                                            @if($i < count($steps) - 1)
                                                <div class="step-line
                                                    {{ $isDone ? 'bg-success' : 'bg-secondary' }}">
                                                </div>
                                            @endif

                                        </div>

                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Detail Item --}}
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title"><i class="bi bi-list-ul"></i> Item Pesanan</h4>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-striped mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Menu</th>
                                        <th class="text-end">Harga</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($order->details as $i => $detail)
                                        <tr>
                                            <td>{{ $i + 1 }}</td>
                                            <td>{{ $detail->menu->name ?? '(menu dihapus)' }}</td>
                                            <td class="text-end">Rp {{ number_format($detail->menu->price ?? 0, 0, ',', '.') }}</td>
                                            <td class="text-center">{{ $detail->quantity }}</td>
                                            <td class="text-end">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="4" class="text-end fw-bold">Total</td>
                                        <td class="text-end fw-bold text-primary">
                                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Info & Aksi --}}
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title"><i class="bi bi-info-circle"></i> Informasi</h4>
                        </div>
                        <div class="card-body">
                            <dl class="row mb-0">
                                <dt class="col-6">ID Pesanan</dt>
                                <dd class="col-6">#{{ $order->id }}</dd>
                                <dt class="col-6">Dibuat Oleh</dt>
                                <dd class="col-6">{{ $order->creator->name ?? '-' }}</dd>
                                <dt class="col-6">Tanggal</dt>
                                <dd class="col-6">{{ $order->order_date->format('d/m/Y H:i') }}</dd>
                                <dt class="col-6">Status</dt>
                                <dd class="col-6">{!! \App\Http\Controllers\OrderController::statusBadge($order->status) !!}</dd>
                            </dl>

                            @if($order->payment)
                                <hr>
                                <dl class="row mb-0">
                                    <dt class="col-6">Metode Bayar</dt>
                                    <dd class="col-6">{{ strtoupper($order->payment->method ?? '-') }}</dd>
                                    <dt class="col-6">Dibayar</dt>
                                    <dd class="col-6">Rp {{ number_format($order->payment->amount_paid, 0, ',', '.') }}</dd>
                                    <dt class="col-6">Kembalian</dt>
                                    <dd class="col-6">Rp {{ number_format($order->payment->change_amount, 0, ',', '.') }}</dd>
                                </dl>
                            @endif
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    @php $user = auth()->user(); @endphp
                    <div class="card mt-3">
                        <div class="card-body d-grid gap-2">
                            {{-- Koki: Selesai Masak --}}
                            @if($user->isKoki() && $order->status === 'processing')
                                <form action="{{ route('orders.updateStatus', $order->id) }}" method="POST" class="action-form">
                                    @csrf
                                    <input type="hidden" name="status" value="ready">
                                    <button type="button" class="btn btn-success w-100 confirm-action-btn"
                                            data-msg="Tandai pesanan ini selesai dimasak?">
                                        <i class="bi bi-check-circle"></i> Selesai Masak
                                    </button>
                                </form>
                            @endif

                            {{-- Pelayan: Konfirmasi Antar --}}
                            @if(
                                $user->isPelayan()
                                && $order->status === 'ready'
                                // && $order->created_by === $user->id
                                )
                                <form action="{{ route('orders.updateStatus', $order->id) }}" method="POST" class="action-form">
                                    @csrf
                                    <input type="hidden" name="status" value="delivered">
                                    <button type="button" class="btn btn-primary w-100 confirm-action-btn"
                                            data-msg="Konfirmasi makanan telah diantar ke pelanggan?">
                                        <i class="bi bi-truck"></i> Konfirmasi Diantar
                                    </button>
                                </form>
                            @endif

                            {{-- Kasir/Admin: link ke payment --}}
                            @if($user->hasRole(['kasir', 'admin']) && $order->status === 'awaiting_payment')
                                <a href="{{ route('payments.show', $order->payment->id ?? 0) }}" class="btn btn-warning text-dark">
                                    <i class="bi bi-cash-coin"></i> Proses Pembayaran
                                </a>
                            @endif

                            {{-- Cancel --}}
                            @if(
                                $order->canBeCancelled()
                                && ($user->isAdmin()
                                    || $user->isKasir() || ($user->isPelayan()
                                    // && $order->created_by === $user->id
                                )))
                                <form action="{{ route('orders.cancel', $order->id) }}" method="POST" class="cancel-form">
                                    @csrf
                                    <button type="button" class="btn btn-danger w-100 cancel-btn" data-id="{{ $order->id }}">
                                        <i class="bi bi-x-circle"></i> Batalkan Pesanan
                                    </button>
                                </form>
                            @endif

                            <a href="{{ route('orders.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            @if(session('success'))
                Swal.fire({ icon: 'success', title: 'Berhasil!', text: '{{ session('success') }}', timer: 3000, showConfirmButton: false });
            @endif
            @if(session('error'))
                Swal.fire({ icon: 'error', title: 'Gagal!', text: '{{ session('error') }}', timer: 3000, showConfirmButton: false });
            @endif

            $(document).on('click', '.confirm-action-btn', function () {
                const form = $(this).closest('form');
                const msg  = $(this).data('msg');
                Swal.fire({
                    title: 'Konfirmasi Aksi',
                    text: msg,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#435ebe',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Lanjut!',
                    cancelButtonText: 'Batal',
                }).then(r => { if (r.isConfirmed) form.submit(); });
            });

            $(document).on('click', '.cancel-btn', function () {
                const form = $(this).closest('.cancel-form');
                const id   = $(this).data('id');
                Swal.fire({
                    title: 'Batalkan Pesanan?',
                    text: `Pesanan #${id} akan dibatalkan dan tidak bisa dikembalikan.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Batalkan!',
                    cancelButtonText: 'Tutup',
                }).then(r => { if (r.isConfirmed) form.submit(); });
            });
        </script>
    @endpush
</x-app-layout>
