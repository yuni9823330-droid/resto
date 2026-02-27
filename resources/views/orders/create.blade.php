<x-app-layout>
    <x-slot name="title">Buat Pesanan</x-slot>

    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Buat Pesanan Baru</h3>
                    <p class="text-subtitle text-muted">Pilih menu dan tentukan jumlahnya</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('orders.index') }}">Pesanan</a></li>
                            <li class="breadcrumb-item active">Buat</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <div class="page-content">
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form action="{{ route('orders.store') }}" method="POST" id="order-form">
                @csrf
                <div class="row">
                    {{-- Daftar Menu --}}
                    <div class="col-lg-7">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title"><i class="bi bi-journal-text"></i> Pilih Menu</h4>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <input type="text" id="menu-search" class="form-control" placeholder="Cari nama menu...">
                                </div>
                                <div class="row g-3" id="menu-list">
                                    @foreach ($menus as $menu)
                                        <div class="col-md-6 menu-card-wrapper" data-name="{{ strtolower($menu->name) }}">
                                            <div class="card border h-100 menu-card" data-id="{{ $menu->id }}"
                                                 data-name="{{ $menu->name }}" data-price="{{ $menu->price }}">
                                                <div class="card-body p-3">
                                                    <div class="d-flex justify-content-between align-items-start">
                                                        <div>
                                                            <h6 class="fw-bold mb-1">{{ $menu->name }}</h6>
                                                            <span class="text-success fw-semibold">
                                                                Rp {{ number_format($menu->price, 0, ',', '.') }}
                                                            </span>
                                                        </div>
                                                        <span class="badge bg-light text-dark">Stok: {{ $menu->stock }}</span>
                                                    </div>
                                                    <div class="mt-2 d-flex align-items-center gap-2 qty-control" style="display:none !important">
                                                        <button type="button" class="btn btn-sm btn-outline-secondary qty-minus">−</button>
                                                        <span class="qty-display fw-bold">0</span>
                                                        <button type="button" class="btn btn-sm btn-outline-primary qty-plus">+</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                @if($menus->isEmpty())
                                    <div class="alert alert-warning">Tidak ada menu aktif saat ini.</div>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Ringkasan Pesanan --}}
                    <div class="col-lg-5">
                        <div class="card sticky-top" style="top: 20px;">
                            <div class="card-header">
                                <h4 class="card-title"><i class="bi bi-receipt"></i> Ringkasan Pesanan</h4>
                            </div>
                            <div class="card-body">
                                <div id="order-summary-empty" class="text-muted text-center py-3">
                                    <i class="bi bi-cart3 fs-2"></i>
                                    <p class="mt-2">Belum ada item dipilih</p>
                                </div>
                                <div id="order-summary-list"></div>
                                <hr id="order-summary-divider" class="d-none">
                                <div id="order-total-row" class="d-flex justify-content-between fw-bold fs-5 d-none">
                                    <span>Total</span>
                                    <span id="order-total">Rp 0</span>
                                </div>
                            </div>
                            <div class="card-footer">
                                <div id="form-items-container"></div>
                                <button type="submit" class="btn btn-primary w-100" id="submit-btn" disabled>
                                    <i class="bi bi-send"></i> Kirim Pesanan
                                </button>
                                <a href="{{ route('orders.index') }}" class="btn btn-secondary w-100 mt-2">
                                    <i class="bi bi-arrow-left"></i> Batal
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            const selectedItems = {}; // { menu_id: { name, price, qty } }
            const formatRp = n => 'Rp ' + n.toLocaleString('id-ID');

            // Search filter
            $('#menu-search').on('input', function () {
                const q = $(this).val().toLowerCase();
                $('.menu-card-wrapper').each(function () {
                    $(this).toggle($(this).data('name').includes(q));
                });
            });

            // Click on menu card
            $(document).on('click', '.menu-card', function () {
                const id    = $(this).data('id');
                const name  = $(this).data('name');
                const price = parseFloat($(this).data('price'));

                if (selectedItems[id]) return; // already added, use +/-

                selectedItems[id] = { name, price, qty: 1 };
                $(this).addClass('border-primary');
                $(this).find('.qty-control').css('display', 'flex !important').show();
                $(this).find('.qty-display').text(1);
                renderSummary();
            });

            // Qty minus
            $(document).on('click', '.qty-minus', function (e) {
                e.stopPropagation();
                const card = $(this).closest('.menu-card');
                const id   = card.data('id');
                if (!selectedItems[id]) return;

                selectedItems[id].qty--;
                if (selectedItems[id].qty <= 0) {
                    delete selectedItems[id];
                    card.removeClass('border-primary');
                    card.find('.qty-control').hide();
                    card.find('.qty-display').text(0);
                } else {
                    card.find('.qty-display').text(selectedItems[id].qty);
                }
                renderSummary();
            });

            // Qty plus
            $(document).on('click', '.qty-plus', function (e) {
                e.stopPropagation();
                const card = $(this).closest('.menu-card');
                const id   = card.data('id');
                if (!selectedItems[id]) return;
                selectedItems[id].qty++;
                card.find('.qty-display').text(selectedItems[id].qty);
                renderSummary();
            });

            function renderSummary() {
                const ids = Object.keys(selectedItems);
                const container = $('#order-summary-list');
                const formContainer = $('#form-items-container');

                container.empty();
                formContainer.empty();

                if (ids.length === 0) {
                    $('#order-summary-empty').show();
                    $('#order-summary-divider').addClass('d-none');
                    $('#order-total-row').addClass('d-none');
                    $('#submit-btn').prop('disabled', true);
                    return;
                }

                $('#order-summary-empty').hide();
                $('#order-summary-divider').removeClass('d-none');
                $('#order-total-row').removeClass('d-none');
                $('#submit-btn').prop('disabled', false);

                let total = 0;
                ids.forEach((id, idx) => {
                    const item    = selectedItems[id];
                    const subtotal = item.price * item.qty;
                    total += subtotal;

                    container.append(`
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <span class="fw-semibold">${item.name}</span><br>
                                <small class="text-muted">${item.qty} × ${formatRp(item.price)}</small>
                            </div>
                            <span>${formatRp(subtotal)}</span>
                        </div>
                    `);

                    // Hidden form inputs
                    formContainer.append(`<input type="hidden" name="items[${idx}][menu_id]" value="${id}">`);
                    formContainer.append(`<input type="hidden" name="items[${idx}][quantity]" value="${item.qty}">`);
                });

                $('#order-total').text(formatRp(total));
            }
        </script>
    @endpush
</x-app-layout>
