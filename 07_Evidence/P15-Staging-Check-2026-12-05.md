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

Basis data Keycloak: H2 lama **dicadangkan lalu dibangun ulang** dari `realm-sewakampus.json` pada 00.32 (lihat §5); H2 lama tetap ada di `C:/Users/ASUS/tools/keycloak/h2-backup-20261205`. `.env` diperbarui untuk `APP_URL`, `KEYCLOAK_SERVER_URL`, dan `KEYCLOAK_REDIRECT_URI`. Tidak ada sandi yang ditulis di dokumen ini.

## 2. Hasil pemeriksaan staging

| # | Pemeriksaan | Hasil |
|---|---|---|
| 1 | `/login` lewat tunnel | HTTP 200 |
| 2 | HTTP dipaksa ke HTTPS | HTTP 301 ke `https://.../login` |
| 3 | Tamu membuka `/items` | HTTP 302 ke `/login` |
| 4 | Cookie sesi | `secure`, `httponly`, `samesite=lax` |
| 5 | Halaman login Keycloak | HTTP 200, tema SewaKampus, `lang="id"`, tombol "Masuk" |
| 6 | Login lewat Keycloak dari tunnel baru | **GAGAL: HTTP 400** `Invalid parameter: redirect_uri` pada 00.20, **diperbaiki 00.32** — lihat §6 |

Penyebab nomor 6: client `sewakampus-local` masih memuat redirect URI tunnel 2 Desember. Pendaftaran URI baru butuh Admin API, dan kata sandi admin Keycloak (`kcadmin`) tidak tercatat. Membangun ulang basis data Keycloak dilarang pada sesi ini, jadi tidak dilakukan.

## 3. Perbandingan dengan lokal

Lokal diuji dengan `APP_URL=http://127.0.0.1:8000` dan redirect URI localhost yang memang terdaftar.

| Pemeriksaan | Lokal `http://127.0.0.1:8000` | Staging tunnel |
|---|---|---|
| `/login` | 200 | 200 |
| Redirect HTTP → HTTPS | tidak berlaku | 301 |
| Tamu `/items` | 302 ke `/login` | 302 ke `/login` |
| Cookie `secure`/`httponly` | httponly; secure mengikuti skema | secure + httponly |
| Login `hanan` | 200 → `/student/dashboard` | **200 → `/student/dashboard`** |
| Login `admin` | 200 → `/admin/dashboard` | **200 → `/admin/dashboard`** |
| Admin membuka `/student/dashboard` | 403 | **403** |
| Katalog `/items` | 200, 12 barang | **200, 12 barang** |
| Form buat listing | 200 | **200** |
| Keluar | kembali ke `/login` | **200 → `/login`** |

Kesimpulan: aplikasi dan basis data yang sama berjalan di kedua alamat. Selisihnya hanya lapisan HTTPS/tunnel dan konfigurasi redirect URI Keycloak. Bukan bug kode aplikasi.

## 4. Batas

- URL di atas **mati** setelah `cloudflared` dimatikan atau mesin menyala ulang.
- Login staging sudah bisa dipakai, tetapi harus diuji ulang H-1 sebelum UAT.
- Pemeriksaan ini tidak menjalankan `php artisan test`; suite terakhir tetap 80 tes / 252 assertion per 1 Desember 2026.

## 5. Yang dibutuhkan agar login staging hidup

**Selesai 5 Desember 2026, 00.32.** Pemilik mengizinkan perbaikan. Langkah yang diambil:

1. Keycloak dihentikan; H2 lama dicadangkan ke `C:/Users/ASUS/tools/keycloak/h2-backup-20261205` (berkas `keycloakdb.mv.db` dan trace).
2. Basis data H2 baru dibuat, lalu realm `sewakampus` diimpor dari `C:/Users/ASUS/tools/keycloak/realm-sewakampus.json` (sumber yang sama dengan 30 November). Akun `hanan`, `mahesa`, dan `admin` ikut terimpor; kata sandi tidak diubah.
3. Admin bootstrap baru dibuat lewat `KC_BOOTSTRAP_ADMIN_USERNAME`/`KC_BOOTSTRAP_ADMIN_PASSWORD`. Kredensialnya disimpan **di luar repo** pada `C:/Users/ASUS/tools/kc-admin-5dec.txt` dan tidak ditulis di dokumen ini.
4. Lewat Admin API: redirect URI client `sewakampus-local` ditambah untuk tunnel 5 Desember dan localhost; `post.logout.redirect.uris` diarahkan ke `/logout/callback` kedua alamat; tema `sewakampus`, internasionalisasi `id`/`en`, dan default `id` dipasang ulang.
5. Sesudah itu login lewat tunnel berhasil: `hanan` → `/student/dashboard`, `admin` → `/admin/dashboard`, lintas role 403, katalog 12 barang, form listing 200, keluar kembali ke `/login`.

Batas: metadata login lama (riwayat sesi) ikut tereset karena basis data baru. Data aplikasi di MySQL tidak tersentuh. Berkas realm di `data/import` dibiarkan agar pemulihan bisa diulang bila H2 hilang.
