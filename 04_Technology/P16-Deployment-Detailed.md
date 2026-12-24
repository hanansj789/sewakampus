**Status:** Ada. Penjelasan deployment rinci, 13 Desember 2026; diperbarui 20–24 Desember 2026 dengan Panel C deployment Azure VM. Menggantikan diagram deployment lama untuk keperluan P16.

# P16 — Deployment Rinci dan Hubungan Antar Komponen

**Pemilik:** Mahesa Kanaka Raya (Network/DevOps).
**Gambar:** `04_Technology/P16-Deployment-Detailed.png`.
**Dasar:** pemeriksaan langsung 13 Desember 2026, `P14-Deployment-Final.md`, `P14-IP-Plan.md`, `P15-TCO.md`.

Gambar dan §1–§2 merekam dua panel P16: **A. aktual 13 Desember 2026** (saat UAT, masih di laptop) dan **B. target produksi**. **Pembaruan 20 Desember 2026:** deployment aktual sudah pindah ke VM Azure dan dijelaskan di §1b (Panel C); gambar lama tidak diubah karena menjadi snapshot historis. Jangan mencampur ketiganya.

## 1. Panel A — deployment aktual 13 Desember 2026 (historis, sebelum migrasi)

| # | Dari → ke | Protokol / port | Fungsi | Kalau gagal |
|---|---|---|---|---|
| 1 | Peramban → Tunnel aplikasi | HTTPS 443 | Pengguna membuka aplikasi lewat Cloudflare | Halaman tidak terbuka |
| 2 | Peramban → Tunnel Keycloak | HTTPS 443 | Halaman login dan redirect OIDC | Login tidak bisa dimulai |
| 3 | Tunnel aplikasi → Laravel | HTTP 8000 | Meneruskan permintaan ke `artisan serve` | 502 dari tunnel |
| 4 | Tunnel Keycloak → Keycloak | HTTP 8080 | Meneruskan halaman login dan token | Login 502 |
| 5 | Laravel → Keycloak | HTTPS, OIDC Authorization Code + PKCE, JWKS | Menukar kode, memverifikasi token | Callback gagal, user kembali ke login |
| 6 | Laravel → MySQL | PDO, TCP 3311 | Baca/tulis data aplikasi | Halaman error 500 |
| 7 | Laravel → penyimpanan foto | Filesystem `storage/app/private` | Simpan/baca foto kondisi lewat rute ber-auth | Unggah foto gagal |
| 8 | Keycloak → H2 | JDBC, file `data/h2` | Realm, user, sesi login | Login tidak konsisten / realm hilang |

Batas kepercayaan: peramban tidak pernah menyentuh MySQL atau H2. Foto tidak disajikan sebagai file publik; akses lewat rute Laravel yang memeriksa sesi.

Keterbatasan yang harus disebut:

- Satu laptop, satu titik gagal. Laptop mati/tidur → seluruh layanan mati.
- Dua quick tunnel punya nama acak; setiap restart URL berubah dan redirect URI harus didaftarkan ulang.
- Tidak ada Nginx, Redis, MinIO, worker email, backup terjadwal, HSTS, rate limit, atau MFA pada demo.
- Keycloak memakai H2, bukan MySQL. H2 bisa hilang bila folder data dihapus.
- Tidak ada uji beban; kapasitas 300 pengguna masih asumsi.

## 1b. Panel C — deployment aktual 20 Desember 2026 (Azure VM)

Setelah migrasi 20 Desember 2026, deployment aktual tidak lagi memakai laptop. Rincian lengkap, langkah migrasi, verifikasi, dan risiko ada di [`P16-Azure-Deployment.md`](P16-Azure-Deployment.md).

| # | Dari → ke | Protokol / port | Fungsi |
|---|---|---|---|
| 1 | Peramban → Cloudflare | HTTPS 443 | TLS tepi untuk `app.sewakampus.tech` dan `auth.sewakampus.tech` |
| 2 | Cloudflare → VM Azure (`cloudflared-sewakampus`) | Named tunnel | Meneruskan domain tetap ke origin lokal VM |
| 3 | Tunnel → Nginx | HTTP 80 (`127.0.0.1`) | Meneruskan aplikasi ke PHP-FPM |
| 4 | Nginx → PHP 8.4-FPM → Laravel 11 | FastCGI socket | Menjalankan aplikasi |
| 5 | Laravel → MySQL 8.0.46 | PDO `127.0.0.1:3306` | Data aplikasi `sewakampus` |
| 6 | Laravel → Keycloak 26.4.0 | HTTPS publik, OIDC + PKCE | Login dan verifikasi token |
| 7 | Keycloak → H2 | File `data/h2` di VM | Realm, user, sesi login (mode pengembangan) |
| 8 | Laravel → `storage/app` | Disk privat VM | Foto kondisi barang (57 berkas dipindahkan) |

