<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>

    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Dashboard</h3>
                    <p class="text-subtitle text-muted">Selamat datang, {{ auth()->user()->name }}!</p>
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
            {{-- KPI Cards --}}
            <div class="row">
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
                                    <h6 class="text-muted font-semibold">Pesanan Hari Ini</h6>
                                    <h6 class="font-extrabold mb-0">{{ $pesananHariIni }}</h6>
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
                                    <div class="stats-icon orange mb-2">
                                        <i class="iconly-boldTime-Circle"></i>
                                    </div>
                                </div>
                                <div class="col-md-9 col-lg-12 col-xl-12 col-xxl-9">
                                    <h6 class="text-muted font-semibold">Pesanan Aktif</h6>
                                    <h6 class="font-extrabold mb-0">{{ $pesananAktif->count() }}</h6>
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
                                        <i class="iconly-boldShield-Done"></i>
                                    </div>
                                </div>
                                <div class="col-md-9 col-lg-12 col-xl-12 col-xxl-9">
                                    <h6 class="text-muted font-semibold">Selesai Hari Ini</h6>
                                    <h6 class="font-extrabold mb-0">{{ $pesananSelesaiHariIni }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Pesanan Aktif --}}
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4 class="card-title">Pesanan Aktif Saya</h4>
                            <a href="{{ route('orders.create') }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-plus-circle"></i> Buat Pesanan
                            </a>
                        </div>
                        <div class="card-body">
                            @if($pesananAktif->isEmpty())
                                <div class="text-muted text-center py-3">
                                    <i class="bi bi-inbox fs-2 mb-2"></i>
                                    <p class="mb-0">Tidak ada pesanan aktif.</p>
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>No. Pesanan</th>
                                                <th>Item</th>
                                                <th>Total</th>
                                                <th>Status</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($pesananAktif as $order)
                                                @php
                                                    $statusMap = [
                                                        'created'          => '<span class="badge bg-secondary">Dibuat</span>',
                                                        'processing'       => '<span class="badge bg-warning text-dark">Diproses Dapur</span>',
                                                        'ready'            => '<span class="badge bg-info text-dark">Siap Antar</span>',
                                                        'delivered'        => '<span class="badge bg-primary">Diantar</span>',
                                                        'awaiting_payment' => '<span class="badge bg-warning text-dark">Menunggu Bayar</span>',
                                                    ];
                                                @endphp
                                                <tr>
                                                    <td><a href="{{ route('orders.show', $order->id) }}">#{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</a></td>
                                                    <td>{{ $order->details->count() }} item</td>
                                                    <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                                    <td>{!! $statusMap[$order->status] ?? $order->status !!}</td>
                                                    <td>
                                                        <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary">
                                                            <i class="bi bi-eye"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <div class="mt-2">
                                    <a href="{{ route('orders.index') }}" class="btn btn-sm btn-outline-secondary">Lihat Semua Pesanan</a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
