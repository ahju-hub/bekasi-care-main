@extends('layout')

@section('title', 'Pengaduan Darurat | Bekasi Care')

@section('content')

<style>
    /* ── Reset & base ── */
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
        grid-template-columns: 1fr 340px;
        gap: 3rem;
        align-items: start;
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
        font-size: clamp(1.6rem, 3vw, 2.2rem);
        font-weight: 700;
        line-height: 1.3;
        color: #1a1a1a;
        margin: 0 0 1rem;
        font-size: 1.2rem;
    }

    .hero__lead {
        font-size: 1rem;
        line-height: 1.75;
        color: #555;
        margin: 0 0 2rem;
        max-width: 580px;
    }

    /* ── Chips ── */
    .chips {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
        margin-top: 1.5rem;
    }

    @media (max-width: 600px) {
        .chips { grid-template-columns: 1fr; }
    }

    .chip {
        background: #fff;
        border: 1px solid rgba(0,0,0,.1);
        border-radius: 12px;
        padding: 1rem 1.125rem;
    }

    .chip strong {
        display: block;
        font-size: 0.875rem;
        font-weight: 600;
        color: #1a1a1a;
        margin-bottom: 0.35rem;
    }

    .chip p {
        font-size: 0.8rem;
        color: #666;
        line-height: 1.6;
        margin: 0;
    }

    /* ── Status panel ── */
    .status-panel {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .status-card {
        background: #fff9f7;
        border: 1px solid #f5c0ac;
        border-radius: 14px;
        padding: 1.25rem 1.375rem;
    }

    .status-card__label {
        display: block;
        font-size: 0.7rem;
        font-weight: 600;
        letter-spacing: 0.07em;
        text-transform: uppercase;
        color: #e55d3c;
        margin-bottom: 0.4rem;
    }

    .status-card strong {
        display: block;
        font-size: 1rem;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 0.4rem;
    }

    .status-card p {
        font-size: 0.825rem;
        color: #666;
        line-height: 1.6;
        margin: 0;
    }

    .metric-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.75rem;
    }

    .metric-box {
        background: #fff;
        border: 1px solid rgba(0,0,0,.1);
        border-radius: 12px;
        padding: 1rem;
        text-align: center;
    }

    .metric-box strong {
        display: block;
        font-size: 1.375rem;
        font-weight: 700;
        color: #e55d3c;
        margin-bottom: 0.2rem;
    }

    .metric-box span {
        font-size: 0.75rem;
        color: #777;
        line-height: 1.5;
    }

    /* ── Content section ── */
    .content-section {
        padding: 3rem 0 5rem;
    }

    .two-col {
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 2rem;
        align-items: start;
    }

    @media (max-width: 820px) {
        .two-col { grid-template-columns: 1fr; }
    }

    /* ── Guidance card ── */
    .guidance-card {
        background: #fafafa;
        border: 1px solid rgba(0,0,0,.09);
        border-radius: 14px;
        padding: 1.5rem 1.375rem;
        position: sticky;
        top: 1.5rem;
    }

    .guidance-card h2 {
        font-size: 1.05rem;
        font-weight: 700;
        color: #1a1a1a;
        margin: 0.25rem 0 1.25rem;
        line-height: 1.4;
    }

    .guidance-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 0.875rem;
    }

    .guidance-list li {
        font-size: 0.85rem;
        color: #555;
        line-height: 1.65;
        padding-left: 1.25rem;
        position: relative;
    }

    .guidance-list li::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0.55em;
        width: 6px;
        height: 6px;
        background: #e55d3c;
        border-radius: 50%;
    }

    /* ── Form card ── */
    .form-card {
        background: #fff;
        border: 1px solid rgba(0,0,0,.1);
        border-radius: 18px;
        padding: 2rem 2.25rem;
        box-shadow: 0 2px 20px rgba(0,0,0,.04);
    }

    @media (max-width: 600px) {
        .form-card { padding: 1.25rem; }
    }

    .form-card__header {
        margin-bottom: 1.75rem;
        padding-bottom: 1.25rem;
        border-bottom: 1px solid rgba(0,0,0,.07);
    }

    .form-card__header h2 {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1a1a1a;
        margin: 0.25rem 0 0.4rem;
    }

    .form-card__header p {
        font-size: 0.875rem;
        color: #666;
        margin: 0;
    }

    /* ── Alerts ── */
    .alert {
        border-radius: 10px;
        padding: 0.875rem 1.125rem;
        font-size: 0.875rem;
        margin-bottom: 1.5rem;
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

    .alert strong { display: block; margin-bottom: 0.4rem; }

    .alert ul {
        margin: 0;
        padding-left: 1.2rem;
    }

    .alert ul li { margin-top: 0.2rem; }

    /* ── Form fields ── */
    .field-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.125rem;
        margin-bottom: 1.125rem;
    }

    @media (max-width: 600px) {
        .field-row { grid-template-columns: 1fr; }
    }

    .field {
        display: flex;
        flex-direction: column;
        gap: 0.4rem;
        margin-bottom: 1.125rem;
    }

    .field:last-of-type { margin-bottom: 0; }

    .field label,
    .field > span {
        font-size: 0.825rem;
        font-weight: 600;
        color: #333;
    }

    .field input,
    .field select,
    .field textarea {
        width: 100%;
        padding: 0.65rem 0.875rem;
        border: 1px solid #d5d5d5;
        border-radius: 9px;
        font-size: 0.9rem;
        color: #1a1a1a;
        background: #fff;
        transition: border-color .15s, box-shadow .15s;
        outline: none;
        font-family: inherit;
    }

    .field input::placeholder,
    .field textarea::placeholder {
        color: #aaa;
    }

    .field input:focus,
    .field select:focus,
    .field textarea:focus {
        border-color: #e55d3c;
        box-shadow: 0 0 0 3px rgba(229,93,60,.12);
    }

    .field textarea {
        resize: vertical;
        min-height: 130px;
    }

    .field input[type="file"] {
        padding: 0.5rem 0.75rem;
        background: #fafafa;
        cursor: pointer;
        color: #555;
    }

    .field small {
        font-size: 0.775rem;
        color: #888;
        margin-top: -0.15rem;
    }

    /* ── Form divider ── */
    .field-group {
        margin-bottom: 1.5rem;
    }

    /* ── Submit row ── */
    .form-footer {
        display: flex;
        align-items: center;
        gap: 1.25rem;
        margin-top: 1.75rem;
        padding-top: 1.5rem;
        border-top: 1px solid rgba(0,0,0,.07);
        flex-wrap: wrap;
    }

    .btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: #e55d3c;
        color: #fff;
        border: none;
        border-radius: 9px;
        padding: 0.75rem 1.625rem;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
        transition: background .15s, transform .1s;
        white-space: nowrap;
        font-family: inherit;
    }

    .btn-primary:hover { background: #cf4e2e; }
    .btn-primary:active { transform: scale(0.98); }

    .form-footer p {
        font-size: 0.8rem;
        color: #888;
        line-height: 1.6;
        margin: 0;
        flex: 1;
        min-width: 180px;
    }
</style>

<!-- ── Hero ── -->
<div class="page-wrapper">
    <section class="hero">
        <div class="hero__inner">
            <div class="hero__copy">
                <span class="eyebrow">Layanan pelaporan cepat</span>
                <h1 class="hero__title">Laporkan keadaan darurat dengan alur yang singkat, jelas, dan siap diteruskan ke petugas.</h1>
                <p class="hero__lead">Bekasi Care membantu warga Kabupaten Bekasi mengirim informasi kejadian darurat, lokasi, dan dokumentasi awal dalam satu formulir yang mudah dipakai dari ponsel maupun desktop.</p>

                <div class="chips">
                    <article class="chip">
                        <strong>Respons lebih terarah</strong>
                        <p>Data kejadian, lokasi, dan kontak terkirim dalam format yang seragam.</p>
                    </article>
                    <article class="chip">
                        <strong>Siap 24 jam</strong>
                        <p>Cocok untuk laporan medis, kecelakaan, maupun kejadian yang butuh tindak lanjut cepat.</p>
                    </article>
                    <article class="chip">
                        <strong>Dokumentasi awal</strong>
                        <p>Lampiran foto membantu tim memahami situasi sebelum berangkat ke lokasi.</p>
                    </article>
                </div>
            </div>

            <aside class="status-panel">
                <div class="status-card">
                    <span class="status-card__label">Status layanan</span>
                    <strong>Siaga koordinasi 24/7</strong>
                    <p>Pastikan nomor telepon aktif agar petugas dapat menghubungi Anda untuk verifikasi cepat.</p>
                </div>
                <div class="metric-row">
                    <div class="metric-box">
                        <strong>3</strong>
                        <span>langkah pengisian laporan</span>
                    </div>
                    <div class="metric-box">
                        <strong>1</strong>
                        <span>pintu pelaporan warga</span>
                    </div>
                </div>
            </aside>
        </div>
    </section>

    <!-- ── Main content ── -->
    <section class="content-section">
        <div class="two-col">

            <!-- Guidance sidebar -->
            <div class="guidance-card">
                <span class="eyebrow">Panduan singkat</span>
                <h2>Informasi yang paling membantu petugas</h2>
                <ul class="guidance-list">
                    <li>Sebutkan lokasi sejelas mungkin: patokan jalan, gedung, atau RT/RW bila ada.</li>
                    <li>Pilih jenis kejadian yang paling mendekati kondisi di lapangan.</li>
                    <li>Gunakan deskripsi singkat namun spesifik, misalnya jumlah korban atau kondisi sekitar.</li>
                    <li>Unggah foto bila aman dilakukan dan tidak membahayakan pelapor.</li>
                </ul>
            </div>

            <!-- Form card -->
            <div class="form-card">
                <div class="form-card__header">
                    <span class="eyebrow">Formulir pengaduan</span>
                    <h2>Kirim laporan darurat</h2>
                    <p>Isi data inti berikut agar laporan bisa segera diproses.</p>
                </div>

                @if (session('success'))
                    <div class="alert alert--success">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert--danger">
                        <strong>Periksa kembali data Anda.</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="/pengaduan/store" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="field-group">
                        <div class="field-row">
                            <div class="field">
                                <label for="nama">Nama Pelapor</label>
                                <input type="text" id="nama" name="nama" value="{{ old('nama') }}" placeholder="Masukkan nama lengkap" required>
                            </div>
                            <div class="field">
                                <label for="telepon">No. Telepon</label>
                                <input type="text" id="telepon" name="telepon" value="{{ old('telepon') }}" placeholder="Contoh: 0812xxxxxx" required>
                            </div>
                        </div>

                        <div class="field-row">
                            <div class="field">
                                <label for="jenis">Jenis Kejadian</label>
                                <select id="jenis" name="jenis" required>
                                    <option value="Kecelakaan"    {{ old('jenis') === 'Kecelakaan'    ? 'selected' : '' }}>Kecelakaan</option>
                                    <option value="Kebakaran"     {{ old('jenis') === 'Kebakaran'     ? 'selected' : '' }}>Kebakaran</option>
                                    <option value="Darurat Medis" {{ old('jenis') === 'Darurat Medis' ? 'selected' : '' }}>Darurat Medis</option>
                                </select>
                            </div>
                            <div class="field">
                                <label for="lokasi">Lokasi Kejadian</label>
                                <input type="text" id="lokasi" name="lokasi" value="{{ old('lokasi') }}" placeholder="Jalan, kelurahan, atau titik patokan" required>
                            </div>
                        </div>
                    </div>

                    <div class="field">
                        <label for="deskripsi">Deskripsi Kejadian</label>
                        <textarea id="deskripsi" name="deskripsi" placeholder="Jelaskan kondisi singkat di lokasi">{{ old('deskripsi') }}</textarea>
                    </div>

                    <div class="field" style="margin-top: 1.125rem;">
                        <label for="foto">Upload Foto Pendukung</label>
                        <input type="file" id="foto" name="foto" accept="image/*">
                        <small>Opsional, tetapi sangat membantu untuk asesmen awal petugas.</small>
                    </div>

                    <div class="form-footer">
                        <button type="submit" class="btn-primary">
                            Kirim Laporan
                        </button>
                        <p>Dengan mengirim formulir ini, Anda membantu proses respons menjadi lebih cepat dan akurat.</p>
                    </div>
                </form>
            </div>

        </div>
    </section>
</div>

@endsection