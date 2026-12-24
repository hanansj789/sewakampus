# Changelog

Semua perubahan penting proyek SewaKampus dicatat di file ini. Format mengikuti Keep a Changelog; penomoran mengikuti Semantic Versioning.

## [1.0] - 2026-12-24

### Ditambahkan
- Lima fitur Must: listing barang, kalender ketersediaan, pengajuan dan persetujuan sewa, serah terima OUT/RETURN dengan foto kondisi, serta rating/ulasan.
- Login OIDC + PKCE melalui Keycloak 26.4.0 dengan role `STUDENT` dan `ADMIN`.
- Dasbor mahasiswa dan dasbor admin dasar.
- Skema MySQL 8: 14 tabel, 22 foreign key, 2 view, prosedur transisi status booking, dan data seed.
- Tema login Keycloak SewaKampus dan panduan pengguna (`docs/panduan-pengguna.md`).
- Dokumentasi arsitektur P13–P16 di `ARCHITECTURE_REPOSITORY/` (Vision, Business, Data, Application, Technology, Opportunities, Governance, Evidence, Source, Pitch).
- Laporan akhir P16, deck Demo Day, naskah presentasi, dan addendum deployment Azure.

### Diubah
- Deployment staging/demo dipindahkan dari laptop ke VM Azure for Students (`vm-sewakampus`) dengan Nginx, PHP 8.4-FPM, MySQL 8.0.46, Keycloak 26.4.0, dan Cloudflare named tunnel; domain tetap `app.sewakampus.tech` dan `auth.sewakampus.tech`.
- Perbaikan UI/UX hasil UAT dan pemolesan tampilan (Astryx): kalender dapat diklik, alasan penolakan tampil, rincian sewa/deposit/total dipisah, panduan serah terima, dan aksesibilitas dasar.

### Diketahui belum selesai
- Verifikasi KTM, sengketa, deposit nyata, notifikasi email, dan layar admin lanjutan.
- Keycloak masih memakai H2 mode pengembangan; backup database masih manual; belum ada Redis, MinIO, queue worker, monitoring, HSTS, rate limit, MFA admin, atau uji beban.
- Fitur rekap admin, peningkatan UI/UX + landing page, serta menu Manajemen berisi grafik peminjaman bulanan dicatat sebagai backlog pasca-P16.

## [Unreleased]

Tidak ada perubahan setelah rilis 1.0 pada saat file ini diperbarui.
