<x-app-layout>
    <x-slot name="title">Detail Pembayaran #{{ $payment->id }}</x-slot>

    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Detail Pembayaran</h3>
                    <p class="text-subtitle text-muted">Pesanan #{{ str_pad($payment->order_id, 4, '0', STR_PAD_LEFT) }}</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('payments.index') }}">Pembayaran</a></li>
                            <li class="breadcrumb-item active">#{{ $payment->id }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <div class="page-content">
            <div class="row">
                {{-- Ringkasan Pesanan --}}
                <div class="col-md-7">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4 class="card-title mb-0">Rincian Pesanan</h4>
                            <a href="{{ route('orders.show', $payment->order_id) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-box-arrow-up-right"></i> Lihat Pesanan
                            </a>
                        </div>
                        <div class="card-body">
                            <dl class="row mb-3">
                                <dt class="col-sm-4">No. Pesanan</dt>
                                <dd class="col-sm-8">#{{ str_pad($payment->order_id, 4, '0', STR_PAD_LEFT) }}</dd>

                                <dt class="col-sm-4">Pelayan</dt>
                                <dd class="col-sm-8">{{ $payment->order->creator->name ?? '-' }}</dd>

                                <dt class="col-sm-4">Tanggal</dt>
                                <dd class="col-sm-8">{{ $payment->order->order_date->format('d M Y, H:i') }}</dd>
                            </dl>

                            <table class="table table-sm table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Menu</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($payment->order->details as $detail)
                                        <tr>
                                            <td>{{ $detail->menu->name ?? 'Menu dihapus' }}</td>
                                            <td class="text-center">{{ $detail->quantity }}</td>
                                            <td class="text-end">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="table-light fw-bold">
                                        <td colspan="2" class="text-end">Total Tagihan</td>
                                        <td class="text-end">Rp {{ number_format($payment->order->total_amount, 0, ',', '.') }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Form Pembayaran / Hasil --}}
                <div class="col-md-5">
                    @if($payment->isPaid())
                        {{-- Sudah lunas — tampilkan kembalian --}}
                        <div class="card border-success">
                            <div class="card-header bg-success text-white">
                                <h4 class="card-title mb-0"><i class="bi bi-patch-check me-1"></i> Pembayaran Lunas</h4>
                            </div>
                            <div class="card-body">
                                @if(session('kembalian') !== null)
                                    <div class="alert alert-success text-center py-4 mb-3">
                                        <p class="mb-1 text-muted">Total Kembalian</p>
                                        <h2 class="fw-bold text-success mb-0">
                                            Rp {{ number_format(session('kembalian'), 0, ',', '.') }}
                                        </h2>
                                    </div>
                                @endif

                                <dl class="row mt-2">
                                    <dt class="col-sm-5">Metode</dt>
                                    <dd class="col-sm-7">{{ strtoupper($payment->method) }}</dd>

                                    <dt class="col-sm-5">Dibayar</dt>
                                    <dd class="col-sm-7">Rp {{ number_format($payment->amount_paid, 0, ',', '.') }}</dd>

                                    <dt class="col-sm-5">Kembalian</dt>
                                    <dd class="col-sm-7">Rp {{ number_format($payment->change_amount, 0, ',', '.') }}</dd>

                                    <dt class="col-sm-5">Diproses oleh</dt>
                                    <dd class="col-sm-7">{{ $payment->processor->name ?? '-' }}</dd>
                                </dl>
                            </div>
                        </div>
                    @elseif($payment->isFailed())
                        <div class="card border-danger">
                            <div class="card-header bg-danger text-white">
                                <h4 class="card-title mb-0"><i class="bi bi-x-circle me-1"></i> Pembayaran Gagal</h4>
                            </div>
                            <div class="card-body">
                                <p class="text-muted">Pembayaran untuk pesanan ini gagal atau dibatalkan.</p>
                            </div>
                        </div>
                    @else
                        {{-- Belum lunas — tampilkan form --}}
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title mb-0">
                                    <i class="bi bi-cash-coin me-1"></i> Proses Pembayaran
                                </h4>
                            </div>
                            <div class="card-body">
                                @if(session('error'))
                                    <div class="alert alert-danger alert-dismissible fade show">
                                        <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                @endif

                                <div class="alert alert-info mb-3">
                                    <strong>Total Tagihan:</strong>
                                    <span class="float-end fs-5 fw-bold">
                                        Rp {{ number_format($payment->order->total_amount, 0, ',', '.') }}
                                    </span>
                                </div>

                                <form action="{{ route('payments.process', $payment->id) }}" method="POST" id="payment-form">
                                    @csrf

                                    <div class="mb-3">
                                        <label for="method" class="form-label fw-semibold">Metode Pembayaran <span class="text-danger">*</span></label>
                                        <select name="method" id="method" class="form-select @error('method') is-invalid @enderror" required>
                                            <option value="" disabled selected>-- Pilih metode --</option>
                                            <option value="cash" {{ old('method') === 'cash' ? 'selected' : '' }}>Cash</option>
                                            <option value="transfer" {{ old('method') === 'transfer' ? 'selected' : '' }}>Transfer</option>
                                            <option value="qris" {{ old('method') === 'qris' ? 'selected' : '' }}>QRIS</option>
                                        </select>
                                        @error('method')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-4">
                                        <label for="amount_paid" class="form-label fw-semibold">Uang Diterima (Rp) <span class="text-danger">*</span></label>
                                        <input
                                            type="number"
                                            name="amount_paid"
                                            id="amount_paid"
                                            class="form-control @error('amount_paid') is-invalid @enderror"
                                            min="{{ $payment->order->total_amount }}"
                                            step="500"
                                            value="{{ old('amount_paid') }}"
                                            placeholder="Masukkan jumlah uang..."
                                            required
                                        >
                                        @error('amount_paid')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text" id="change-preview"></div>
                                    </div>

                                    <button type="submit" class="btn btn-success w-100" id="pay-btn">
                                        <i class="bi bi-check-circle me-1"></i> Konfirmasi Pembayaran
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // Live kembalian preview
            const totalAmount = {{ $payment->order->total_amount ?? 0 }};
            const amountInput = document.getElementById('amount_paid');
            const changePreview = document.getElementById('change-preview');

            if (amountInput) {
                amountInput.addEventListener('input', function () {
                    const paid = parseFloat(this.value) || 0;
                    const change = paid - totalAmount;
                    if (paid === 0) {
                        changePreview.textContent = '';
                    } else if (change < 0) {
                        changePreview.innerHTML = '<span class="text-danger"><i class="bi bi-exclamation-triangle"></i> Kurang Rp ' + numberFormat(Math.abs(change)) + '</span>';
                    } else {
                        changePreview.innerHTML = '<span class="text-success"><i class="bi bi-arrow-return-left"></i> Kembalian: Rp ' + numberFormat(change) + '</span>';
                    }
                });
            }

            function numberFormat(n) {
                return n.toLocaleString('id-ID');
            }

            // SweetAlert session messages
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: '{{ session('success') }}',
                    timer: 3000,
                    showConfirmButton: false
                });
            @endif
            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: '{{ session('error') }}',
                });
            @endif
        </script>
    @endpush
</x-app-layout>
