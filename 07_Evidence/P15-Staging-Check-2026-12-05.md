**Status:** Ada. Bukti pemeriksaan staging dan perbandingan dengan lokal, 5 Desember 2026. Bukan penilaian Gate 3.

# P15 — Pemeriksaan Staging 5 Desember 2026

**Waktu:** Sabtu, 5 Desember 2026, 00.05–00.30 WIB.
**Sifat:** bukti teknis sementara. Nama tunnel berubah setiap `cloudflared` dijalankan ulang.

## 1. Layanan yang dinyalakan

| Layanan | Alamat | Bukti |
|---|---|---|
| MySQL 8.0.43 | `127.0.0.1:3311` | port terbuka; log `C:/Users/ASUS/tools/mysql-run-5dec.log` |
| Keycloak 26.4.0 | `https://bucks-towards-performer-participants.trycloudflare.com` | log `C:/Users/ASUS/tools/kc-run-6.log` |
| Laravel 11 | `https://tools-therefore-feed-americans.trycloudflare.com` | log `C:/Users/ASUS/tools/laravel-run-7.log` |
| Tunnel aplikasi | `app-tunnel-8.log` | URL di atas |
| Tunnel Keycloak | `kc-tunnel-8.log` | URL di atas |

Basis data Keycloak **tidak dibangun ulang**; H2 yang ada dipakai lagi. `.env` diperbarui untuk `APP_URL`, `KEYCLOAK_SERVER_URL`, dan `KEYCLOAK_REDIRECT_URI`. Tidak ada sandi yang ditulis di dokumen ini.

## 2. Hasil pemeriksaan staging

| # | Pemeriksaan | Hasil |
|---|---|---|
| 1 | `/login` lewat tunnel | HTTP 200 |
| 2 | HTTP dipaksa ke HTTPS | HTTP 301 ke `https://.../login` |
| 3 | Tamu membuka `/items` | HTTP 302 ke `/login` |
| 4 | Cookie sesi | `secure`, `httponly`, `samesite=lax` |
| 5 | Halaman login Keycloak | HTTP 200, tema SewaKampus, `lang="id"`, tombol "Masuk" |
| 6 | Login lewat Keycloak dari tunnel baru | **GAGAL: HTTP 400** `Invalid parameter: redirect_uri` |

Penyebab nomor 6: client `sewakampus-local` masih memuat redirect URI tunnel 2 Desember. Pendaftaran URI baru butuh Admin API, dan kata sandi admin Keycloak (`kcadmin`) tidak tercatat. Membangun ulang basis data Keycloak dilarang pada sesi ini, jadi tidak dilakukan.

## 3. Perbandingan dengan lokal

Lokal diuji dengan `APP_URL=http://127.0.0.1:8000` dan redirect URI localhost yang memang terdaftar.

| Pemeriksaan | Lokal `http://127.0.0.1:8000` | Staging tunnel |
|---|---|---|
| `/login` | 200 | 200 |
| Redirect HTTP → HTTPS | tidak berlaku | 301 |
| Tamu `/items` | 302 ke `/login` | 302 ke `/login` |
| Cookie `secure`/`httponly` | httponly; secure mengikuti skema | secure + httponly |
| Login `hanan` | 200 → `/student/dashboard` | gagal di Keycloak (400) |
| Login `admin` | 200 → `/admin/dashboard` | gagal di Keycloak (400) |
| Admin membuka `/student/dashboard` | 403 | belum bisa diuji |
| Katalog `/items` | 200, 12 barang | belum bisa diuji (butuh login) |
| Form buat listing | 200 | belum bisa diuji (butuh login) |

Kesimpulan: aplikasi dan basis data yang sama berjalan di kedua alamat. Selisihnya hanya lapisan HTTPS/tunnel dan konfigurasi redirect URI Keycloak. Bukan bug kode aplikasi.

## 4. Batas

- URL di atas **mati** setelah `cloudflared` dimatikan atau mesin menyala ulang.
- Login staging belum bisa dipakai untuk UAT sampai redirect URI client diperbarui.
- Pemeriksaan ini tidak menjalankan `php artisan test`; suite terakhir tetap 80 tes / 252 assertion per 1 Desember 2026.

## 5. Yang dibutuhkan agar login staging hidup

Salah satu, dipilih pemilik:

1. Kata sandi admin Keycloak `kcadmin` untuk memperbarui redirect URI dan `post.logout.redirect.uris` lewat Admin API; atau
2. Izin membangun ulang basis data Keycloak dari `realm-sewakampus.json` dengan admin baru, setelah H2 lama dicadangkan.
