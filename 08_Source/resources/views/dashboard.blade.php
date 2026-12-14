@extends('layouts.app')

@section('title', $pageRole === 'ADMIN' ? 'Area admin' : 'Area mahasiswa')

@section('content')
    <section class="dashboard-hero" aria-labelledby="page-title">
        <p class="eyebrow">{{ $pageRole === 'ADMIN' ? 'Administrasi' : 'Ruang mahasiswa' }}</p>
        <h1 id="page-title">Halo, {{ auth()->user()->full_name }}</h1>
        <p class="intro">
            {{ $pageRole === 'ADMIN'
                ? 'Pantau katalog dan pengajuan yang masuk. Verifikasi KTM belum tersedia di layar ini.'
                : 'Mulai dari katalog untuk mencari barang, atau tawarkan barang yang ingin Anda sewakan.' }}
        </p>
        <p class="role-line">Peran akun: <strong>{{ $pageRole === 'ADMIN' ? 'Admin' : 'Mahasiswa' }}</strong></p>
    </section>

    @if (! empty($stats))
        <div class="kpi-grid">
            @foreach ($stats as $stat)
                <article class="kpi-card">
                    <p class="kpi-label">{{ $stat['label'] }}</p>
                    <p class="kpi-value">{{ number_format((int) $stat['value'], 0, ',', '.') }}</p>
                </article>
            @endforeach
        </div>
    @endif

    <div class="action-grid">
        <a class="action-card" href="{{ route('items.index') }}">
            <span class="eyebrow">Buka katalog</span>
            <h2>Katalog barang</h2>
            <p>Lihat barang yang sedang tersedia, lengkap dengan harga dan titik serah terima.</p>
        </a>

        @if ($pageRole === 'STUDENT')
            <a class="action-card" href="{{ route('items.create') }}">
                <span class="eyebrow">Tawarkan</span>
                <h2>Tambah barang</h2>
                <p>Pasang listing dengan foto, kategori, harga harian, dan deposit.</p>
            </a>
        @endif

        <a class="action-card" href="{{ route('bookings.index') }}">
            <span class="eyebrow">Transaksi</span>
            <h2>Pengajuan sewa</h2>
            <p>Lihat pengajuan yang masuk sebagai pemilik dan yang Anda kirim sebagai penyewa.</p>
        </a>
    </div>

    <section class="content-panel" aria-labelledby="recent-title">
        <div class="section-head">
            <h2 id="recent-title">Pengajuan terbaru</h2>
            <a class="secondary-action" href="{{ route('bookings.index') }}">Lihat semua</a>
        </div>

        @if (empty($recentBookings) || $recentBookings->isEmpty())
            <p class="field-hint">Belum ada pengajuan untuk ditampilkan.</p>
        @else
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th scope="col">Barang</th>
                        <th scope="col">{{ $isAdminDashboard ? 'Pihak' : 'Peran' }}</th>
                        <th scope="col">Tanggal</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="is-number">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($recentBookings as $booking)
                        <tr>
                            <td data-label="Barang">{{ $booking->item?->title ?? 'Barang dihapus' }}</td>
                            <td data-label="{{ $isAdminDashboard ? 'Pihak' : 'Peran' }}">
                                @if ($isAdminDashboard)
                                    <span class="party-line">Penyewa: {{ $booking->renter?->full_name ?? '—' }}</span>
                                    <span class="party-line is-muted">Pemilik: {{ $booking->owner?->full_name ?? '—' }}</span>
                                @else
                                    {{ $booking->owner_id === auth()->id() ? 'Pemilik' : ($booking->renter_id === auth()->id() ? 'Penyewa' : 'Admin') }}
                                @endif
                            </td>
                            <td data-label="Tanggal">
                                {{ $booking->start_date->format('d-m-Y') }} – {{ $booking->end_date->format('d-m-Y') }}
                            </td>
                            <td data-label="Status">@include('partials.status-badge', ['status' => $booking->status])</td>
                            <td data-label="Total" class="is-number">
                                Rp{{ number_format((float) $booking->total_amount, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </section>
@endsection
