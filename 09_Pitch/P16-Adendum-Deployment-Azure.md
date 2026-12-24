**Status:** Ada. Adendum pasca-P16 untuk mencatat migrasi deployment ke Azure VM, 20 Desember 2026.

# P16 — Adendum Deployment Azure (Pasca-Demo Day)

Laporan akhir `09_Pitch/LaporanAkhir_R001_SewaKampus.pdf` disusun sebelum migrasi ini (13–18 Desember 2026) dan masih menyebut staging berjalan di satu laptop dengan dua Cloudflare quick tunnel. Sejak **20 Desember 2026**, deployment aktual sudah pindah ke VM Azure; laporan akhir sengaja tidak diubah agar tetap sama dengan berkas yang sudah dikumpulkan.

## Perubahan utama

| Sebelum (snapshot P16) | Sesudah (20 Desember 2026) |
|---|---|
| Staging di satu laptop Windows | VM Azure for Students `vm-sewakampus`, Ubuntu 24.04, region `indonesiacentral` |
| Dua quick tunnel dengan URL acak | Named Cloudflare Tunnel tetap untuk `app.sewakampus.tech` dan `auth.sewakampus.tech` |
| Laravel `artisan serve` port 8000, tanpa Nginx | Nginx 1.24.0 → PHP 8.4.28 FPM → Laravel 11 |
| MySQL laptop port 3311 | MySQL 8.0.46 di VM, database `sewakampus` (data dipindahkan) |
| Keycloak 26.4.0 H2 di laptop | Keycloak 26.4.0 H2 di VM (data realm disalin; H2 tetap mode pengembangan) |
| Bergantung laptop menyala | Layanan VM berjalan lewat systemd dan tidak bergantung laptop |
| Foto di disk laptop | Foto di disk privat VM (57 berkas dipindahkan) |

## Yang tidak berubah

- Domain publik tetap `https://app.sewakampus.tech` dan `https://auth.sewakampus.tech`.
- Aplikasi, lima fitur Must, skema database, dan data hasil UAT tetap sama.
- Batas yang diakui tetap: belum production penuh, Keycloak H2, belum ada backup terjadwal/offsite, Redis/MinIO/worker/HSTS/rate-limit/MFA/uji beban belum ada.

## Verifikasi singkat

- `/login` `200`, discovery Keycloak `200`, redirect OIDC `302` ke Keycloak (`S256`), login UAT P1 berhasil sampai `/student/dashboard`, `/items` dan gambar `200`.
- Service VM (`mysql`, `nginx`, `php8.4-fpm`, `keycloak`, `cloudflared-sewakampus`) aktif; laptop tidak lagi menjalankan service staging.

Rincian teknis, langkah migrasi, dan risiko ada di `04_Technology/P16-Azure-Deployment.md`.
