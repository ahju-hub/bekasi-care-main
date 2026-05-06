@extends('layout')

@section('title', 'Login | Bekasi Care')

@section('content')

<style>
    *, *::before, *::after { box-sizing: border-box; }

    /* ── Page wrapper ── */
    .login-page {
        min-height: 82vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 3rem 1.5rem;
      
    }

    .login-shell {
        display: grid;
        grid-template-columns: 1fr 1fr;
        width: 100%;
        max-width: 1100px;
        background: #fff;
        border: 1px solid rgba(0,0,0,.09);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 4px 32px rgba(0,0,0,.07);
    }

    @media (max-width: 700px) {
        .login-shell { grid-template-columns: 1fr; }
        .login-info   { display: none; }
    }

    /* ── Left info panel ── */
    .login-info {
        background: #fff9f7;
        border-right: 1px solid #f5c0ac;
        padding: 3.5rem 3rem;
        display: flex;
        flex-direction: column;
        gap: 2.25rem;
    }

    .login-info__brand {
        display: flex;
        align-items: center;
        gap: 0.625rem;
    }

    .login-info__logo {
        width: 36px;
        height: 36px;
        background: #e55d3c;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .login-info__logo svg {
        width: 18px;
        height: 18px;
        stroke: #fff;
        fill: none;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .login-info__brand-name {
        font-size: 1rem;
        font-weight: 700;
        color: #1a1a1a;
    }

    .login-info__brand-name span {
        font-weight: 400;
        color: #888;
        font-size: 0.825rem;
        display: block;
        margin-top: -2px;
    }

    .login-info__title {
        font-size: 1.4rem;
        font-weight: 700;
        color: #1a1a1a;
        line-height: 1.45;
        margin: 0;
    }

    .login-info__desc {
        font-size: 0.9rem;
        color: #666;
        line-height: 1.75;
        margin: 0.5rem 0 0;
    }

    .login-info__points {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        margin-top: auto;
    }

    .info-point {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
    }

    .info-point__icon {
        width: 38px;
        height: 38px;
        min-width: 38px;
        background: #fff;
        border: 1px solid #f5c0ac;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-top: 1px;
    }

    .info-point__icon svg {
        width: 17px;
        height: 17px;
        stroke: #e55d3c;
        fill: none;
        stroke-width: 1.75;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .info-point__text strong {
        display: block;
        font-size: 0.875rem;
        font-weight: 600;
        color: #1a1a1a;
        margin-bottom: 0.2rem;
    }

    .info-point__text p {
        font-size: 0.825rem;
        color: #777;
        line-height: 1.6;
        margin: 0;
    }

    /* ── Right form panel ── */
    .login-form-panel {
        padding: 3.5rem 3.25rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    @media (max-width: 480px) {
        .login-form-panel { padding: 2rem 1.5rem; }
    }

    .eyebrow {
        display: inline-block;
        font-size: 0.7rem;
        font-weight: 600;
        letter-spacing: 0.09em;
        text-transform: uppercase;
        color: #e55d3c;
        margin-bottom: 0.5rem;
    }

    .login-form-panel h2 {
        font-size: 1.75rem;
        font-weight: 700;
        color: #1a1a1a;
        margin: 0 0 0.4rem;
        line-height: 1.3;
    }

    .login-form-panel .subtitle {
        font-size: 0.925rem;
        color: #777;
        margin: 0 0 2.25rem;
        line-height: 1.6;
    }

    /* ── Alerts ── */
    .alert {
        border-radius: 10px;
        padding: 0.75rem 1rem;
        font-size: 0.85rem;
        margin-bottom: 1.25rem;
        line-height: 1.6;
    }

    .alert--success {
        background: #f0faf4;
        border: 1px solid #a8d9bb;
        color: #2a6b43;
    }

    .alert--danger {
        background: #fff5f4;
        border: 1px solid #f5b8b0;
        color: #a83228;
    }

    .alert ul { margin: 0; padding-left: 1.1rem; }
    .alert ul li { margin-top: 0.2rem; }

    /* ── Fields ── */
    .field {
        display: flex;
        flex-direction: column;
        gap: 0.4rem;
        margin-bottom: 1.125rem;
    }

    .field label {
        font-size: 0.825rem;
        font-weight: 600;
        color: #333;
    }

    .field input {
        width: 100%;
        padding: 0.8rem 1rem;
        border: 1px solid #d5d5d5;
        border-radius: 9px;
        font-size: 0.95rem;
        color: #1a1a1a;
        background: #fff;
        transition: border-color .15s, box-shadow .15s;
        outline: none;
        font-family: inherit;
    }

    .field input::placeholder { color: #bbb; }

    .field input:focus {
        border-color: #e55d3c;
        box-shadow: 0 0 0 3px rgba(229,93,60,.12);
    }

    /* ── Options row ── */
    .login-options {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .checkbox-label {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.825rem;
        color: #555;
        cursor: pointer;
        user-select: none;
    }

    .checkbox-label input[type="checkbox"] {
        width: 15px;
        height: 15px;
        accent-color: #e55d3c;
        cursor: pointer;
    }

    .text-link {
        font-size: 0.825rem;
        color: #e55d3c;
        text-decoration: none;
        font-weight: 500;
    }

    .text-link:hover { text-decoration: underline; }

    /* ── Button ── */
    .btn-primary {
        width: 100%;
        background: #e55d3c;
        color: #fff;
        border: none;
        border-radius: 9px;
        padding: 0.9rem 1.5rem;
        font-size: 0.975rem;
        font-weight: 600;
        cursor: pointer;
        transition: background .15s, transform .1s;
        font-family: inherit;
        margin-bottom: 1.25rem;
        letter-spacing: 0.01em;
    }

    .btn-primary:hover  { background: #cf4e2e; }
    .btn-primary:active { transform: scale(0.98); }

    /* ── Divider ── */
    .form-divider {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1.125rem;
    }

    .form-divider::before,
    .form-divider::after {
        content: '';
        flex: 1;
        height: 1px;
        background: rgba(0,0,0,.08);
    }

    .form-divider span {
        font-size: 0.75rem;
        color: #bbb;
        white-space: nowrap;
    }

    /* ── Register hint ── */
    .register-hint {
        text-align: center;
        font-size: 0.85rem;
        color: #888;
        margin: 0;
        line-height: 1.6;
    }

    .register-hint a {
        color: #e55d3c;
        text-decoration: none;
        font-weight: 600;
    }

    .register-hint a:hover { text-decoration: underline; }
</style>

<div class="login-page">
    <div class="login-shell">

        <!-- ── Left info panel ── -->
        <div class="login-info">
            <div class="login-info__brand">
                <div class="login-info__logo">
                    <svg viewBox="0 0 24 24"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                </div>
                <div class="login-info__brand-name">
                    Bekasi Care
                    <span>PSC 119</span>
                </div>
            </div>

            <div>
                <h2 class="login-info__title">Masuk untuk mengelola laporan dan koordinasi darurat.</h2>
                <p class="login-info__desc">Platform pelaporan darurat terpadu untuk warga Kabupaten Bekasi. Akses data laporan, pantau status, dan percepat koordinasi.</p>
            </div>

            <div class="login-info__points">
                <div class="info-point">
                    <div class="info-point__icon">
                        <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><path d="M14 14h7v7"/></svg>
                    </div>
                    <div class="info-point__text">
                        <strong>Dashboard admin</strong>
                        <p>Pantau seluruh laporan warga, buka detail kejadian, dan kelola data pengaduan.</p>
                    </div>
                </div>
                <div class="info-point">
                    <div class="info-point__icon">
                        <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    </div>
                    <div class="info-point__text">
                        <strong>Akun aman & terpusat</strong>
                        <p>Gunakan satu akun yang sama untuk login kapan saja tanpa registrasi ulang.</p>
                    </div>
                </div>
                <div class="info-point">
                    <div class="info-point__icon">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                    </div>
                    <div class="info-point__text">
                        <strong>Siaga koordinasi 24/7</strong>
                        <p>Sistem selalu aktif untuk menerima dan meneruskan laporan darurat kapan pun.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── Right form panel ── -->
        <div class="login-form-panel">
            <span class="eyebrow">Login akun</span>
            <h2>Masuk ke Bekasi Care</h2>
            <p class="subtitle">Gunakan email dan password yang sudah terdaftar.</p>

            @if (session('success'))
                <div class="alert alert--success">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert--danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="/login" method="POST">
                @csrf

                <div class="field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email"
                           value="{{ old('email') }}"
                           placeholder="nama@email.com" required>
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password"
                           placeholder="Masukkan password" required>
                </div>

                <div class="login-options">
                    <label class="checkbox-label">
                        <input type="checkbox" name="remember" value="1">
                        <span>Ingat sesi login saya</span>
                    </label>
                    <a href="/forgot-password" class="text-link">Lupa password?</a>
                </div>

                <button type="submit" class="btn-primary">Masuk</button>

                <div class="form-divider"><span>belum punya akun?</span></div>

                <p class="register-hint"><a href="/register">Daftar sekarang</a> — gratis dan hanya butuh beberapa detik.</p>
            </form>
        </div>

    </div>
</div>

@endsection