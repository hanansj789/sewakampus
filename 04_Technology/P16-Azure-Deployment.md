**Status:** Ada. Catatan deployment aktual setelah migrasi ke Azure VM, 20 Desember 2026; verifikasi endpoint diulang 24 Desember 2026.

# P16 — Deployment Aktual Azure VM (Pasca-Migrasi)

Dokumen ini melengkapi `04_Technology/P16-Deployment-Detailed.md`. Bagian Panel A di dokumen itu adalah snapshot 13 Desember 2026 (saat UAT, masih di laptop). Sejak **20 Desember 2026**, staging/demo SewaKampus berjalan di VM Azure dan tidak lagi bergantung pada laptop.

## 1. Ringkasan lingkungan

| Komponen | Nilai |
|---|---|
| Penyedia | Microsoft Azure for Students |
| Resource group / VM | `rg-sewakampus-prod` / `vm-sewakampus` |
| Region | `indonesiacentral` (Jakarta) |
| Ukuran VM | `Standard_B2ats_v2`, 2 vCPU, 1 GiB RAM + 4 GiB swap |
| OS | Ubuntu 24.04.5 LTS |
| Disk OS | 30 GB (terpakai ~7,4 GB saat pemeriksaan 24 Des 2026) |
| Web server | Nginx 1.24.0 → PHP 8.4.28 FPM |
| Aplikasi | Laravel 11, source dari repo `hanansj789/sewakampus` (`main`) |
| Database | MySQL 8.0.46 (Ubuntu), database `sewakampus` |
| Identitas | Keycloak 26.4.0 (H2 dev mode, data realm disalin dari snapshot UAT) |
| JVM | OpenJDK 21.0.13.1 |
| Tunnel | Cloudflare named tunnel `sewakampus-staging`, service `cloudflared-sewakampus` |
| Domain | `https://app.sewakampus.tech`, `https://auth.sewakampus.tech` (tetap) |
| Manajemen layanan | systemd: `mysql`, `nginx`, `php8.4-fpm`, `keycloak`, `cloudflared-sewakampus`; semua `active` dan `enabled` |

Kredensial, `.env`, kunci SSH, dan berkas tunnel tidak disimpan di repo publik.

## 2. Topologi aktual

```mermaid
flowchart LR
    B["Peramban mahasiswa"] -->|"HTTPS 443"| CF["Cloudflare\napp.sewakampus.tech\nauth.sewakampus.tech"]
    CF -->|"Named tunnel\ncloudflared-sewakampus"| T["VM Azure — Ubuntu 24.04"]

    subgraph VM["vm-sewakampus (1 GiB RAM + 4 GiB swap)"]
        N["Nginx :80"] --> PHP["PHP 8.4-FPM → Laravel 11"]
        PHP -->|"PDO 127.0.0.1:3306"| DB["MySQL 8.0.46\nsewakampus"]
        PHP -->|"OIDC + PKCE via HTTPS publik"| KC["Keycloak 26.4.0 :8080"]
        PHP --> FS["storage/app\nfoto privat"]
        KC --> H2["H2 dev file\nrealm sewakampus"]
    end

    T --> N
    CF -->|"auth.sewakampus.tech"| KC
```

Alur request:

1. Peramban membuka `app.sewakampus.tech` atau `auth.sewakampus.tech` melalui Cloudflare (HTTPS di tepi Cloudflare).
2. `cloudflared-sewakampus` di VM meneruskan `app.sewakampus.tech` ke `127.0.0.1:80` (Nginx → PHP-FPM → Laravel) dan `auth.sewakampus.tech` ke `127.0.0.1:8080` (Keycloak).
3. Laravel memakai MySQL lokal `127.0.0.1:3306` dan disk privat VM; login memakai OIDC + PKCE ke Keycloak dengan issuer `https://auth.sewakampus.tech/realms/sewakampus`.
4. Semua layanan berjalan sebagai service systemd dan otomatis menyala kembali setelah reboot VM.

## 3. Yang dipindahkan dari laptop

| Objek | Asal | Tujuan VM |
|---|---|---|
| Aplikasi Laravel | repo lokal / GitHub `main` | `/opt/sewakampus/repo/08_Source` |
| Database | dump MySQL lokal `sewakampus.sql` | MySQL 8 VM, database `sewakampus` (14 tabel + 2 view) |
| Foto/unggahan | `storage/app` (arsip 17 MB) | `storage/app` Laravel di VM (57 berkas) |
| Tema Keycloak | `keycloak/themes/sewakampus` | `/opt/keycloak/current/themes/sewakampus` |
| Realm Keycloak | salinan H2 setelah Keycloak lokal dihentikan | `/opt/keycloak/current/data/h2` |
| Konfigurasi tunnel | config laptop | `/etc/cloudflared/config.yml` di VM |
| Konfigurasi aplikasi | `.env` dengan APP_KEY dan client secret yang sama | `.env` di VM, permission `640 root:www-data`, di luar Git |

