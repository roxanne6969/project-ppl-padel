@extends('layouts.app')

@section('content')
    <div class="db-page-header">
        <div>
            <div class="db-page-eyebrow">Akun Member</div>
            <h1 class="db-page-title">Edit Profil</h1>
            <p class="db-page-desc">Perbarui informasi pribadi dan keamanan akun Anda.</p>
        </div>
        <div class="db-page-badge db-badge-user">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            User
        </div>
    </div>

    @include('partials.flash')

    <div class="db-card">
        <div class="db-card-header">
            <div class="db-card-title">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                Informasi Profil
            </div>
        </div>

        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PUT')

            <div class="db-form-grid">
                <div class="db-form-group">
                    <label class="db-label" for="name">Nama Lengkap <span style="color:#ef4444">*</span></label>
                    <input class="db-input" type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required autocomplete="name">
                </div>

                <div class="db-form-group">
                    <label class="db-label" for="username">Username <span style="color:#ef4444">*</span></label>
                    <input class="db-input" type="text" id="username" name="username" value="{{ old('username', $user->username) }}" required autocomplete="username">
                </div>

                <div class="db-form-group">
                    <label class="db-label" for="email">Alamat Email <span style="color:#ef4444">*</span></label>
                    <input class="db-input" type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required autocomplete="email">
                </div>

                <div class="db-form-group">
                    <label class="db-label" for="phone">Nomor HP</label>
                    <input class="db-input" type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="08xxxxxxxxxx" autocomplete="tel">
                </div>

                <div class="db-form-group">
                    <label class="db-label" for="gender">Jenis Kelamin</label>
                    <select class="db-input" id="gender" name="gender">
                        <option value="">Pilih</option>
                        <option value="male" @selected(old('gender', $user->gender) === 'male')>Laki-laki</option>
                        <option value="female" @selected(old('gender', $user->gender) === 'female')>Perempuan</option>
                    </select>
                </div>

                <div class="db-form-group">
                    <label class="db-label" for="address">Alamat</label>
                    <input class="db-input" type="text" id="address" name="address" value="{{ old('address', $user->address) }}" placeholder="Masukkan alamat lengkap" autocomplete="street-address">
                </div>

                <div class="db-form-group">
                    <label class="db-label" for="password">Password Baru (Opsional)</label>
                    <div class="input-group">
                        <input class="db-input" type="password" id="password" name="password" minlength="8" placeholder="Kosongkan jika tidak ingin mengganti" autocomplete="new-password" data-password>
                        <button class="toggle-password" type="button" data-toggle-password aria-label="Tampilkan password">Lihat</button>
                    </div>
                    <small class="form-hint">Ketentuan password: minimal <strong>8 karakter</strong> (disarankan kombinasi huruf dan angka).</small>
                </div>

                <div class="db-form-group">
                    <label class="db-label" for="password_confirmation">Konfirmasi Password Baru</label>
                    <div class="input-group">
                        <input class="db-input" type="password" id="password_confirmation" name="password_confirmation" minlength="8" placeholder="Ulangi password baru" autocomplete="new-password" data-password>
                        <button class="toggle-password" type="button" data-toggle-password aria-label="Tampilkan konfirmasi password">Lihat</button>
                    </div>
                </div>
            </div>

            <div style="padding: 0 16px 16px; display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                <button type="submit" class="db-btn db-btn-primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    Simpan Perubahan
                </button>
                <a href="{{ route('dashboard') }}" class="db-btn db-btn-teal-outline">Kembali ke Dashboard</a>
            </div>
        </form>
    </div>
@endsection
