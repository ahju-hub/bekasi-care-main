@extends('layout')

@section('title', 'Dashboard Admin | Bekasi Care')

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
        padding: 3rem 0 2.5rem;
        border-bottom: 1px solid rgba(0,0,0,.08);
    }

    .hero__inner {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 2rem;
        align-items: center;
    }

    @media (max-width: 760px) {
        .hero__inner { grid-template-columns: 1fr; }
    }

    .eyebrow {
        display: inline-block;
        font-size: 0.72rem;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #e55d3c;
        margin-bottom: 0.6rem;
    }

    .hero__title {
        font-size: clamp(1.4rem, 2.5vw, 1.9rem);
        font-weight: 700;
        line-height: 1.3;
        color: #1a1a1a;
        margin: 0 0 0.6rem;
    }

    .hero__lead {
        font-size: 0.9rem;
        line-height: 1.75;
        color: #666;
        margin: 0;
        max-width: 540px;
    }

    /* ── Metric row ── */
    .metric-row {
        display: flex;
        gap: 0.875rem;
        flex-shrink: 0;
    }

    @media (max-width: 760px) {
        .metric-row { flex-wrap: wrap; }
    }

    .metric-box {
        background: #fff;
        border: 1px solid rgba(0,0,0,.09);
        border-radius: 14px;
        padding: 1rem 1.25rem;
        text-align: center;
        min-width: 110px;
    }

    .metric-box strong {
        display: block;
        font-size: 1.75rem;
        font-weight: 700;
        color: #e55d3c;
        line-height: 1.1;
        margin-bottom: 0.3rem;
    }

    .metric-box span {
        font-size: 0.72rem;
        color: #888;
        line-height: 1.45;
        display: block;
    }

    /* ── Content section ── */
    .content-section {
        padding: 2.5rem 0 5rem;
    }

    /* ── Table card ── */
    .table-card {
        background: #fff;
        border: 1px solid rgba(0,0,0,.09);
        border-radius: 18px;
        box-shadow: 0 2px 20px rgba(0,0,0,.04);
        overflow: hidden;
    }

    .table-card__header {
        padding: 1.625rem 2rem;
        border-bottom: 1px solid rgba(0,0,0,.07);
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .table-card__header h2 {
        font-size: 1.125rem;
        font-weight: 700;
        color: #1a1a1a;
        margin: 0.2rem 0 0;
    }

    .table-card__meta {
        font-size: 0.825rem;
        color: #888;
        text-align: right;
        line-height: 1.6;
        padding-top: 0.2rem;
    }

    .table-card__meta strong {
        color: #1a1a1a;
        font-weight: 600;
    }

    .text-link {
        color: #e55d3c;
        text-decoration: none;
        font-weight: 500;
        font-size: 0.825rem;
    }

    .text-link:hover { text-decoration: underline; }

    .text-link--danger { color: #c0392b; }

    /* ── Alert ── */
    .alert {
        margin: 1.25rem 2rem 0;
        border-radius: 10px;
        padding: 0.75rem 1rem;
        font-size: 0.85rem;
        line-height: 1.6;
    }

    .alert--success {
        background: #f0faf4;
        border: 1px solid #a8d9bb;
        color: #2a6b43;
    }

    /* ── Table ── */
    .table-wrap {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .admin-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.875rem;
    }

    .admin-table thead tr {
        background: #fafafa;
        border-bottom: 1px solid rgba(0,0,0,.08);
    }

    .admin-table th {
        padding: 0.75rem 1.25rem;
        font-size: 0.72rem;
        font-weight: 600;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #999;
        text-align: left;
        white-space: nowrap;
    }

    .admin-table td {
        padding: 1rem 1.25rem;
        color: #333;
        border-bottom: 1px solid rgba(0,0,0,.05);
        vertical-align: middle;
    }

    .admin-table tbody tr:last-child td {
        border-bottom: none;
    }

    .admin-table tbody tr {
        transition: background .12s;
    }

    .admin-table tbody tr:hover {
        background: #fffaf9;
    }

    /* Reporter cell */
    .reporter strong {
        display: block;
        font-weight: 600;
        color: #1a1a1a;
        margin-bottom: 0.15rem;
    }

    .reporter span {
        font-size: 0.775rem;
        color: #999;
    }

    /* Badge */
    .badge {
        display: inline-block;
        padding: 0.25rem 0.65rem;
        border-radius: 6px;
        font-size: 0.725rem;
        font-weight: 600;
        white-space: nowrap;
    }

    .badge--baru    { background: #fff4f1; color: #c0392b; }
    .badge--proses  { background: #fff8e1; color: #b7770a; }
    .badge--selesai { background: #f0faf4; color: #2a6b43; }
    .badge--default { background: #f3f3f3; color: #666; }

    /* Jenis badge */
    .jenis-tag {
        display: inline-block;
        padding: 0.2rem 0.6rem;
        border-radius: 6px;
        font-size: 0.775rem;
        font-weight: 500;
        background: rgba(229,93,60,.08);
        color: #c94a28;
    }

    /* Timestamp */
    .timestamp {
        font-size: 0.8rem;
        color: #aaa;
        white-space: nowrap;
    }

    /* Action links */
    .actions {
        display: flex;
        gap: 0.875rem;
        align-items: center;
        white-space: nowrap;
    }

    /* Empty state */
    .empty-state {
        text-align: center;
        padding: 3.5rem 1.5rem !important;
        color: #bbb;
        font-size: 0.875rem;
    }

    /* ── Pagination ── */
    .pagination-wrap {
        padding: 1.125rem 1.5rem;
        border-top: 1px solid rgba(0,0,0,.06);
        display: flex;
        justify-content: flex-end;
    }
</style>

<div class="page-wrapper">

    <!-- ── Hero ── -->
    <section class="hero">
        <div class="hero__inner">
            <div>
                <span class="eyebrow">Dashboard admin</span>
                <h1 class="hero__title">Pusat pemantauan laporan warga Kabupaten Bekasi.</h1>
                <p class="hero__lead">Kelola data pengaduan yang masuk, lihat detail kejadian, dan pantau volume laporan terbaru dari satu dashboard.</p>
            </div>

            <div class="metric-row">
                <div class="metric-box">
                    <strong>{{ $stats['total'] }}</strong>
                    <span>Total<br>laporan</span>
                </div>
                <div class="metric-box">
                    <strong>{{ $stats['baru'] }}</strong>
                    <span>Status<br>baru</span>
                </div>
                <div class="metric-box">
                    <strong>{{ $stats['hari_ini'] }}</strong>
                    <span>Masuk<br>hari ini</span>
                </div>
            </div>
        </div>
    </section>

    <!-- ── Table section ── -->
    <section class="content-section">
        <div class="table-card">

            <div class="table-card__header">
                <div>
                    <span class="eyebrow">Data pengaduan</span>
                    <h2>Daftar laporan terbaru</h2>
                </div>
                <div class="table-card__meta">
                    Login sebagai <strong>{{ auth()->user()->name }}</strong><br>
                    <a href="/logout" class="text-link">Keluar dari akun</a>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert--success">{{ session('success') }}</div>
            @endif

            <div class="table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Pelapor</th>
                            <th>Jenis</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th>Masuk</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pengaduans as $item)
                            <tr>
                                <td class="reporter">
                                    <strong>{{ $item->nama }}</strong>
                                    <span>{{ $item->telepon }}</span>
                                </td>
                                <td><span class="jenis-tag">{{ $item->jenis }}</span></td>
                                <td>{{ $item->lokasi }}</td>
                                <td>
                                    @php
                                        $statusClass = match(strtolower($item->status ?? '')) {
                                            'baru'    => 'badge--baru',
                                            'proses'  => 'badge--proses',
                                            'selesai' => 'badge--selesai',
                                            default   => 'badge--default',
                                        };
                                    @endphp
                                    <span class="badge {{ $statusClass }}">{{ $item->status }}</span>
                                </td>
                                <td class="timestamp">
                                    {{ $item->created_at?->timezone('Asia/Jakarta')->format('d M Y') }}<br>
                                    {{ $item->created_at?->timezone('Asia/Jakarta')->format('H:i') }} WIB
                                </td>
                                <td class="actions">
                                    <a href="/admin/detail/{{ $item->id }}" class="text-link">Detail</a>
                                    <a href="/admin/hapus/{{ $item->id }}"
                                       class="text-link text-link--danger"
                                       onclick="return confirm('Hapus laporan ini?')">Hapus</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty-state">Belum ada data pengaduan yang tersimpan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pagination-wrap">
                {{ $pengaduans->links() }}
            </div>

        </div>
    </section>

</div>

@endsection