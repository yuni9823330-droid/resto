{{-- Shared form partial for create & edit --}}
<div class="row">
    <div class="col-md-6">
        <div class="form-group mb-3">
            <label for="name" class="form-label">Nama Menu <span class="text-danger">*</span></label>
            <input
                type="text"
                id="name"
                name="name"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name', $menu->name ?? '') }}"
                placeholder="Contoh: Nasi Goreng Spesial"
                required
            >
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group mb-3">
            <label for="price" class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
            <input
                type="number"
                id="price"
                name="price"
                class="form-control @error('price') is-invalid @enderror"
                value="{{ old('price', $menu->price ?? '') }}"
                min="0"
                step="500"
                placeholder="Contoh: 25000"
                required
            >
            @error('price')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group mb-3">
            <label for="stock" class="form-label">Stok <span class="text-danger">*</span></label>
            <input
                type="number"
                id="stock"
                name="stock"
                class="form-control @error('stock') is-invalid @enderror"
                value="{{ old('stock', $menu->stock ?? 0) }}"
                min="0"
                required
            >
            @error('stock')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group mb-3">
            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
            <select
                id="status"
                name="status"
                class="form-select @error('status') is-invalid @enderror"
                required
            >
                <option value="">-- Pilih Status --</option>
                <option value="active"       {{ old('status', $menu->status ?? '') === 'active'        ? 'selected' : '' }}>Aktif</option>
                <option value="out_of_stock" {{ old('status', $menu->status ?? '') === 'out_of_stock'  ? 'selected' : '' }}>Habis / Stok Kosong</option>
                <option value="inactive"     {{ old('status', $menu->status ?? '') === 'inactive'      ? 'selected' : '' }}>Nonaktif</option>
            </select>
            @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>
