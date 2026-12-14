**Status:** Ada. Bukti staging menyala ulang setelah PR #99 digabung, 14 Desember 2026. Bukan penilaian Gate 3.

# P15 — Staging 14 Desember 2026 (UI Astryx)

**Waktu:** Minggu, 14 Desember 2026, 16.20–16.30 WIB.
**Sifat:** bukti teknis sementara. Nama tunnel berubah setiap `cloudflared` dijalankan ulang.

## 1. Alamat layanan

| Layanan | Alamat | Keterangan |
|---|---|---|
| Aplikasi | `https://packing-reno-foster-anymore.trycloudflare.com` | tunnel `cloudflared` ke `127.0.0.1:8000` |
| Keycloak 26.4.0 | `https://adaptation-gym-expect-arab.trycloudflare.com` | tunnel ke `127.0.0.1:8080`, dijalankan dengan `--hostname` publik |
| MySQL 8.0.43 | `127.0.0.1:3311` | tidak diekspos ke internet |

Branch yang berjalan: `dev` pada `c515c41` (merge PR #99, UI Astryx). Tidak ada sandi yang ditulis di dokumen ini.

## 2. Perubahan konfigurasi

1. `.env` aplikasi: `APP_URL` dan `KEYCLOAK_REDIRECT_URI` ke URL tunnel aplikasi, `KEYCLOAK_SERVER_URL` ke URL tunnel Keycloak. Cadangan konfigurasi lokal ada di `08_Source/.env.bak-local`.
2. Client `sewakampus-local`: `redirectUris` berisi callback tunnel aplikasi dan `http://127.0.0.1:8000/auth/keycloak/callback`; `post.logout.redirect.uris` berisi `/logout/callback` untuk kedua alamat.
3. Keycloak dijalankan dengan `--hostname=<URL tunnel>` agar issuer dan endpoint yang dikirim ke browser memakai HTTPS publik. Tanpa flag ini, browser diarahkan ke `http://127.0.0.1:8080` dan login gagal.
4. Tema `sewakampus` tetap terpasang; CSS tema dilayani dari deployment Keycloak.

## 3. Hasil pemeriksaan

| # | Pemeriksaan | Hasil |
|---|---|---|
| 1 | `GET /login` di URL publik | `200`, tanpa rujukan aset `http://127.0.0.1` |
| 2 | `GET /realms/sewakampus/.well-known/openid-configuration` di URL publik | `200`; `authorization_endpoint` memakai domain tunnel Keycloak |
| 3 | Tombol "Masuk dengan akun kampus" | diarahkan ke halaman login Keycloak publik, judul "Masuk ke SewaKampus" |
| 4 | Login OIDC akun UAT P1 | berhasil, mendarat di `/student/dashboard` |
| 5 | `/student/dashboard` | `200`, "Area mahasiswa \| SewaKampus" |
| 6 | `/items` | `200`, "Katalog \| SewaKampus" |
| 7 | `/bookings` | `200`, "Pengajuan sewa \| SewaKampus" |
| 8 | CSS tema Keycloak | `200` di `/resources/sewakampus/login/sewakampus.css` |

## 4. Batasan

- Tunnel `trycloudflare` bersifat sementara dan publik. Siapa pun yang memegang URL dapat membuka halaman login. Staging dimatikan setelah dipakai.
- Data yang tampil adalah data UAT di basis data lokal, bukan data produksi.
- Bila `cloudflared` atau Keycloak dijalankan ulang, alamat berubah dan `.env` serta redirect URI client harus diselaraskan lagi.
- Akun UAT dipakai untuk pemeriksaan; kredensialnya tetap berada di `07_Evidence/P15-UAT-Kit/`, tidak disalin ke dokumen ini.
