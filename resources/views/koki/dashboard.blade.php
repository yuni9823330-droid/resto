<x-app-layout>
    <x-slot name="title">Dashboard Koki</x-slot>

    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Dashboard Dapur</h3>
                    <p class="text-subtitle text-muted">Antrian masakan yang perlu diproses</p>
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
                <div class="col-12 col-sm-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-3 col-lg-12 col-xl-12 col-xxl-3 d-flex justify-content-start">
                                    <div class="stats-icon orange mb-2">
                                        <i class="iconly-boldTime-Circle"></i>
                                    </div>
                                </div>
                                <div class="col-md-9 col-lg-12 col-xl-12 col-xxl-9">
                                    <h6 class="text-muted font-semibold">Antrian Masak Hari Ini</h6>
                                    <h6 class="font-extrabold mb-0">{{ $totalAntrianHariIni }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-3 col-lg-12 col-xl-12 col-xxl-3 d-flex justify-content-start">
                                    <div class="stats-icon green mb-2">
                                        <i class="iconly-boldShield-Done"></i>
                                    </div>
                                </div>
                                <div class="col-md-9 col-lg-12 col-xl-12 col-xxl-9">
                                    <h6 class="text-muted font-semibold">Selesai Dimasak Hari Ini</h6>
                                    <h6 class="font-extrabold mb-0">{{ $selesaiHariIni }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Antrian Masak --}}
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4 class="card-title">
                                <i class="bi bi-fire me-1 text-warning"></i>
                                Antrian Masak Aktif
                            </h4>
                            <a href="{{ route('orders.index') }}" class="btn btn-sm btn-outline-secondary">Lihat Semua</a>
                        </div>
                        <div class="card-body">
                            @if($antrianMasak->isEmpty())
                                <div class="text-muted text-center py-4">
                                    <i class="bi bi-emoji-smile fs-2 text-success"></i>
                                    <p class="mb-0">Tidak ada antrian masak. Dapur kosong!</p>
                                </div>
                            @else
                                <div class="row g-3">
                                    @foreach($antrianMasak as $order)
                                        <div class="col-12 col-md-6 col-lg-4">
                                            <div class="card border {{ $order->status === 'processing' ? 'border-warning' : 'border-secondary' }} h-100">
                                                <div class="card-header py-2 {{ $order->status === 'processing' ? 'bg-warning bg-opacity-10' : '' }}">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <span class="fw-bold">#{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</span>
                                                        @if($order->status === 'processing')
                                                            <span class="badge bg-warning text-dark">Sedang Dimasak</span>
                                                        @else
                                                            <span class="badge bg-secondary">Menunggu</span>
                                                        @endif
                                                    </div>
                                                    <small class="text-muted">{{ $order->order_date->format('H:i') }} · {{ $order->creator->name }}</small>
                                                </div>
                                                <div class="card-body py-2">
                                                    <ul class="list-unstyled mb-0">
                                                        @foreach($order->details as $detail)
                                                            <li class="d-flex justify-content-between small">
                                                                <span>{{ $detail->menu->name }}</span>
                                                                <span class="fw-semibold">×{{ $detail->quantity }}</span>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                                <div class="card-footer py-2">
                                                    <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary w-100">
                                                        <i class="bi bi-eye me-1"></i> Detail & Update
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
