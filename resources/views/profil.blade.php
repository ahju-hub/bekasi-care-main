@extends('layout')

@section('title', 'Profil Layanan | Bekasi Care')

@section('content')

<style>
    *, *::before, *::after { box-sizing: border-box; }

    .page-wrapper {
        max-width: 1120px;
        margin: 0 auto;
        padding: 0 1.5rem;
    }

    /* ── Hero ── */
    .hero {
        padding: 4rem 0 3rem;
        border-bottom: 1px solid rgba(0,0,0,.08);
    }

    .hero__inner {
        display: grid;
        grid-template-columns: 1fr 320px;
        gap: 3rem;
        align-items: center;
    }

    @media (max-width: 820px) {
        .hero__inner { grid-template-columns: 1fr; }
    }

    .eyebrow {
        display: inline-block;
        font-size: 0.75rem;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #e55d3c;
        margin-bottom: 0.75rem;
    }

    .hero__title {
        font-size: clamp(1.5rem, 3vw, 2.1rem);
        font-weight: 700;
        line-height: 1.35;
        color: #1a1a1a;
        margin: 0 0 1rem;
    }

    .hero__lead {
        font-size: 1rem;
        line-height: 1.75;
        color: #555;
        margin: 0;
        max-width: 560px;
    }

    /* ── Status card ── */
    .status-card {
        background: #fff9f7;
        border: 1px solid #f5c0ac;
        border-radius: 14px;
        padding: 1.375rem 1.5rem;
    }

    .status-card__label {
        display: block;
        font-size: 0.7rem;
        font-weight: 600;
        letter-spacing: 0.07em;
        text-transform: uppercase;
        color: #e55d3c;
        margin-bottom: 0.5rem;
    }

    .status-card strong {
        display: block;
        font-size: 0.975rem;
        font-weight: 700;
        color: #1a1a1a;
        line-height: 1.45;
        margin-bottom: 0.6rem;
    }

    .status-card p {
        font-size: 0.825rem;
        color: #666;
        line-height: 1.65;
        margin: 0;
    }

    /* ── Feature section ── */
    .content-section {
        padding: 3.5rem 0 5rem;
    }

    .section-intro {
        text-align: center;
        margin-bottom: 2.5rem;
    }

    .section-intro h2 {
        font-size: 1.35rem;
        font-weight: 700;
        color: #1a1a1a;
        margin: 0.3rem 0 0.5rem;
    }

    .section-intro p {
        font-size: 0.9rem;
        color: #666;
        margin: 0;
    }

    /* ── Feature grid ── */
    .feature-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.25rem;
    }

    @media (max-width: 760px) {
        .feature-grid { grid-template-columns: 1fr; }
    }

    @media (min-width: 480px) and (max-width: 760px) {
        .feature-grid { grid-template-columns: 1fr 1fr; }
    }

    .feature-card {
        background: #fff;
        border: 1px solid rgba(0,0,0,.09);
        border-radius: 16px;
        padding: 1.625rem 1.5rem;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        transition: box-shadow .2s, transform .2s;
    }

    .feature-card:hover {
        box-shadow: 0 6px 24px rgba(0,0,0,.07);
        transform: translateY(-2px);
    }

    .feature-card__icon {
        width: 42px;
        height: 42px;
        background: #fff4f1;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 0.25rem;
    }

    .feature-card__icon svg {
        width: 20px;
        height: 20px;
        stroke: #e55d3c;
        fill: none;
        stroke-width: 1.75;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .feature-card h2 {
        font-size: 1rem;
        font-weight: 700;
        color: #1a1a1a;
        margin: 0;
        line-height: 1.4;
    }

    .feature-card p {
        font-size: 0.865rem;
        color: #666;
        line-height: 1.7;
        margin: 0;
    }
</style>

<div class="page-wrapper">

    <!-- ── Hero ── -->
    <section class="hero">
        <div class="hero__inner">
            <div>
                <span class="eyebrow">Profil layanan</span>
                <h1 class="hero__title">Bekasi Care PSC 119 hadir untuk mempercepat penerimaan laporan dan koordinasi penanganan darurat.</h1>
                <p class="hero__lead">Platform ini dirancang sebagai titik masuk digital untuk warga yang membutuhkan bantuan pada situasi kesehatan darurat, kecelakaan, maupun kejadian mendesak lain yang memerlukan tindak lanjut cepat.</p>
            </div>

            <aside>
                <div class="status-card">
                    <span class="status-card__label">Fokus utama</span>
                    <strong>Pelaporan ringkas, data jelas, koordinasi lebih cepat</strong>
                    <p>Antarmuka dibuat sederhana agar masyarakat bisa mengirim informasi penting tanpa proses yang membingungkan.</p>
                </div>
            </aside>
        </div>
    </section>

    <!-- ── Features ── -->
    <section class="content-section">
        <div class="feature-grid">

            <article class="feature-card">
                <div class="feature-card__icon">
                    <svg viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
                </div>
                <span class="eyebrow">Misi</span>
                <h2>Membantu warga melapor dengan cepat</h2>
                <p>Menyediakan formulir pelaporan yang mudah dipahami agar informasi awal yang dibutuhkan petugas dapat terkumpul secara konsisten.</p>
            </article>

            <article class="feature-card">
                <div class="feature-card__icon">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg>
                </div>
                <span class="eyebrow">Cakupan</span>
                <h2>Layanan untuk kebutuhan darurat</h2>
                <p>Meliputi pelaporan kejadian seperti darurat medis, kecelakaan, dan kebakaran yang membutuhkan respons atau koordinasi lanjutan.</p>
            </article>

            <article class="feature-card">
                <div class="feature-card__icon">
                    <svg viewBox="0 0 24 24"><rect x="5" y="2" width="14" height="20" rx="2"/><path d="M12 18h.01"/><path d="M9 6h6M9 10h6M9 14h4"/></svg>
                </div>
                <span class="eyebrow">Pendekatan</span>
                <h2>Responsif di berbagai perangkat</h2>
                <p>Tampilan dirancang tetap nyaman dipakai di layar ponsel maupun desktop agar akses warga tidak terhambat kondisi perangkat.</p>
            </article>

        </div>
    </section>

</div>

@endsection