## 4. Langkah migrasi dan cutover

1. VM Ubuntu 24.04 dibuat di Azure, lalu dipasang swap 4 GiB karena RAM tersedia hanya 1 GiB.
2. Provisioning memasang MySQL 8, Nginx, PHP 8.4-FPM + ekstensi Laravel (PPA `ondrej/php` dipakai karena `composer.lock` membutuhkan PHP ≥ 8.4), Java 21, Keycloak 26.4.0, dan cloudflared.
3. Database dump diimpor; user MySQL aplikasi dibuat dengan password acak baru; `.env` memakai kredensial baru tanpa mengubah APP_KEY/client secret.
4. `composer install --no-dev`, `storage:link`, cache config/view/route, dan permission storage dijalankan sebagai `www-data`.
5. Keycloak lokal dihentikan untuk menyalin H2 yang bersih; H2 lalu diekstrak ke VM. Keycloak dijalankan dengan `--hostname=https://auth.sewakampus.tech --proxy-headers=xforwarded`.
6. Service systemd `cloudflared-sewakampus` dijalankan di VM dengan named tunnel yang sama; tunnel laptop dihentikan dan autostart-nya dinonaktifkan. Service lokal laptop (Laravel, MySQL, Keycloak, cloudflared) dihentikan.

## 5. Verifikasi

Pemeriksaan 20 Desember 2026 (migrasi) dan 24 Desember 2026 (cek ulang endpoint):

| Pemeriksaan | Hasil |
|---|---|
| `https://app.sewakampus.tech/login` | `200` |
| Discovery Keycloak `https://auth.sewakampus.tech/realms/sewakampus/.well-known/openid-configuration` | `200`; issuer `https://auth.sewakampus.tech/realms/sewakampus` |
| `GET https://app.sewakampus.tech/auth/keycloak/redirect` tanpa sesi | `302` ke halaman login Keycloak dengan PKCE `S256` |
| Login penuh akun UAT P1 lewat Keycloak | berhasil, mendarat di `/student/dashboard` (`200`) |
| Katalog `/items` | `200`; gambar barang di `/items/{id}/photos/{id}` mengembalikan `200` |
| Isi database setelah impor | 33 users, 39 items, 30 categories, 25 bookings |
| Berkas storage | 57 berkas |
| Service di VM | `mysql`, `nginx`, `php8.4-fpm`, `keycloak`, `cloudflared-sewakampus` semuanya `active` dan `enabled` |
| Laptop setelah cutover | tidak ada listener port 3311/8000/8080; tidak ada proses `cloudflared` atau Java Keycloak yang berjalan |

## 6. Batas dan risiko yang masih ada

- **Satu VM, satu titik gagal.** VM mati/di-deallocate → kedua domain tidak tersedia. Tidak ada replika atau load balancer.
- **RAM kecil.** 1 GiB RAM ditambah swap 4 GiB; saat pemeriksaan 24 Des 2026 terpakai ~420 MiB RAM dan ~678 MiB swap. Ini cukup untuk demo/UAT kecil, bukan jaminan kapasitas 300 pengguna.
- **Keycloak H2 mode pengembangan.** Realm belum dipindah ke MySQL dan belum ada ekspor/backup terjadwal. H2 hanya dicadangkan manual lewat snapshot migrasi.
- **Backup belum terjadwal/offsite.** Database masih manual; belum ada bucket terpisah atau retensi otomatis.
- **Belum seluruh target produksi.** Redis, MinIO, queue worker, monitoring, HSTS, rate limit, MFA admin, uji beban, dan prosedur rollback belum dijalankan.
- **TLS ada di Cloudflare.** Nginx hanya origin HTTP lokal di VM; tidak ada sertifikat TLS langsung di VM.
- **Biaya.** VM memakai kredit Azure for Students; perkiraan komponen berdasarkan harga publik saat perencanaan sekitar $8–12/bulan. Angka tagihan aktual ada di portal Azure.
- **Bukan produksi penuh.** Sebut sebagai staging/demo yang tidak lagi bergantung laptop, bukan layanan produksi ber-SLA.

## 7. Rujukan

- `04_Technology/P16-Deployment-Detailed.md` — snapshot aktual 13 Des 2026, target produksi, dan perbandingan.
- `09_Pitch/P16-Adendum-Deployment-Azure.md` — catatan singkat untuk laporan akhir P16.
- `07_Evidence/P15-DEMO-CHECKLIST.md` — checklist demo yang sudah disesuaikan ke lingkungan Azure.
- `07_Evidence/P15-UAT-SUS.md` dan `07_Evidence/P15-Restore-Test.md` — bukti UAT dan restore sebelum migrasi (tetap historis, tidak diubah).
