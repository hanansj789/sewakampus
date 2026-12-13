**Status:** Ada. Bukti staging menyala ulang, 30 November 2026; diperbarui 1 Desember 2026 dan dicatat ulang 4 Desember 2026.

# P15 — Staging Menyala Ulang dengan Tema Baru

**Tanggal:** 30 November 2026
**Sifat:** bukti teknis. Bukan penilaian Gate 2 atau Gate 3.

## 1. Alamat staging

| Layanan | URL |
|---|---|
| Aplikasi | `https://sponsored-pos-melissa-leonard.trycloudflare.com` |
| Keycloak | `https://davis-serves-scholarship-mice.trycloudflare.com` |

Nama ini sementara. Setiap `cloudflared` dijalankan ulang, ketiga nilai di `.env` dan redirect URI client harus diselaraskan lagi.

## 2. Yang dikerjakan

1. Tema `08_Source/keycloak/themes/sewakampus` disalin ke `themes/` Keycloak, lalu Keycloak dijalankan ulang supaya CSS baru dipakai.
2. Realm `sewakampus` diisi ulang dari `realm-sewakampus.json` (sumber yang tercatat di runbook), lalu lewat Admin API:
   - `loginTheme=sewakampus`, `internationalizationEnabled=true`, locale `id` dan `en`, default `id`;
   - redirect URI client `sewakampus-local` ditambah untuk URL tunnel aplikasi;
   - `post.logout.redirect.uris` diarahkan ke `/logout/callback` aplikasi.
3. Laravel dijalankan dengan `APP_ENV=production`, `APP_DEBUG=false`, `DB_PORT=3311`.
4. `.env` diperbarui: `APP_URL`, `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REDIRECT_URI`.

## 3. Hasil pemeriksaan

| # | Pemeriksaan | Hasil |
|---|---|---|
| 1 | Halaman `/login` lewat tunnel | HTTP 200 |
| 2 | HTTP dipaksa ke HTTPS | HTTP 301 ke `https://.../login` |
| 3 | Halaman tidak ada | HTTP 404 |
| 4 | Tamu membuka `/items` | 302 ke `/login` dengan skema https |
| 5 | Cookie sesi | `secure`, `httponly`, `samesite=lax` |
| 6 | Form Keycloak | berbahasa Indonesia (`lang=id`), tema SewaKampus |
| 7 | Login `hanan` lewat dua tunnel | masuk `/student/dashboard` |
| 8 | Login `admin` lewat dua tunnel | masuk `/admin/dashboard` |
| 9 | Admin membuka `/student/dashboard` | HTTP 403 |
| 10 | Keluar | kembali ke `/login` |
| 11 | Katalog `/items` | 12 kartu tampil |
| 12 | Lebar 390 dan 1440 px (login) | tanpa overflow horizontal |
| 13 | Katalog pada 768 px | tanpa overflow horizontal |

Bukti gambar:

- `07_Evidence/screenshots/P15-staging-login-laravel-390.png`
- `07_Evidence/screenshots/P15-staging-login-keycloak-390.png`
- `07_Evidence/screenshots/P15-staging-login-keycloak-1440.png`
- `07_Evidence/screenshots/P15-staging-dashboard-1440.png`
- `07_Evidence/screenshots/P14-staging-katalog-2026-12-01.png` — katalog staging dengan CSS termuat, diambil ulang 1 Desember 2026 untuk mengganti tangkapan 27 November yang gagal memuat CSS.

## 4. Catatan jujur

| Hal | Keterangan |
|---|---|
| Penyimpanan Keycloak dibangun ulang | Kata sandi admin Keycloak dari periode 27 November tidak tercatat, sedangkan redirect URI tunnel baru harus didaftarkan lewat Admin API. Basis data H2 lama disimpan di `C:/Users/ASUS/tools/keycloak/keycloak-26.4.0/data/h2-lama-1710` dan di `C:/Users/ASUS/tools/keycloak/h2-backup-1710`, tidak dihapus. |
| Akun uji | `hanan`, `mahesa`, `admin` berasal dari `realm-sewakampus.json`; kata sandi tidak ditulis di dokumen ini. |
| Kata sandi admin lokal | Hanya untuk mesin pengembangan, disimpan di luar repo. |
| Uji otomatis | 80 tes dan 252 assertion tetap lulus di mesin yang sama; tidak ada kode aplikasi yang berubah pada pekerjaan ini. |
| Tunnel sementara | URL berubah setiap `cloudflared` dijalankan ulang. |
| Keycloak mode dev | H2, bukan basis data produksi. |

## 5. Pembaruan 1 Desember 2026

Mesin pengembangan menyala ulang, sehingga MySQL, Keycloak, Laravel, dan kedua tunnel mati. Stack dinyalakan lagi dan diperiksa ulang. Alamat di atas tidak berlaku lagi; alamat yang dipakai sekarang:

| Layanan | URL |
|---|---|
| Aplikasi | `https://sms-costumes-discrimination-sean.trycloudflare.com` |
| Keycloak | `https://enhancing-judges-approximate-smallest.trycloudflare.com` |

