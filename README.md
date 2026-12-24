# SewaKampus Architecture Repository

Repositori arsitektur enterprise dan MVP **SewaKampus** untuk sprint P13–P16, Kelas R001, Kelompok 1, mata kuliah Arsitektur Sistem Perusahaan.

**Status:** Final P16 (18 Desember 2026). **Pembaruan deployment 20–24 Desember 2026:** staging/demo aktual berjalan di VM Azure, bukan laptop lagi; lihat [`04_Technology/P16-Azure-Deployment.md`](04_Technology/P16-Azure-Deployment.md). Disusun dengan TOGAF ADM 10 dan dimodelkan dengan ArchiMate 3.2, BPMN 2.0, serta UML 2.5.1. Status penilaian dosen tidak diisi di repo ini.

## 1. Ringkasan akhir P13–P16

| Area | Hasil akhir |
|---|---|
| Lima fitur Must | Listing barang, ketersediaan/kalender, pengajuan dan persetujuan, serah terima OUT/RETURN dengan foto, serta rating/ulasan |
| Data | 14 tabel, 151 kolom, 22 foreign key, 2 view; ERD final sudah dicocokkan ke MySQL 8.0.43 `sewakampus`; database di VM Azure memakai MySQL 8.0.46 |
| Aplikasi | Laravel 11, MySQL 8, Keycloak 26 (OIDC + PKCE); 80 tes otomatis dengan 252 assertion |
| UAT P15 | 3 pengguna proksi mahasiswa di luar tim, asinkron dan tanpa rekaman, 13 Desember 2026; SUS rata-rata **75,83** (P1 72,5; P2 65; P3 90); 12/15 kasus black-box lulus, 3 terblokir fitur admin yang belum dibangun. **Bukan validasi mitra.** |
| Demo Day P16 | Panel dosen memberi tiga umpan balik: fitur rekap admin, peningkatan UI/UX + landing page, serta menu Manajemen di admin berisi grafik peminjaman bulan ini vs bulan kemarin untuk menilai untung/rugi. Ketiganya dicatat sebagai backlog pasca-P16. |
| Batas yang diakui | Verifikasi KTM, sengketa, deposit nyata, notifikasi email, dan layar admin lanjutan belum selesai; staging/demo berjalan di satu VM Azure (1 GiB RAM + 4 GiB swap), memakai Keycloak H2, dan belum punya backup terjadwal/offsite. |

Rincian lengkap ada di laporan akhir dan bukti yang ditautkan di bawah.

## 2. Berkas final yang paling sering dibuka

| Kebutuhan | File |
|---|---|
| Laporan akhir (PDF final) | [`09_Pitch/LaporanAkhir_R001_SewaKampus.pdf`](09_Pitch/LaporanAkhir_R001_SewaKampus.pdf) |
| Laporan akhir (DOCX editable) | [`09_Pitch/LaporanAkhir_R001_SewaKampus_v3.docx`](09_Pitch/LaporanAkhir_R001_SewaKampus_v3.docx) |
| Lembar Pengesahan bertanda tangan | [`09_Pitch/Lembar-Pengesahan-R001-SewaKampus.pdf`](09_Pitch/Lembar-Pengesahan-R001-SewaKampus.pdf) |
| Deck Demo Day P16 | [`09_Pitch/P16-Demo-Day-Deck-SewaKampus.pdf`](09_Pitch/P16-Demo-Day-Deck-SewaKampus.pdf) |
| Naskah presentasi | [`09_Pitch/Naskah-Presentasi-Mahesa-P16-SewaKampus.pdf`](09_Pitch/Naskah-Presentasi-Mahesa-P16-SewaKampus.pdf) |
| Laporan UAT dan SUS | [`07_Evidence/P15-UAT-SUS.md`](07_Evidence/P15-UAT-SUS.md) |
| Panduan UAT peserta | [`07_Evidence/P15-UAT-Kit/README-PAKET-UAT.md`](07_Evidence/P15-UAT-Kit/README-PAKET-UAT.md) |
| Catatan ERD final dan rekonsiliasi skema | [`02_Data/P16-ERD-Notes.md`](02_Data/P16-ERD-Notes.md) |
| ERD final | [`02_Data/P16-ERD-Final.png`](02_Data/P16-ERD-Final.png) |
| BPMN As-Is dan To-Be (satu file dua halaman) | [`01_Business/P16-BPMN-SewaKampus.drawio`](01_Business/P16-BPMN-SewaKampus.drawio) |
| Deployment aktual Azure VM (pasca-migrasi 20 Des 2026) | [`04_Technology/P16-Azure-Deployment.md`](04_Technology/P16-Azure-Deployment.md) |
| Addendum laporan P16 untuk deployment Azure | [`09_Pitch/P16-Adendum-Deployment-Azure.md`](09_Pitch/P16-Adendum-Deployment-Azure.md) |
| Deployment aktual 13 Des 2026, target, dan batasnya | [`04_Technology/P16-Deployment-Detailed.md`](04_Technology/P16-Deployment-Detailed.md) |
| Menjalankan aplikasi | [`08_Source/README.md`](08_Source/README.md) |
| Panduan pengguna aplikasi | [`08_Source/docs/panduan-pengguna.md`](08_Source/docs/panduan-pengguna.md) |
| Catatan pembersihan repo | [`06_Governance/P16-REPO-CLEANUP.md`](06_Governance/P16-REPO-CLEANUP.md) |

## 3. Struktur repo

