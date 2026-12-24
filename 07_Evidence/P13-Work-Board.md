# Papan Kerja P13 — SewaKampus

**Status:** Ada. Empat kartu, satu per anggota.
**Diperbarui:** 24 November 2026 (review silang telah dilakukan (SK-024))

Aturan: satu kartu satu orang. Perpindahan status hanya boleh dilakukan setelah bukti file ada. Status per butir yang berlaku ada di `P13-DELIVERABLE-MATRIX.md`; papan ini mencatat kepemilikan kartu, bukan menggantikan matriks.

## Ringkasan

Dihitung per baris tugas, bukan per deliverable; satu deliverable bisa muncul di dua baris. Status per deliverable ada di matriks.

| Anggota | Peran | Kartu | Selesai | Sebagian | Belum |
|---|---|---|---|---|---|
| Hanan | CEO/PO + Analyst formal | K-01 | 9 | 0 | 0 |
| Fharel | Analyst/UI/UX pelaksana | K-02 | 6 | 0 | 0 |
| Fazha | Programmer + Database Architect | K-03 | 10 | 0 | 0 |
| Mahesa | Network/DevOps + QA/notulis | K-04 | 5 | 0 | 0 |

Status **Selesai** berarti artefak lengkap, sudah direview silang internal (SK-024), dan diterima pemilik. Ini bukan penilaian dosen. P13-05 muncul di dua baris (use case dan user story), jadi jumlah baris Selesai di sini tiga puluh satu, sedangkan deliverable Selesai di matriks dua puluh tiga.

## K-01 — Hanan: visi, prioritas, dan keputusan

| Tugas | Deliverable | Status | Bukti |
|---|---|---|---|
| Susun Vision v1.0 | P13-01 | Selesai | `00_Vision/P13-Vision-v1.0.md` (final, disetujui 24 Nov 2026) |
| Kunci lima Must dan MoSCoW | P13-02 | Selesai | `00_Vision/P13-MoSCoW-Backlog.md` (final) |
| DoD dan Team Charter | P13-03 | Selesai | `06_Governance/P13-Definition-of-Done.md`, `06_Governance/P13-Team-Charter.md`, `P13-Team-Charter.pdf` (tanda tangan tertanam) |
| Traceability lima baris | P13-14 | Selesai | `06_Governance/P13-Traceability-Matrix.md` |
| Brief Gate 1 dan naskah lima menit | P13-15 | Selesai | `06_Governance/P13-Gate-1-Brief.md` |
| Audit kesesuaian jobdesc per role | P13-01–P13-15 | Selesai | `06_Governance/P13-Role-Coverage.md` |
| Minta persetujuan tiga anggota atas Vision dan charter | P13-01, P13-03 | Selesai | Pernyataan pemilik proyek 24 Nov 2026; tanda tangan charter 23 Nov 2026 |
| Konfirmasi mitra UAT dan jadwal P15 | PR14-01 | Selesai | `07_Evidence/PR14-01-UAT-Partner-Plan.md` (tiga peserta proksi, jadwal P15) |
| Business Model Canvas | PR14-02 | Selesai | `01_Business/P13-BMC.drawio` + `.png` |

## K-02 — Fharel: proses, kebutuhan, dan tampilan

| Tugas | Deliverable | Status | Bukti |
|---|---|---|---|
| Use case tujuh alur | P13-05 | Selesai | `01_Business/P13-Use-Cases.md`, `01_Business/P13-Use-Case-Diagram.drawio` + `.png` |
| Delapan user story dan acceptance criteria | P13-05 | Selesai | `01_Business/P13-User-Stories.md` |
| Pisahkan BPMN to-be: booking dan handover–return | P13-04 | Selesai | `01_Business/P13-BPMN-To-Be-Booking.drawio` + `.png`, `01_Business/P13-BPMN-To-Be-Handover.drawio` + `.png` |
| Wireframe lima Must | P13-06 | Selesai | `03_Application/ux/SewaKampus-Wireframe.figcraft`, `03_Application/ux/P13-06-Wireframe.md`, `03_Application/ux/exports/WF-01` sampai `WF-09` |
| Prototipe clickable | PR14-03 | Selesai | `03_Application/ux/SewaKampus-High-Fidelity.figcraft`, `03_Application/ux/PR14-03-Prototype-FigCraft.md`, `03_Application/ux/exports/L-01` sampai `L-07` |
| Review UI halaman auth | P14-03 | Selesai | `07_Evidence/P14-03-UI-Review-Auth.md` (3 temuan, 4 lolos; screenshot 320/390) |

## K-03 — Fazha: data, kontrak, dan kode

