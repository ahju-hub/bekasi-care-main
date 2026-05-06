@extends('layout')

@section('title', 'Detail Pengaduan | Bekasi Care')

@section('content')

<style>
    /* ── Design Tokens (warna background halaman TIDAK diubah) ── */
    :root {
        --space-xs: 0.5rem;
        --space-sm: 0.75rem;
        --space-md: 1rem;
        --space-lg: 1.5rem;
        --space-xl: 2rem;
        --space-xxl: 3rem;

        --radius-sm: 8px;
        --radius-md: 12px;
        --radius-lg: 16px;
        --radius-xl: 20px;

        --shadow-sm: 0 2px 8px rgba(0,0,0,0.04);
        --shadow-md: 0 6px 24px rgba(0,0,0,0.06);
        --shadow-lg: 0 12px 40px rgba(0,0,0,0.08);

        --transition-fast: 0.15s ease;
        --transition-base: 0.2s ease;
    }

    /* ── Base Reset ── */
    *, *::before, *::after { box-sizing: border-box; }

    /* ── Section ── */
    .content-section {
        padding: var(--space-xxl) 0;
    }

    .content-section--top {
        padding-top: var(--space-xl);
    }

    .detail-layout {
        max-width: 1080px;
        margin: 0 auto;
        padding: 0 var(--space-lg);
        display: grid;
        grid-template-columns: 1.3fr 1fr;
        gap: var(--space-xl);
        align-items: start;
    }

    @media (max-width: 900px) {
        .detail-layout { grid-template-columns: 1fr; }
    }

    /* ── Card Base ── */
    .section-card {
        background: #fff; /* Warna card tetap putih, tidak mengubah background halaman */
        border: 1px solid rgba(0,0,0,.08);
        border-radius: var(--radius-xl);
        padding: var(--space-xl);
        box-shadow: var(--shadow-md);
        transition: box-shadow var(--transition-fast);
    }

    .section-card:hover {
        box-shadow: var(--shadow-lg);
    }

    /* ── Section Heading ── */
    .section-heading {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: var(--space-md);
        margin-bottom: var(--space-lg);
        padding-bottom: var(--space-md);
        border-bottom: 1px solid rgba(0,0,0,.06);
        flex-wrap: wrap;
    }

    .section-heading > div {
        min-width: 0;
    }

    .eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: #e55d3c;
        margin-bottom: var(--space-sm);
        background: rgba(229,93,60,.08);
        padding: 0.3em 0.65em;
        border-radius: var(--radius-sm);
    }

    .eyebrow::before {
        content: '';
        width: 5px;
        height: 5px;
        background: #e55d3c;
        border-radius: 50%;
    }

    .section-heading h2 {
        font-size: 1.4rem;
        font-weight: 800;
        color: #1a1a1a;
        margin: 0;
        line-height: 1.3;
        letter-spacing: -0.02em;
    }

    .text-link {
        font-size: 0.82rem;
        color: #e55d3c;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        position: relative;
        padding-bottom: 2px;
    }

    .text-link::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 100%;
        height: 1px;
        background: currentColor;
        transform: scaleX(0);
        transform-origin: right;
        transition: transform var(--transition-fast);
    }

    .text-link:hover::after {
        transform: scaleX(1);
        transform-origin: left;
    }

    .text-link::before {
        content: '←';
        font-weight: 700;
    }

    /* ── Detail Grid ── */
    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: var(--space-md) var(--space-lg);
        margin-bottom: var(--space-xl);
        padding: var(--space-md) 0;
    }

    @media (max-width: 600px) {
        .detail-grid { grid-template-columns: 1fr; }
    }

    .detail-item {
        display: flex;
        flex-direction: column;
        gap: var(--space-xs);
        padding: var(--space-md);
        background: rgba(249,249,249,0.6);
        border: 1px solid rgba(0,0,0,.05);
        border-radius: var(--radius-md);
        transition: background var(--transition-fast), transform var(--transition-fast);
    }

    .detail-item:hover {
        background: rgba(249,249,249,0.9);
        transform: translateY(-2px);
    }

    .detail-item span {
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #777;
    }

    .detail-item strong {
        font-size: 0.95rem;
        font-weight: 700;
        color: #1a1a1a;
        line-height: 1.4;
        word-break: break-word;
    }

    /* ── Detail Block ── */
    .detail-block {
        padding: var(--space-lg);
        background: rgba(249,249,249,0.6);
        border: 1px solid rgba(0,0,0,.05);
        border-radius: var(--radius-md);
        margin-bottom: var(--space-md);
    }

    .detail-block:last-of-type {
        margin-bottom: 0;
    }

    .detail-block > span {
        display: block;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #777;
        margin-bottom: var(--space-sm);
    }

    .detail-block p {
        font-size: 0.92rem;
        color: #333;
        line-height: 1.75;
        margin: 0;
        white-space: pre-wrap;
    }

    /* ── Status Badge ── */
    .detail-item strong[data-status],
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.35em 0.75em;
        background: rgba(229,93,60,.12);
        color: #e55d3c;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 700;
        width: fit-content;
    }

    .detail-item strong[data-status]::before,
    .status-badge::before {
        content: '';
        width: 6px;
        height: 6px;
        background: #e55d3c;
        border-radius: 50%;
    }

    /* ── Attachment Section ── */
    .section-card:nth-of-type(2) .eyebrow {
        margin-bottom: var(--space-sm);
    }

    .section-card:nth-of-type(2) h2 {
        font-size: 1.1rem;
        font-weight: 800;
        color: #1a1a1a;
        margin: 0 0 var(--space-lg);
        line-height: 1.4;
    }

    .detail-image {
        width: 100%;
        border-radius: var(--radius-md);
        border: 1px solid rgba(0,0,0,.08);
        box-shadow: var(--shadow-sm);
        display: block;
        transition: transform var(--transition-base), box-shadow var(--transition-base);
        cursor: pointer;
    }

    .detail-image:hover {
        transform: scale(1.02);
        box-shadow: var(--shadow-md);
    }

    .empty-attachment {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 180px;
        background: rgba(249,249,249,0.8);
        border: 2px dashed rgba(0,0,0,.1);
        border-radius: var(--radius-md);
        font-size: 0.85rem;
        color: #888;
        text-align: center;
        padding: var(--space-md);
    }

    /* ── Timestamp styling ── */
    .detail-block time,
    .detail-block p[data-time] {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 0.88rem;
        color: #555;
        background: #fff;
        padding: 0.4em 0.75em;
        border-radius: var(--radius-sm);
        border: 1px solid rgba(0,0,0,.06);
    }

    .detail-block time::before,
    .detail-block p[data-time]::before {
        content: '🕐';
        font-size: 0.9em;
    }

    /* ── Print-friendly utility ── */
    @media print {
        .section-card {
            box-shadow: none;
            border: 1px solid #ccc;
            break-inside: avoid;
        }
        .text-link { display: none; }
        .detail-image { max-width: 100%; height: auto; }
    }
