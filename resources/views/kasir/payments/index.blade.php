<x-app-layout>
    <x-slot name="title">Pembayaran</x-slot>

    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Pembayaran</h3>
                    <p class="text-subtitle text-muted">Daftar semua transaksi pembayaran</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Pembayaran</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <div class="page-content">
            <section class="section">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Daftar Pembayaran</h4>
                    </div>
                    <div class="card-body">
                        <table class="table table-striped" id="payments-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>No. Pesanan</th>
                                    <th>Pelayan</th>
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
                $('#payments-table').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: '{{ route('payments.index') }}',
                    columns: [
                        { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                        { data: 'order_info', name: 'order_id' },
                        { data: 'pelayan', name: 'pelayan', searchable: false, orderable: false },
                        { data: 'total', name: 'total', searchable: false, orderable: false },
                        { data: 'status_badge', name: 'status', searchable: false, orderable: false },
                        { data: 'actions', name: 'actions', orderable: false, searchable: false },
                    ],
                    pageLength: 10,
                    order: [[0, 'desc']],
                });
            });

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
                    timer: 3000,
                    showConfirmButton: false
                });
            @endif
        </script>
    @endpush
</x-app-layout>
