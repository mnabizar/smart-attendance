
<div class="mb-3">
    <label class="form-label">Nama Lengkap</label>

    <input type="text"
        name="name"
        class="form-control"
        value="{{ old('name', $user->name ?? '') }}"
        placeholder="Masukkan nama lengkap"
        maxlength="120"
        required>
</div>

<div class="mb-3">
    <label class="form-label">Email</label>

    <input type="email"
        name="email"
        class="form-control"
        value="{{ old('email', $user->email ?? '') }}"
        placeholder="contoh@email.com"
        required>
</div>

<div class="mb-3">
    <label class="form-label">
        Password
        @if(isset($user))
            <small class="text-muted">(Kosongkan jika tidak diubah)</small>
        @endif
    </label>

    <input type="password"
        name="password"
        class="form-control"
        autocomplete="new-password"
        @if(!isset($user)) required @endif>

    <small class="text-muted">
        Password minimal 8 karakter.
    </small>
</div>

<div class="mb-4">
    <label class="form-label">Konfirmasi Password</label>

    <input type="password"
        name="password_confirmation"
        class="form-control"
        autocomplete="new-password"
        @if(!isset($user)) required @endif>
</div>

<button type="submit" class="btn btn-primary">
    {{ $buttonText }}
</button>

<a href="{{ route('accounts.index', ['role' => $role]) }}"
   class="btn btn-secondary">
    Kembali
</a>