- Host: VM Azure for Students `vm-sewakampus`, region `indonesiacentral`, Ubuntu 24.04.5 LTS, 2 vCPU, 1 GiB RAM + 4 GiB swap, disk 30 GB.
- Layanan systemd: `mysql`, `nginx`, `php8.4-fpm`, `keycloak`, `cloudflared-sewakampus` — semua `active` dan `enabled`.
- Batas: satu VM tanpa replika; Keycloak tetap H2 tanpa backup terjadwal; backup database manual; belum ada Redis, MinIO, queue worker, monitoring, HSTS, rate limit, MFA admin, atau uji beban.

## 2. Panel B — target produksi

| # | Dari → ke | Protokol / port | Fungsi |
|---|---|---|---|
| 1 | Peramban → Cloudflare | HTTPS 443 | TLS, WAF, rate limit |
| 2 | Cloudflare → Nginx | HTTPS 443 | Meneruskan ke origin |
| 3 | Nginx → Laravel | HTTP, php-fpm | Reverse proxy, serve aplikasi |
| 4 | Laravel → Keycloak | OIDC + PKCE | Autentikasi |
| 5 | Laravel → MySQL | PDO 3306 | Data aplikasi |
| 6 | Laravel → Redis | TCP 6379 | Session, cache, antrean |
| 7 | Laravel → MinIO | S3 API | Foto kondisi di bucket privat |
| 8 | Keycloak → MySQL | JDBC | Skema Keycloak terpisah |
| 9 | MySQL → backup offsite | dump terjadwal | Pemulihan bencana |
| 10 | MinIO → backup offsite | salinan objek | Foto tidak hilang bila host rusak |

Yang belum ada di target dan harus ditambahkan sebelum disebut produksi: worker antrean (proses terpisah), HSTS, MFA admin, rate limit, monitoring, uji beban, dan prosedur rollback.

## 3. Perbedaan aktual (20 Des 2026) vs target

| Aspek | Aktual (Azure VM) | Target | Risiko bila dipakai demo |
|---|---|---|---|
| Host | VM Azure Ubuntu 24.04, 1 GiB RAM + 4 GiB swap | VPS Ubuntu | VM mati/deallocate = demo mati; tidak ada replika |
| HTTPS | Cloudflare named tunnel + domain tetap | Cloudflare + Nginx | Bergantung Cloudflare/tunnel; origin Nginx HTTP lokal |
| Web server | Nginx 1.24.0 → PHP 8.4.28 FPM | Nginx + php-fpm | Sudah ada Nginx, tetapi RAM kecil dan tanpa tuning beban |
| Database | MySQL 8.0.46 di VM | MySQL di VPS | Tidak ada replika |
| Sesi/cache | File | Redis | Tidak tahan banyak pengguna |
| Foto | Disk privat VM | MinIO | Hilang bila disk rusak |
| Keycloak | H2 (mode pengembangan) di VM | MySQL/DB terkelola | Realm bisa hilang; belum ada backup terjadwal |
| Backup | Manual (snapshot/arsip migrasi) | Terjadwal + offsite | Tidak ada jaminan pemulihan otomatis |

## 4. Hubungan ke TCO dan migrasi

TCO memakai panel B, bukan panel A. Migrasi laptop → VM Azure sudah dijalankan 20 Desember 2026 dengan stack native (Nginx + PHP-FPM + MySQL + Keycloak + cloudflared, tanpa Docker Compose); rinciannya ada di `P16-Azure-Deployment.md`. Rancangan target Docker Compose belum dijalankan, sehingga perbedaan stack ini dicatat sebagai gap, bukan diklaim selesai. Urutan migrasi mengikuti `05_Opportunities/P15-Roadmap-Migration.md` §5.2: snapshot database → siapkan VPS → impor dump → ekspor/impor realm → arahkan DNS/tunnel → uji login, katalog, booking, unggah foto → rollback bila gagal.

## 5. Batas klaim

- Panel A adalah snapshot historis 13 Desember 2026 dan sudah tidak berlaku sebagai deployment aktual.
- Panel C (§1b) adalah deployment aktual 20–24 Desember 2026 yang bisa diperiksa lewat endpoint publik.
- Panel B adalah rancangan; jangan menyebutnya sudah berjalan.
- Angka kapasitas, latensi, dan ketersediaan belum diukur.