| Tugas | Deliverable | Status | Bukti |
|---|---|---|---|
| Perbaiki kontrak foto kondisi | P13-13 | Selesai | `03_Application/openapi.yaml` (SK-014) |
| Kamus data 14 entitas | P13-08 | Selesai | `02_Data/P13-Data-Dictionary.md` |
| Bukti 3NF dan kecocokan ERD | P13-07 | Selesai | `02_Data/P13-ERD.drawio` (17 relasi), `02_Data/P13-3NF-Proof.md`, `02_Data/P13-ERD-Use-Case-Check.md` |
| DDL dan seed | PR14-04, PR14-05 | Selesai | `08_Source/database/sql/001_init.sql`, `seed.sql` (30 kategori/30 pengguna/30 barang), `07_Evidence/PR14-04-DDL-Run-Log.md` |
| Jalankan DDL di database kosong | PR14-04 | Selesai | `07_Evidence/PR14-04-DDL-Run-Log.md` (MySQL 8.0.43) |
| Verifikasi ulang skema dan seed | PR14-04 | Selesai | `08_Source/database/sql/002_verify.sql`, `07_Evidence/PR14-04-DB-Verification-Run.md` (16 pemeriksaan PASS) |
| Struktur aplikasi dan ADR | P13-09 | Selesai | `03_Application/P13-App-Structure.md`, `06_Governance/ADR-002-application-structure.md` |
| Programmer handoff Laravel | P13-09, PR14-06 | Selesai | `08_Source/docs/PROGRAMMER-HANDOFF.md` |
| Login lokal dan role | PR14-06 | Selesai | `08_Source/` (Laravel + Keycloak OIDC/PKCE + middleware role); `07_Evidence/PR14-06-Local-Login-Role-Run-Log.md` (16 test/70 assertion dan smoke test browser lokal STUDENT/ADMIN) |
| README aplikasi lokal | PR14-07 | Selesai | `08_Source/README.md`; bukti run di `07_Evidence/PR14-06-Local-Login-Role-Run-Log.md` |

## K-04 — Mahesa: teknologi, risiko, dan catatan

| Tugas | Deliverable | Status | Bukti |
|---|---|---|---|
| NFR | P13-11 | Selesai | `04_Technology/P13-NFR.md` |
| Security baseline | P13-11 | Selesai | `04_Technology/P13-Security-Baseline.md` |
| Topologi as-is dan to-be | P13-11 | Selesai | `04_Technology/P13-Topology-As-Is.md` (as-is kualitatif lingkungan mahasiswa), `DESAIN/Phase D - SewaKampus.drawio` (to-be) |
| Runbook stack lokal | P13-11 | Selesai | `04_Technology/P13-Local-Stack-Runbook.md` |
| Notulen dan progres jobdesc | P13-12 | Selesai | `07_Evidence/P13-Standup-Minutes.md` (catatan progres asinkron, bukan risalah rapat) |
| Opsi hosting dan biaya | PR14-08 | Selesai | `04_Technology/P13-Hosting-Options.md` (empat opsi, termasuk Oracle Always Free $0); enam butir biaya belum diverifikasi untuk TCO |

## Catatan

- Review silang P13 telah dilakukan dan disetujui (SK-024/CR-007). Status **Selesai** menyatakan artefak lengkap dan sudah direview internal; bukan penilaian dosen.
- Remote publik `https://github.com/hanansj789/sewakampus` aktif. `main` dan `dev` sudah di-push; branch per role: `feature/ceo-governance`, `feature/analyst-usecase`, `feature/database-model`, `feature/programmer-app`, `feature/network-devops`.
- Session 3 menambah `03_Application/ux/DESIGN.md`, prototipe hi-fi desktop tujuh layar, wireframe sembilan layar, dokumentasi, test case, dan rencana UAT.
- Pada 24 November 2026, PR14-06/07 ditambahkan pada branch `feature/pr14-local-login-role` berdasarkan pengecualian CR-003/SK-020. Test otomatis 16/16 dan smoke test browser lokal berhasil.
- Arah desain mewah-minimalis (gading–perunggu, Playfair Display) mengacu ke Inspirato, Turo, dan Hygglo. Foto Wikimedia Commons dipakai dengan kredit.
- `CODEOWNERS` tidak diwajibkan (SK-021). Remote publik dan lima branch role sudah ada; collaborator sudah masuk, branch protection belum aktif.
- PR14-01 dan PR14-08 ditutup internal pada 24 November 2026. Gate 1 tetap belum dinilai dosen.

## Pembaruan 4 Desember 2026

Papan ini tidak diubah kartunya. Yang ditambahkan hanya keadaan P15 agar tidak basi.

- Pekerjaan P15 sekarang berpusat pada UAT (dijadwalkan 6 Desember 2026, 19.00–20.30 WIB, Discord) dan dry-run pitch.
- Per 4 Desember 2026: UAT belum terjadi; belum ada skor SUS; pitch belum dilatih; peer review belum terjadi.
- Staging, MySQL, Keycloak, dan Laravel mati sejak 3 Desember 2026. Tidak dinyalakan ulang pada pemeriksaan 4 Desember.
- `php artisan test` tidak dijalankan ulang 4 Desember karena database mati. Angka terakhir tetap 80 tes / 252 assertion per 1 Desember 2026.
- Bukti P15 yang diperbarui: `07_Evidence/P15-Gate-3.md`, `P15-UAT-Plan.md`, `P15-Staging-Restart.md`, `P14-PR15-Conformance.md`, `P15-Peer-Review-Template.md`, `09_Pitch/P15-Dry-Run-Pitch.md`.

