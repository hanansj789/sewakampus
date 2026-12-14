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
@endsection