Hasil pemeriksaan ulang: `/login` 200, HTTP 301 ke HTTPS, halaman tidak ada 404, tamu ke `/items` 302 ke `/login` https, cookie sesi `secure`/`httponly`/`samesite=lax`, form Keycloak berbahasa Indonesia tanpa overflow di 390 px, login `hanan` masuk `/student/dashboard`, dan keluar kembali ke `/login`. Tidak ada kode aplikasi yang berubah; yang berubah hanya nama tunnel dan isi `.env` di mesin pengembangan.

Bukti gambar tambahan: `07_Evidence/screenshots/P15-staging-2026-12-01-login-keycloak-390.png`.

Basis data Keycloak dipakai ulang (tidak diimpor ulang); hanya redirect URI client dan `post.logout.redirect.uris` yang diperbarui lewat Admin API.

## 6. Cara menyalakan ulang

Ikuti `07_Evidence/P14-Staging-Deploy.md` bagian 4, lalu tambahkan dua langkah yang terbukti perlu pada 30 November:

1. Salin tema ke `<KEYCLOAK_HOME>/themes/sewakampus` sebelum Keycloak dijalankan.
2. Daftarkan redirect URI tunnel baru dan `post.logout.redirect.uris` ke client `sewakampus-local` lewat Admin API.

## 7. Pemeriksaan 2 Desember 2026

Pemeriksaan 2 Desember 2026 **dicatat di `SEWAKAMPUS/P13-STATUS.md`**, bukan di dokumen ini. Sampai 4 Desember 2026 **belum ada bukti terpisah** berupa screenshot 2 Desember di `07_Evidence/screenshots/`.

Yang bisa dibuka dan bukan screenshot:

| Bukti | Lokasi | Isi | Batas |
|---|---|---|---|
| Log tunnel aplikasi | `C:/Users/ASUS/tools/app-tunnel-7.log` (di luar repo) | URL `https://conclusion-ins-manager-actor.trycloudflare.com`, galat DNS resolver 2 Desember | Membuktikan tunnel pernah memakai URL itu, bukan delapan pemeriksaan |
| Log tunnel Keycloak | `C:/Users/ASUS/tools/kc-tunnel-7.log` | URL `https://pitch-offers-connectivity-intention.trycloudflare.com` | Sama |
| Log Laravel | `C:/Users/ASUS/tools/laravel-run-4.log` | permintaan `/health` dan `/login` pada 2 Desember 2026 | Membuktikan aplikasi melayani permintaan, bukan cookie atau role |

Status 2 Desember karena itu ditulis: **dicatat di `P13-STATUS`, belum ada bukti terpisah**. Jangan menyalin klaim delapan pemeriksaan sebagai bukti file bila tidak ada.

## 8. Keadaan 4 Desember 2026

Diperiksa pukul 19.37 WIB: MySQL port 3311, Keycloak port 8080, Laravel port 8000, dan kedua tunnel **mati**; tidak ada proses `cloudflared`. Kedua URL 2 Desember menjawab HTTP 000. Biner untuk menyalakan ulang tetap ada (`mysql-8.0.43-winx64`, `keycloak-26.4.0`, `cloudflared.exe`). Tidak ada layanan yang dinyalakan ulang pada pemeriksaan ini.

## 9. Keadaan 5 Desember 2026

Stack dinyalakan ulang: MySQL 3311, Keycloak 8080, Laravel 8000, dan dua tunnel baru. `/login` 200, HTTP 301 ke HTTPS, tamu `/items` 302 ke `/login`, cookie `secure`/`httponly`/`samesite=lax`, halaman Keycloak bertema SewaKampus `lang="id"`.

Login lewat tunnel sempat gagal HTTP 400 `Invalid parameter: redirect_uri` karena client `sewakampus-local` masih memuat URI 2 Desember. **Diperbaiki 5 Desember 2026 pukul 00.32**: H2 lama dicadangkan, realm diimpor ulang dari `realm-sewakampus.json`, admin baru dibuat, lalu redirect URI dan post-logout tunnel baru didaftarkan lewat Admin API. Login `hanan`, `admin`, lintas role 403, katalog 12 barang, dan keluar ke `/login` berhasil. Rincian di `07_Evidence/P15-Staging-Check-2026-12-05.md`.

## 10. Keadaan 13 Desember 2026

Laptop menyala ulang; seluruh layanan mati. Stack dinyalakan lagi dan diuji ulang:

| Layanan | Alamat |
|---|---|
| Aplikasi | `https://markets-gently-license-institutional.trycloudflare.com` |
| Keycloak | `https://wal-grand-lesser-indie.trycloudflare.com` |

Hasil: `/login` 200, HTTP 301 ke HTTPS, tamu `/items` 302 ke `/login`, cookie `secure`/`httponly`/`samesite=lax`. Redirect URI dan post-logout didaftarkan lewat Admin API. Tiga akun peserta diuji dan berhasil masuk `/student/dashboard`. Tidak ada perubahan kode aplikasi atau data MySQL.
