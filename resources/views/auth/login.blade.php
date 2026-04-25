@extends('layouts.app')

@section('title', 'KursKu — Login')

@section('content')
<div class="auth-wrap animate">
    <div class="auth-header">
        <div style="font-size:2.5rem; margin-bottom:0.75rem;">🔐</div>
        <h1>Masuk ke <em style="color:var(--accent); font-style:normal;">KursKu</em></h1>
        <p>Login untuk mulai membeli valuta asing</p>
    </div>

    <div class="card">
        <form action="{{ route('login.post') }}?{{ http_build_query(['redirect' => request('redirect')]) }}" method="POST">
            @csrf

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
                    placeholder="••••••••"
                    autocomplete="current-password"
                    required
                >
                @error('password')
                    <div class="input-error">{{ $message }}</div>
                @enderror
            </div>

            <div style="display:flex; align-items:center; gap:0.6rem; margin-bottom:1rem;">
                <input type="checkbox" name="remember" id="remember" style="width:auto; accent-color:var(--accent);">
                <label for="remember" style="margin:0; text-transform:none; letter-spacing:0; font-size:0.82rem; cursor:pointer;">Ingat saya</label>
            </div>

            <button type="submit" class="btn btn-primary">→ Masuk</button>
        </form>
    </div>

    <div class="auth-footer">
        Belum punya akun?
        <a href="{{ route('register') }}{{ request('redirect') ? '?redirect='.urlencode(request('redirect')) : '' }}">Daftar sekarang</a>
    </div>
</div>
@endsection
