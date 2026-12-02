@extends('layouts.auth')

@section('content')
    <h1 class="auth-title">Register</h1>
    <p class="auth-subtitle">Daftar sebagai User untuk melakukan booking lapangan.</p>

    @include('partials.flash')

    <form method="post" action="{{ route('register.submit') }}">
        @csrf
        <div class="form-group">
            <label class="form-label" for="name">Nama Lengkap <span style="color:#ef4444">*</span></label>
            <input class="form-control" type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required autocomplete="name">
        </div>
        <div class="inline-grid">
            <div class="form-group">
                <label class="form-label" for="phone">Nomor HP</label>
                <input class="form-control" type="text" id="phone" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" autocomplete="tel">
            </div>
            <div class="form-group">
                <label class="form-label" for="gender">Jenis Kelamin</label>
                <select class="form-control" id="gender" name="gender">
                    <option value="">Pilih</option>
                    <option value="male" @selected(old('gender') === 'male')>Laki-laki</option>
                    <option value="female" @selected(old('gender') === 'female')>Perempuan</option>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label" for="email">Alamat Email <span style="color:#ef4444">*</span></label>
            <input class="form-control" type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autocomplete="email">
        </div>
        <div class="form-group">
            <label class="form-label" for="address">Alamat</label>
            <input class="form-control" type="text" id="address" name="address" value="{{ old('address') }}" placeholder="Masukkan alamat lengkap" autocomplete="street-address">
        </div>
        <div class="form-group">
            <label class="form-label" for="username">Username <span style="color:#ef4444">*</span></label>
            <input class="form-control" type="text" id="username" name="username" value="{{ old('username') }}" placeholder="Pilih username unik" required autocomplete="username">
        </div>
        <div class="form-group">
            <label class="form-label" for="password">Password <span style="color:#ef4444">*</span></label>
            <div class="input-group">
                <input class="form-control" type="password" id="password" name="password" minlength="8" placeholder="Minimal 8 karakter" required autocomplete="new-password" data-password>
                <button class="toggle-password" type="button" data-toggle-password aria-label="Tampilkan password">
                    Lihat
                </button>
            </div>
            <small class="form-hint" id="password-hint">
                Ketentuan password: minimal <strong>8 karakter</strong> (disarankan kombinasi huruf dan angka).
            </small>
        </div>
        <div class="form-group" style="margin-top: 16px;">
            <button class="btn btn-primary" type="submit" style="width: 100%; padding: 10px 16px;">Daftar</button>
        </div>
    </form>

    <script>
        (function () {
            const pwInput = document.getElementById('password');
            const pwHint = document.getElementById('password-hint');
            if (!pwInput || !pwHint) return;

            pwInput.addEventListener('input', function () {
                if (this.value.length >= 8) {
                    pwHint.classList.add('form-hint--valid');
                    pwHint.innerHTML = '&#10003; Panjang password memenuhi syarat (minimal 8 karakter).';
                } else {
                    pwHint.classList.remove('form-hint--valid');
                    pwHint.innerHTML = 'Ketentuan password: minimal <strong>8 karakter</strong> (disarankan kombinasi huruf dan angka).';
                }
            });
        })();
    </script>

    <p class="helper-text">Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a></p>
@endsection
