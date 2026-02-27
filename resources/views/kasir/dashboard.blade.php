<x-app-layout>
    <x-slot name="title">Dashboard Kasir</x-slot>

    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Dashboard Kasir</h3>
                    <p class="text-subtitle text-muted">Tagihan menunggu pembayaran & rekap hari ini</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <div class="page-content">
            {{-- KPI --}}
            <div class="row">
                <div class="col-12 col-sm-4">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-3 col-lg-12 col-xl-12 col-xxl-3 d-flex justify-content-start">
                                    <div class="stats-icon red mb-2">
                                        <i class="iconly-boldDanger"></i>
                                    </div>
                                </div>
                                <div class="col-md-9 col-lg-12 col-xl-12 col-xxl-9">
                                    <h6 class="text-muted font-semibold">Menunggu Pembayaran</h6>
                                    <h6 class="font-extrabold mb-0">{{ $menungguPembayaran->count() }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-4">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-3 col-lg-12 col-xl-12 col-xxl-3 d-flex justify-content-start">
                                    <div class="stats-icon green mb-2">
                                        <i class="iconly-boldWallet"></i>
                                    </div>
                                </div>
                                <div class="col-md-9 col-lg-12 col-xl-12 col-xxl-9">
                                    <h6 class="text-muted font-semibold">Penjualan Hari Ini</h6>
                                    <h6 class="font-extrabold mb-0">Rp {{ number_format($totalPenjualanHariIni, 0, ',', '.') }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-4">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-3 col-lg-12 col-xl-12 col-xxl-3 d-flex justify-content-start">
                                    <div class="stats-icon blue mb-2">
                                        <i class="iconly-boldPaper"></i>
                                    </div>
                                </div>
                                <div class="col-md-9 col-lg-12 col-xl-12 col-xxl-9">
                                    <h6 class="text-muted font-semibold">Transaksi Selesai Hari Ini</h6>
                                    <h6 class="font-extrabold mb-0">{{ $transaksiHariIni }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tagihan Menunggu --}}
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4 class="card-title">
                                <i class="bi bi-cash-coin me-1 text-warning"></i>
                                Tagihan Menunggu Pembayaran
                            </h4>
                            <a href="{{ route('payments.index') }}" class="btn btn-sm btn-outline-secondary">Lihat Semua</a>
                        </div>
                        <div class="card-body">
                            @if($menungguPembayaran->isEmpty())
                                <div class="text-muted text-center py-4">
                                    <i class="bi bi-check-circle fs-2 mb-2 text-success"></i>
                                    <p class="mb-0">Semua tagihan sudah dibayar!</p>
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>No. Pesanan</th>
                                                <th>Pelayan</th>
                                                <th>Total Tagihan</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($menungguPembayaran as $payment)
                                                <tr>
                                                    <td>
                                                        <span class="fw-semibold">#{{ str_pad($payment->order_id, 4, '0', STR_PAD_LEFT) }}</span>
                                                    </td>
                                                    <td>{{ $payment->order->creator->name ?? '-' }}</td>
                                                    <td class="fw-bold text-primary">
                                                        Rp {{ number_format($payment->order->total_amount, 0, ',', '.') }}
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('payments.show', $payment->id) }}" class="btn btn-sm btn-primary">
                                                            <i class="bi bi-cash-coin me-1"></i> Proses
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