| Folder | Isi |
|---|---|
| `00_Vision/` | Vision v1.0 dan MoSCoW lima Must |
| `01_Business/` | BPMN, use case, user story, BMC, BPMN final P16 |
| `02_Data/` | ERD, kamus data, bukti 3NF, catatan ERD final |
| `03_Application/` | struktur aplikasi, OpenAPI, wireframe, prototipe UI |
| `04_Technology/` | topologi, NFR, keamanan, hosting, TCO, deployment P16 |
| `05_Opportunities/` | gap analysis, roadmap, rencana migrasi |
| `06_Governance/` | ADR, Change Request, charter, DoD, traceability, gate, pembersihan repo |
| `07_Evidence/` | papan kerja, bukti uji, UAT, SUS, restore test, screenshot |
| `08_Source/` | aplikasi Laravel 11, SQL kanonik, tema Keycloak, tes |
| `09_Pitch/` | laporan akhir, Lembar Pengesahan, deck, naskah presentasi |
| `docs/` | catatan pendukung UI/token dan screenshot before–after |

## 4. Stack dan cara menjalankan

**Demo aktual (sejak 20 Desember 2026):** VM Azure for Students `vm-sewakampus` (Ubuntu 24.04, region `indonesiacentral`, 2 vCPU, 1 GiB RAM + 4 GiB swap) menjalankan Nginx 1.24.0 → PHP 8.4.28 FPM → Laravel 11, MySQL 8.0.46, Keycloak 26.4.0 (H2, mode pengembangan), dan `cloudflared-sewakampus` sebagai named tunnel untuk `https://app.sewakampus.tech` dan `https://auth.sewakampus.tech`. Semua layanan memakai systemd dan tidak lagi bergantung pada laptop. Rincian, langkah migrasi, verifikasi, dan risiko: [`04_Technology/P16-Azure-Deployment.md`](04_Technology/P16-Azure-Deployment.md).

**Snapshot P16 (13 Desember 2026):** sebelum migrasi, demo berjalan di satu laptop dengan dua Cloudflare quick tunnel; catatan historisnya ada di `04_Technology/P16-Deployment-Detailed.md` Panel A.

**Target produksi:** satu VPS Ubuntu dengan Docker Compose, Nginx, MySQL, Keycloak, Redis, MinIO, backup offsite, dan HTTPS (lihat `04_Technology/P16-Deployment-Detailed.md` serta laporan Bab 5). VM Azure saat ini belum menjalankan Redis, MinIO, queue worker, atau backup terjadwal.

Ringkasan lokal:

```bash
cd 08_Source
composer install
cp .env.example .env
php artisan key:generate
php artisan serve --host=127.0.0.1 --port=8000
```

Butuh MySQL 8, Keycloak 26, dan realm `sewakampus`. Panduan lengkap ada di [`08_Source/README.md`](08_Source/README.md).

**Tautan demo publik:** `https://app.sewakampus.tech` dan `https://auth.sewakampus.tech` (staging/demo di VM Azure; tidak lagi bergantung pada laptop). Jika layanan tidak bisa dibuka, periksa status VM dan service systemd (`mysql`, `nginx`, `php8.4-fpm`, `keycloak`, `cloudflared-sewakampus`). Untuk pengembangan lokal tetap bisa mengikuti panduan `08_Source/README.md`.

## 5. Alur branch dan kontribusi

- `main` — rilis dan submission final.
- `dev` — branch tetap yang dipertahankan sebagai riwayat integrasi; rilis P16 ada di `main`.
- Branch kerja: `feature/*`, `docs/*`, `fix/*`. Semua perubahan lewat Pull Request ke `main`; branch dihapus setelah merge.
- Commit memakai identitas anggota yang benar-benar mengerjakan. Panduan lengkap: [`CONTRIBUTING.md`](CONTRIBUTING.md).
- Akun kontributor terverifikasi: Hanan (`hanansj789`), Fharel (`fharellspv006`), Fazha (`fazalshj622-del`), Mahesa (`mahesa778`).

Remote publik: `https://github.com/hanansj789/sewakampus`. Jangan commit rahasia, `.env`, kata sandi, atau data pribadi.

## 6. Dokumen di luar repo ini

`AGENTS.md`, `DECISIONS.md`, `P13-STATUS.md`, `P13-DELIVERABLE-MATRIX.md`, `CONTEXT-PACK.md`, `LAPORAN/`, `DESAIN/`, dan `Tanda Tangan Kelompok/` berada di folder induk `SEWAKAMPUS`, tidak ikut di repo GitHub ini.

## 7. Batas dan risiko

- UAT memakai tiga pengguna proksi mahasiswa, bukan mitra institusi; hasilnya tidak boleh disebut validasi pasar atau validasi mitra independen.
- Tiga umpan balik Demo Day (rekap admin, UI/UX + landing page, menu Manajemen/grafik bulanan) adalah backlog pasca-P16, belum fitur selesai.
- Verifikasi KTM, sengketa, deposit nyata, dan notifikasi email adalah gap yang dicatat di laporan.
- Staging/demo kini di satu VM Azure dan tidak lagi bergantung pada laptop; VM tetap satu titik gagal (1 GiB RAM + swap 4 GiB), Keycloak masih H2 tanpa backup terjadwal, dan backup database masih manual.
- Audit dependensi dan kontrol keamanan ada di `07_Evidence/P14-Security-Audit-Triage.md`; jangan menganggap temuan tersebut nol.
