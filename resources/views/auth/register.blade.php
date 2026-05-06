@extends('layout')

@section('title', 'Register | Bekasi Care')

@section('content')

<style>
    *, *::before, *::after { box-sizing: border-box; }

    .register-page {
        min-height: 82vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 3rem 1.5rem;
    }

    .register-shell {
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
        .register-shell { grid-template-columns: 1fr; }
        .register-info  { display: none; }
    }

    /* ── Left info panel ── */
    .register-info {
        background: #fff9f7;
        border-right: 1px solid #f5c0ac;
        padding: 3.5rem 3rem;
        display: flex;
        flex-direction: column;
        gap: 2.25rem;
    }

    .register-info__brand {
        display: flex;
        align-items: center;
        gap: 0.625rem;
    }

    .register-info__logo {
        width: 36px;
        height: 36px;
        background: #e55d3c;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .register-info__logo svg {
        width: 18px;
        height: 18px;
        stroke: #fff;
        fill: none;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .register-info__brand-name {
        font-size: 1rem;
        font-weight: 700;
        color: #1a1a1a;
    }

    .register-info__brand-name span {
        font-weight: 400;
        color: #888;
        font-size: 0.825rem;
        display: block;
        margin-top: -2px;
    }

    .register-info__title {
        font-size: 1.4rem;
        font-weight: 700;
        color: #1a1a1a;
        line-height: 1.45;
        margin: 0;
    }

    .register-info__desc {
        font-size: 0.9rem;
        color: #666;
        line-height: 1.75;
        margin: 0.5rem 0 0;
    }

    .register-info__points {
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
    .register-form-panel {
        padding: 3.5rem 3.25rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    @media (max-width: 480px) {
        .register-form-panel { padding: 2rem 1.5rem; }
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

    .register-form-panel h2 {
        font-size: 1.75rem;
        font-weight: 700;
        color: #1a1a1a;
        margin: 0 0 0.4rem;
        line-height: 1.3;
    }

    .register-form-panel .subtitle {
        font-size: 0.925rem;
        color: #777;
        margin: 0 0 2rem;
        line-height: 1.6;
    }

    /* ── Alert ── */
    .alert {
        border-radius: 10px;
        padding: 0.75rem 1rem;
        font-size: 0.85rem;
        margin-bottom: 1.25rem;
        line-height: 1.6;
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

    /* ── Password row ── */
    .field-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }

    @media (max-width: 560px) {
        .field-row { grid-template-columns: 1fr; }
    }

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

    /* ── Login hint ── */
    .login-hint {
        text-align: center;
        font-size: 0.85rem;
        color: #888;
        margin: 0;
        line-height: 1.6;
    }

    .login-hint a {
        color: #e55d3c;
        text-decoration: none;
        font-weight: 600;
    }

    .login-hint a:hover { text-decoration: underline; }
</style>

<div class="register-page">
    <div class="register-shell">

        <!-- ── Left info panel ── -->
        <div class="register-info">
            <div class="register-info__brand">
                <div class="register-info__logo">
                    <svg viewBox="0 0 24 24"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                </div>
                <div class="register-info__brand-name">
                    Bekasi Care
                    <span>PSC 119</span>
                </div>
            </div>

            <div>
                <h2 class="register-info__title">Buat akun untuk akses pelaporan yang lebih praktis.</h2>
                <p class="register-info__desc">Registrasi membantu Anda menyimpan identitas dasar untuk penggunaan berikutnya dan memberi struktur yang lebih baik pada pelaporan yang masuk ke sistem.</p>
            </div>

            <div class="register-info__points">
                <div class="info-point">
                    <div class="info-point__icon">
                        <svg viewBox="0 0 24 24"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                    </div>
                    <div class="info-point__text">
                        <strong>Form lebih cepat</strong>
                        <p>Setelah akun aktif, proses masuk ke sistem menjadi lebih ringkas saat membutuhkan akses kembali.</p>
                    </div>
                </div>
                <div class="info-point">
                    <div class="info-point__icon">
                        <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                    </div>
                    <div class="info-point__text">
                        <strong>Data lebih rapi</strong>
                        <p>Informasi pelapor tersimpan sebagai user system yang terhubung dengan riwayat laporan Anda.</p>
                    </div>
                </div>
                <div class="info-point">
                    <div class="info-point__icon">
                        <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    </div>
                    <div class="info-point__text">
                        <strong>Akun aman & terpusat</strong>
                        <p>Gunakan satu akun yang sama untuk semua keperluan akses sistem Bekasi Care.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── Right form panel ── -->
        <div class="register-form-panel">
            <span class="eyebrow">Buat akun</span>
            <h2>Daftar pengguna baru</h2>
            <p class="subtitle">Lengkapi data berikut untuk membuat akun Bekasi Care.</p>

            @if ($errors->any())
                <div class="alert alert--danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="/register" method="POST">
                @csrf

                <div class="field">
                    <label for="name">Nama Lengkap</label>
                    <input type="text" id="name" name="name"
                           value="{{ old('name') }}"
                           placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email"
                           value="{{ old('email') }}"
                           placeholder="nama@email.com" required>
                </div>

                <div class="field-row">
                    <div class="field">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password"
                               placeholder="Minimal 8 karakter" required>
                    </div>
                    <div class="field">
                        <label for="password_confirmation">Konfirmasi Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               placeholder="Ulangi password" required>
                    </div>
                </div>

                <button type="submit" class="btn-primary">Daftar Sekarang</button>

                <div class="form-divider"><span>sudah punya akun?</span></div>

                <p class="login-hint"><a href="/login">Masuk di sini</a> — gunakan akun yang sudah terdaftar.</p>
            </form>
        </div>

    </div>
</div>

@endsection