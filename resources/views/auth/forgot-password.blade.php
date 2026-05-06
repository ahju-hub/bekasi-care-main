@extends('layout')

@section('title', 'Lupa Password | Bekasi Care')

@section('content')

<style>
    *, *::before, *::after { box-sizing: border-box; }

    .forgot-page {
        min-height: 82vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 3rem 1.5rem;
    }

    .forgot-shell {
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
        .forgot-shell { grid-template-columns: 1fr; }
        .forgot-info  { display: none; }
    }

    /* ── Left info panel ── */
    .forgot-info {
        background: #fff9f7;
        border-right: 1px solid #f5c0ac;
        padding: 3.5rem 3rem;
        display: flex;
        flex-direction: column;
        gap: 2.25rem;
    }

    .forgot-info__brand {
        display: flex;
        align-items: center;
        gap: 0.625rem;
    }

    .forgot-info__logo {
        width: 36px;
        height: 36px;
        background: #e55d3c;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .forgot-info__logo svg {
        width: 18px;
        height: 18px;
        stroke: #fff;
        fill: none;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .forgot-info__brand-name {
        font-size: 1rem;
        font-weight: 700;
        color: #1a1a1a;
    }

    .forgot-info__brand-name span {
        font-weight: 400;
        color: #888;
        font-size: 0.825rem;
        display: block;
        margin-top: -2px;
    }

    .forgot-info__title {
        font-size: 1.4rem;
        font-weight: 700;
        color: #1a1a1a;
        line-height: 1.45;
        margin: 0;
    }

    .forgot-info__desc {
        font-size: 0.9rem;
        color: #666;
        line-height: 1.75;
        margin: 0.5rem 0 0;
    }

    .forgot-info__points {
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
    .forgot-form-panel {
        padding: 3.5rem 3.25rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    @media (max-width: 480px) {
        .forgot-form-panel { padding: 2rem 1.5rem; }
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

    .forgot-form-panel h2 {
        font-size: 1.75rem;
        font-weight: 700;
        color: #1a1a1a;
        margin: 0 0 0.4rem;
        line-height: 1.3;
    }

    .forgot-form-panel .subtitle {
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

    /* ── Back hint ── */
    .back-hint {
        text-align: center;
        font-size: 0.85rem;
        color: #888;
        margin: 0;
        line-height: 1.6;
    }

    .back-hint a {
        color: #e55d3c;
        text-decoration: none;
        font-weight: 600;
    }

    .back-hint a:hover { text-decoration: underline; }
</style>

<div class="forgot-page">
    <div class="forgot-shell">

        <!-- ── Left info panel ── -->
        <div class="forgot-info">
            <div class="forgot-info__brand">
                <div class="forgot-info__logo">
                    <svg viewBox="0 0 24 24"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                </div>
                <div class="forgot-info__brand-name">
                    Bekasi Care
                    <span>PSC 119</span>
                </div>
            </div>

            <div>
                <h2 class="forgot-info__title">Atur ulang password akun Bekasi Care Anda.</h2>
                <p class="forgot-info__desc">Gunakan email yang sudah terdaftar, lalu buat password baru agar bisa masuk kembali ke sistem pelaporan.</p>
            </div>

            <div class="forgot-info__points">
                <div class="info-point">
                    <div class="info-point__icon">
                        <svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    </div>
                    <div class="info-point__text">
                        <strong>Email terdaftar</strong>
                        <p>Pastikan email sesuai dengan akun yang pernah dibuat di Bekasi Care.</p>
                    </div>
                </div>
                <div class="info-point">
                    <div class="info-point__icon">
                        <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    </div>
                    <div class="info-point__text">
                        <strong>Password baru</strong>
                        <p>Gunakan minimal 8 karakter agar keamanan akun tetap terjaga dengan baik.</p>
                    </div>
                </div>
                <div class="info-point">
                    <div class="info-point__icon">
                        <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    </div>
                    <div class="info-point__text">
                        <strong>Akses kembali</strong>
                        <p>Setelah password diperbarui, Anda bisa langsung masuk ke sistem seperti biasa.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── Right form panel ── -->
        <div class="forgot-form-panel">
            <span class="eyebrow">Lupa password</span>
            <h2>Buat password baru</h2>
            <p class="subtitle">Isi email akun dan password baru yang ingin digunakan.</p>

            @if ($errors->any())
                <div class="alert alert--danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="/forgot-password" method="POST">
                @csrf

                <div class="field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email"
                           value="{{ old('email') }}"
                           placeholder="nama@email.com" required>
                </div>

                <div class="field-row">
                    <div class="field">
                        <label for="password">Password Baru</label>
                        <input type="password" id="password" name="password"
                               placeholder="Minimal 8 karakter" required>
                    </div>
                    <div class="field">
                        <label for="password_confirmation">Konfirmasi Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               placeholder="Ulangi password baru" required>
                    </div>
                </div>

                <button type="submit" class="btn-primary">Simpan Password Baru</button>

                <div class="form-divider"><span>sudah ingat password?</span></div>

                <p class="back-hint"><a href="/login">Kembali ke halaman login</a></p>
            </form>
        </div>

    </div>
</div>

@endsection