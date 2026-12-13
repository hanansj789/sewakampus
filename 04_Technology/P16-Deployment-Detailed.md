**Status:** Ada. Penjelasan deployment rinci, 13 Desember 2026. Menggantikan diagram deployment lama untuk keperluan P16.

# P16 — Deployment Rinci dan Hubungan Antar Komponen

**Pemilik:** Mahesa Kanaka Raya (Network/DevOps).
**Gambar:** `04_Technology/P16-Deployment-Detailed.png`.
**Dasar:** pemeriksaan langsung 13 Desember 2026, `P14-Deployment-Final.md`, `P14-IP-Plan.md`, `P15-TCO.md`.

Gambar punya dua panel: **A. aktual** (yang benar-benar berjalan saat UAT) dan **B. target produksi** (rancangan yang dipakai untuk TCO dan migrasi). Jangan mencampur keduanya.

## 1. Panel A — deployment aktual 13 Desember 2026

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

## 3. Perbedaan aktual vs target

| Aspek | Aktual | Target | Risiko bila dipakai demo |
|---|---|---|---|
| Host | Laptop | VPS Ubuntu | Laptop tidur = demo mati |
| HTTPS | Cloudflare quick tunnel | Cloudflare + Nginx | URL berubah tiap restart |
| Database | MySQL lokal | MySQL di VPS | Tidak ada replika |
| Sesi/cache | File | Redis | Tidak tahan banyak pengguna |
| Foto | Disk privat lokal | MinIO | Hilang bila disk rusak |
| Keycloak | H2 | MySQL/DB terkelola | Realm bisa hilang |
| Backup | Manual | Terjadwal + offsite | Tidak ada jaminan pemulihan |

## 4. Hubungan ke TCO dan migrasi

TCO memakai panel B, bukan panel A. Migrasi mengikuti `05_Opportunities/P15-Roadmap-Migration.md` §5.2: snapshot database → siapkan VPS/Docker Compose → impor dump → ekspor/impor realm → arahkan DNS/tunnel → uji login, katalog, booking, unggah foto → rollback bila gagal.

## 5. Batas klaim

- Panel A adalah bukti yang bisa dibuka hari ini.
- Panel B adalah rancangan; jangan menyebutnya sudah berjalan.
- Angka kapasitas, latensi, dan ketersediaan belum diukur.