## Pembaruan 13 Desember 2026 — hasil UAT

- UAT asinkron berjalan: 3 peserta (P1, P2, P3), 3 respons final. Laporan dan skor ada di `07_Evidence/P15-UAT-SUS.md`.
- Skor SUS: P1 72,5; P2 65; P3 90; rata-rata 75,83.
- Temuan utama: urutan serah terima dua pihak tidak dijelaskan, alasan penolakan tidak tampil, rincian sewa/deposit tercampur, kalender tidak bisa diklik.
- Verifikasi database: satu transaksi selesai dengan OUT/RETURN dan rating; satu transaksi berhenti di `HANDED_OVER` karena penyewa tidak mengonfirmasi pengembalian.
- Gate 3 butir 2 berubah dari "belum" menjadi "ada, laporan + skor; belum dinilai dosen". Butir 5 tetap menunggu latihan pitch dan peer review.
- Spreadsheet respons: `https://docs.google.com/spreadsheets/d/1BK3uzUD_kKbl1Tjs_Vqjtp27XtEZ3g2igzQizRdztwY/edit`.

## Pembaruan 14 Desember 2026 — tata letak laporan P16

- DOCX dan PDF laporan akhir dirapikan tanpa menulis ulang isi: penomoran Romawi untuk halaman depan, angka Arab mulai Bab 1, Heading 1 rata tengah, tabel dinormalkan ke 14 cm, tabel AI memuat OpenCode/ChatGPT/Gemini, dan halaman Identitas Kelompok ditambahkan.
- Hasil: PDF 66 halaman (halaman depan i–xi, Bab 1 di halaman 1), tanpa halaman kosong dan tanpa teks melewati margin.
- Bukti: `LAPORAN-P16/LaporanAkhir_R001_SewaKampus.pdf`; catatan perubahan di `SEWAKAMPUS/P13-STATUS.md`.
- Belum: 8.2, 8.4, tanda tangan, Lampiran E, dan nama anggota pada kolom "Anggota pengguna" tabel AI.

## Pembaruan 14 Desember 2026 — laporan v2 dari template

- Laporan dibangun ulang dari salinan template dosen menjadi `LaporanAkhir_R001_SewaKampus_v2.docx` dan `.pdf` (62 halaman).
- Tabel 1.3, 1.5, 2.2, 2.3, dan 5.3 disamakan dengan kolom template; Lembar Pengesahan memakai satu baris per dosen.
- Gambar baru disimpan di `07_Evidence/P16-Figures/`: peta pengaruh–kepentingan, Motivation viewpoint, struktur tim, peta kapabilitas, dan arsitektur transisi.
- Verifikasi: halaman depan i–x, Bab 1 mulai halaman 1, tanpa halaman kosong, tanpa teks keluar margin, seluruhnya Times New Roman.

## Pembaruan 20–24 Desember 2026 — migrasi deployment ke Azure VM

- Staging/demo SewaKampus dipindahkan dari laptop ke VM Azure for Students `vm-sewakampus` (resource group `rg-sewakampus-prod`, region `indonesiacentral`, Ubuntu 24.04, 1 GiB RAM + 4 GiB swap, disk 30 GB). Domain tetap `app.sewakampus.tech` dan `auth.sewakampus.tech` melalui Cloudflare named tunnel.
- Stack aktual: Nginx 1.24.0, PHP 8.4.28 FPM, Laravel 11, MySQL 8.0.46, Keycloak 26.4.0 (H2), `cloudflared-sewakampus`; semua service systemd aktif dan enabled. Laptop tidak lagi menjalankan service staging.
- Verifikasi 20 Des 2026 dan cek ulang endpoint 24 Des 2026: `/login` `200`, discovery Keycloak `200`, redirect OIDC `302`, login UAT P1 sampai `/student/dashboard`, `/items` dan gambar `200`. Data: 33 users, 39 items, 30 categories, 25 bookings; 57 berkas storage.
- Dokumen baru: `04_Technology/P16-Azure-Deployment.md` dan `09_Pitch/P16-Adendum-Deployment-Azure.md`. Dokumen diselaraskan: `README.md`, `04_Technology/P16-Deployment-Detailed.md`, `08_Source/README.md`, `08_Source/docs/panduan-pengguna.md`, `07_Evidence/P15-DEMO-CHECKLIST.md`, `05_Opportunities/P15-Gap-Analysis.md`, `05_Opportunities/P15-Roadmap-Migration.md`, `06_Governance/CHANGE-REQUEST-LOG.md` (CR-009).
- Laporan akhir P16 (60 halaman) tidak diubah; perbedaan deployment dicatat di addendum. Batas yang masih terbuka: satu VM tanpa replika, Keycloak H2, backup manual, belum ada Redis/MinIO/worker/monitoring/HSTS/rate limit/MFA/uji beban.
