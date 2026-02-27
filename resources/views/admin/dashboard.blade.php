<x-app-layout>
    <x-slot name="title">Dashboard Admin</x-slot>

    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Dashboard</h3>
                    <p class="text-subtitle text-muted">Rekap penjualan & aktivitas sistem hari ini</p>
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
                <div class="col-12 col-sm-6 col-lg-3">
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
                <div class="col-12 col-sm-6 col-lg-3">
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
                                    <h6 class="font-extrabold mb-0">{{ $totalTransaksiHariIni }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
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
                                    <h6 class="font-extrabold mb-0">{{ $activeOrdersCount }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-3 col-lg-12 col-xl-12 col-xxl-3 d-flex justify-content-start">
                                    <div class="stats-icon red mb-2">
                                        <i class="iconly-boldDanger"></i>
                                    </div>
                                </div>
                                <div class="col-md-9 col-lg-12 col-xl-12 col-xxl-9">
                                    <h6 class="text-muted font-semibold">Menu Stok Minimum</h6>
                                    <h6 class="font-extrabold mb-0">{{ $lowStockMenus->count() }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                {{-- Distribusi Status Order --}}
                <div class="col-12 col-lg-6">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Distribusi Status Pesanan</h4>
                        </div>
                        <div class="card-body">
                            @php
                                $statusConfig = [
                                    'created'          => ['label' => 'Dibuat',             'class' => 'bg-secondary'],
                                    'processing'       => ['label' => 'Diproses Dapur',     'class' => 'bg-warning text-dark'],
                                    'ready'            => ['label' => 'Siap Antar',          'class' => 'bg-info text-dark'],
                                    'delivered'        => ['label' => 'Diantar',             'class' => 'bg-primary'],
                                    'awaiting_payment' => ['label' => 'Menunggu Bayar',      'class' => 'bg-warning text-dark'],
                                    'completed'        => ['label' => 'Selesai',             'class' => 'bg-success'],
                                    'cancelled'        => ['label' => 'Dibatalkan',          'class' => 'bg-danger'],
                                ];
                            @endphp
                            <div class="row g-3">
                                @foreach($statusConfig as $key => $cfg)
                                    @php $count = $distribusiStatus[$key] ?? 0; @endphp
                                    <div class="col-6">
                                        <div class="d-flex justify-content-between align-items-center border rounded px-3 py-2">
                                            <span class="badge {{ $cfg['class'] }}">{{ $cfg['label'] }}</span>
                                            <span class="fw-bold fs-5">{{ $count }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="mt-3">
                                <a href="{{ route('orders.index') }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-list-ol me-1"></i> Lihat Semua Pesanan
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Top 5 Menu Terlaris --}}
                <div class="col-12 col-lg-6">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Top 5 Menu Terlaris</h4>
                        </div>
                        <div class="card-body">
                            @if($topMenus->isEmpty())
                                <p class="text-muted text-center py-3">Belum ada data penjualan.</p>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-sm mb-0">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Menu</th>
                                                <th class="text-end">Terjual</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($topMenus as $i => $menu)
                                                <tr>
                                                    <td>
                                                        @if($i === 0)
                                                            <i class="bi bi-trophy-fill text-warning"></i>
                                                        @elseif($i === 1)
                                                            <i class="bi bi-trophy-fill text-secondary"></i>
                                                        @elseif($i === 2)
                                                            <i class="bi bi-trophy-fill" style="color:#cd7f32"></i>
                                                        @else
                                                            {{ $i + 1 }}
                                                        @endif
                                                    </td>
                                                    <td>{{ $menu->name }}</td>
                                                    <td class="text-end fw-bold">{{ $menu->total_terjual }}</td>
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

            {{-- Menu Stok Minimum --}}
            @if($lowStockMenus->isNotEmpty())
                <div class="row">
                    <div class="col-12">
                        <div class="card border-warning">
                            <div class="card-header bg-warning bg-opacity-10">
                                <h4 class="card-title text-warning">
                                    <i class="bi bi-exclamation-triangle me-1"></i>
                                    Peringatan Stok Minimum
                                </h4>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-sm mb-0">
                                        <thead>
                                            <tr>
                                                <th>Nama Menu</th>
                                                <th>Stok</th>
                                                <th>Status</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($lowStockMenus as $menu)
                                                <tr>
                                                    <td>{{ $menu->name }}</td>
                                                    <td>
                                                        <span class="badge {{ $menu->stock === 0 ? 'bg-danger' : 'bg-warning text-dark' }}">
                                                            {{ $menu->stock }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        @if($menu->status === 'out_of_stock')
                                                            <span class="badge bg-warning text-dark">Habis</span>
                                                        @elseif($menu->status === 'active')
                                                            <span class="badge bg-success">Aktif</span>
                                                        @else
                                                            <span class="badge bg-secondary">Nonaktif</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('admin.menus.edit', $menu->id) }}" class="btn btn-sm btn-outline-primary">
                                                            <i class="bi bi-pencil"></i> Update Stok
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
