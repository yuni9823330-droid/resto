{{-- Shared form fields for create & edit --}}

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row">
    {{-- Nama --}}
    <div class="col-12 col-md-6 mb-3">
        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
        <input
            type="text"
            name="name"
            class="form-control @error('name') is-invalid @enderror"
            value="{{ old('name', $user?->name) }}"
            placeholder="Nama lengkap"
            required
        >
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    {{-- Username --}}
    <div class="col-12 col-md-6 mb-3">
        <label class="form-label">Username <span class="text-danger">*</span></label>
        <input
            type="text"
            name="username"
            class="form-control @error('username') is-invalid @enderror"
            value="{{ old('username', $user?->username) }}"
            placeholder="username"
            required
        >
        @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    {{-- Email --}}
    <div class="col-12 col-md-6 mb-3">
        <label class="form-label">Email <span class="text-danger">*</span></label>
        <input
            type="email"
            name="email"
            class="form-control @error('email') is-invalid @enderror"
            value="{{ old('email', $user?->email) }}"
            placeholder="email@example.com"
            required
        >
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    {{-- Password --}}
    <div class="col-12 col-md-6 mb-3">
        <label class="form-label">
            Password
            @if($user) <span class="text-muted small">(kosongkan jika tidak diubah)</span> @else <span class="text-danger">*</span> @endif
        </label>
        <div class="input-group">
            <input
                type="password"
                name="password"
                id="passwordInput"
                class="form-control @error('password') is-invalid @enderror"
                placeholder="{{ $user ? 'Kosongkan jika tidak diubah' : 'Minimal 8 karakter' }}"
                {{ $user ? '' : 'required' }}
            >
            <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                <i class="bi bi-eye" id="toggleIcon"></i>
            </button>
        </div>
        @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
    </div>

    {{-- Role --}}
    <div class="col-12 col-md-6 mb-3">
        <label class="form-label">Role <span class="text-danger">*</span></label>
        <select
            name="role"
            class="form-select @error('role') is-invalid @enderror"
            {{ ($user && $user->id === auth()->id()) ? 'disabled' : '' }}
            required
        >
            <option value="">— Pilih Role —</option>
            @foreach($roles as $role)
                <option
                    value="{{ $role }}"
                    {{ old('role', $user?->role) === $role ? 'selected' : '' }}
                >
                    {{ ucfirst($role) }}
                </option>
            @endforeach
        </select>
        @if($user && $user->id === auth()->id())
            {{-- Kirim nilai asli jika field disabled (disabled fields tidak terkirim) --}}
            <input type="hidden" name="role" value="{{ $user->role }}">
        @endif
        @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    {{-- Status Aktif (hanya pada edit) --}}
    @if($user)
        <div class="col-12 col-md-6 mb-3">
            <label class="form-label">Status <span class="text-danger">*</span></label>
            <select
                name="is_active"
                class="form-select @error('is_active') is-invalid @enderror"
                {{ $user->id === auth()->id() ? 'disabled' : '' }}
            >
                <option value="1" {{ old('is_active', $user->is_active ? '1' : '0') === '1' ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ old('is_active', $user->is_active ? '1' : '0') === '0' ? 'selected' : '' }}>Nonaktif</option>
            </select>
            @if($user->id === auth()->id())
                <input type="hidden" name="is_active" value="1">
                <small class="text-muted">Tidak bisa menonaktifkan akun sendiri.</small>
            @endif
            @error('is_active') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    @else
        {{-- Saat create, is_active selalu true --}}
        <input type="hidden" name="is_active" value="1">
    @endif
</div>

@push('scripts')
    <script>
        document.getElementById('togglePassword')?.addEventListener('click', function () {
            const input = document.getElementById('passwordInput');
            const icon = document.getElementById('toggleIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        });
    </script>
@endpush
