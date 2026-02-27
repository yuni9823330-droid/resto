<x-app-layout>
    <x-slot name="title">Daftar Pesanan</x-slot>

    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Daftar Pesanan</h3>
                    <p class="text-subtitle text-muted">
                        @if(auth()->user()->isPelayan())
                            Pesanan yang Anda buat
                        @else
                            Semua pesanan aktif
                        @endif
                    </p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Pesanan</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <div class="page-content">
            <section class="section">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title">Tabel Pesanan</h4>
                        @if(auth()->user()->hasRole(['pelayan', 'admin']))
                            <a href="{{ route('orders.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i> Buat Pesanan
                            </a>
                        @endif
                    </div>
                    <div class="card-body">
                        <table class="table table-striped" id="orders-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Tgl Pesanan</th>
                                    @if(!auth()->user()->isPelayan())
                                        <th>Dibuat Oleh</th>
                                    @endif
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </section>
        </div>
    </div>

    @push('styles')
        <link rel="stylesheet" href="{{ asset('assets/extensions/datatables.net-bs5/css/dataTables.bootstrap5.min.css') }}">
    @endpush

    @push('scripts')
        <script src="{{ asset('assets/extensions/datatables.net/js/jquery.dataTables.min.js') }}"></script>
        <script src="{{ asset('assets/extensions/datatables.net-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
        <script>
            $(document).ready(function () {
                @php $isPelayan = auth()->user()->isPelayan(); @endphp

                const columns = [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'order_date_formatted', name: 'order_date' },
                    @if(!auth()->user()->isPelayan())
                    { data: 'creator_name', name: 'creator_name', orderable: false },
                    @endif
                    { data: 'total_formatted', name: 'total_amount', searchable: false },
                    { data: 'status_badge', name: 'status', searchable: false, orderable: false },
                    { data: 'actions', name: 'actions', orderable: false, searchable: false },
                ];

                $('#orders-table').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: '{{ route('orders.index') }}',
                    columns: columns,
                    pageLength: 10,
                    order: [[1, 'desc']],
                });
            });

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
                    title: 'Konfirmasi',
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
                const form = $(this).closest('form');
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