</style>

<section class="content-section content-section--top">
    <div class="detail-layout">
        
        <!-- Main Detail Card -->
        <div class="section-card">
            <div class="section-heading">
                <div>
                    <span class="eyebrow">Detail laporan</span>
                    <h2>{{ $pengaduan->jenis }}</h2>
                </div>
                <p><a href="/admin" class="text-link">Kembali ke dashboard</a></p>
            </div>

            <div class="detail-grid">
                <div class="detail-item">
                    <span>Nama Pelapor</span>
                    <strong>{{ $pengaduan->nama }}</strong>
                </div>
                <div class="detail-item">
                    <span>No. Telepon</span>
                    <strong><a href="tel:{{ $pengaduan->telepon }}" style="color:inherit;text-decoration:none;">{{ $pengaduan->telepon }}</a></strong>
                </div>
                <div class="detail-item">
                    <span>Lokasi</span>
                    <strong>{{ $pengaduan->lokasi }}</strong>
                </div>
                <div class="detail-item">
                    <span>Status</span>
                    <strong data-status>{{ $pengaduan->status }}</strong>
                </div>
            </div>

            <div class="detail-block">
                <span>Deskripsi Kejadian</span>
                <p>{{ $pengaduan->deskripsi ?: 'Tidak ada deskripsi tambahan.' }}</p>
            </div>

            <div class="detail-block">
                <span>Waktu Laporan</span>
                <p data-time>{{ $pengaduan->created_at?->timezone('Asia/Jakarta')->format('d M Y H:i:s') }} WIB</p>
            </div>
        </div>

        <!-- Attachment Card -->
        <div class="section-card">
            <span class="eyebrow">Lampiran</span>
            <h2>Foto pendukung</h2>

            @if ($pengaduan->foto)
                <a href="{{ asset('storage/' . $pengaduan->foto) }}" target="_blank" rel="noopener">
                    <img src="{{ asset('storage/' . $pengaduan->foto) }}" alt="Foto pengaduan" class="detail-image" loading="lazy">
                </a>
            @else
                <div class="empty-attachment">
                    <span>Pelapor tidak mengunggah foto pada laporan ini.</span>
                </div>
            @endif
        </div>

    </div>
</section>

@endsection