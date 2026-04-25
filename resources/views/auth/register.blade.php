@extends('layouts.app')

@section('title', 'KursKu — Daftar Akun')

@section('content')
<div class="auth-wrap animate">
    <div class="auth-header">
        <div style="font-size:2.5rem; margin-bottom:0.75rem;"></div>
        <h1>Buat Akun <em style="color:var(--accent); font-style:normal;">Baru</em></h1>
        <p>Daftar gratis dan mulai bertransaksi valuta asing</p>
    </div>

    <div class="card">
        <form action="{{ route('register.post') }}?{{ http_build_query(['redirect' => request('redirect')]) }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input
                    type="text"
                    name="name"
                    id="name"
                    placeholder="Nama kamu..."
                    value="{{ old('name') }}"
                    autocomplete="name"
                    required
                >
                @error('name')
                    <div class="input-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    name="email"
                    id="email"
                    placeholder="nama@email.com"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    required
                >
                @error('email')
                    <div class="input-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    name="password"
                    id="password"
                    placeholder="Minimal 6 karakter"
                    autocomplete="new-password"
                    required
                >
                @error('password')
                    <div class="input-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input
                    type="password"
                    name="password_confirmation"
                    id="password_confirmation"
                    placeholder="Ulangi password"
                    autocomplete="new-password"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary">Buat Akun</button>
        </form>
    </div>

    <div class="auth-footer">
        Sudah punya akun?
        <a href="{{ route('login') }}{{ request('redirect') ? '?redirect='.urlencode(request('redirect')) : '' }}">Masuk di sini</a>
    </div>
</div>
@endsection
