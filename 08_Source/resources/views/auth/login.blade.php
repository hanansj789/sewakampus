<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk | SewaKampus</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body class="auth-body">
    <main class="auth-shell">
        <section class="auth-brand" aria-labelledby="brand-title">
            <a class="wordmark" href="{{ route('login') }}">SewaKampus</a>

            <div class="auth-brand-copy">
                <p class="eyebrow">Marketplace kampus</p>
                <h1 id="brand-title">Barang jarang dipakai, jadi berguna untuk mahasiswa lain.</h1>
                <p class="auth-lead">
                    Sewa kamera, proyektor, tenda, atau alat camping dari mahasiswa lain di kampus yang sama.
                    Tanpa harus membeli, tanpa tawar-menawar di grup chat.
                </p>

                <ul class="auth-points">
                    <li>
                        <span class="auth-point-index">01</span>
                        <div>
                            <strong>Ketersediaan jelas</strong>
                            <p>Kalender per tanggal menunjukkan barang yang kosong dan yang sudah terisi.</p>
                        </div>
                    </li>
                    <li>
                        <span class="auth-point-index">02</span>
                        <div>
                            <strong>Transaksi tercatat</strong>
                            <p>Status sewa berurutan dari pengajuan, persetujuan, serah terima, sampai selesai.</p>
                        </div>
                    </li>
                    <li>
                        <span class="auth-point-index">03</span>
                        <div>
                            <strong>Kepercayaan terbangun</strong>
                            <p>Foto kondisi saat serah terima dan pengembalian, ditutup dengan rating.</p>
                        </div>
                    </li>
                </ul>
            </div>

            <p class="auth-brand-foot">Satu kampus. Satu akun kampus.</p>
        </section>

        <section class="auth-panel-wrap" aria-labelledby="login-title">
            <div class="auth-card">
                <p class="eyebrow">Masuk</p>
                <h2 id="login-title">Selamat datang kembali</h2>
                <p class="auth-card-lead">Gunakan akun kampus untuk mulai menyewa atau menawarkan barang.</p>

                @if ($errors->any())
                    <div class="message message-error" role="alert">{{ $errors->first() }}</div>
                @endif

                @if (session('status'))
                    <p class="message message-status" role="status">{{ session('status') }}</p>
                @endif

                <a class="primary-action auth-submit" href="{{ route('auth.keycloak.redirect') }}">Masuk dengan akun kampus</a>

                <p class="privacy-note">Layanan masuk dikelola Keycloak. SewaKampus tidak menyimpan kata sandi akun kampus.</p>
                <p class="auth-card-foot">Hanya mahasiswa terverifikasi yang dapat bertransaksi. Belum punya akun kampus? Hubungi admin platform untuk verifikasi KTM.</p>
            </div>
        </section>
    </main>
</body>
</html>
