**Status:** Ada. Kesesuaian P14 dan PR sebelum P15, disusun 27 November 2026, diperbarui 4 Desember 2026.
**Dasar:** `Skenario_Project ASP R001.txt` hlm. 24 dan 27.

# P14 dan PR sebelum P15 — Kesesuaian

Dokumen ini menjawab satu hal: dari tabel jobdesc P14 dan PR sebelum P15, mana yang benar-benar selesai, mana yang belum, dan buktinya di mana. Gate 2 belum dinilai dosen.

## 1. P14 di kelas

| Peran | Tuntutan | Status | Bukti | Yang kurang |
|---|---|---|---|---|
| CEO (+QA) | ADR tech stack bersama Programmer dan Network | **Selesai** | `06_Governance/ADR-001-tech-stack.md`, disahkan 27 Nov 2026 | — |
| CEO (+QA) | Ubah Kartu Kejutan menjadi CR | **Ditunda** (SK-030) | `06_Governance/P14-Kartu-Kejutan-Worksheet.md` | Pemilik memutuskan melewati CR; butir 4 Gate 2 tetap kosong |
| CEO (+QA) | Uji 2 fitur pertama | **Selesai** | `07_Evidence/P14-QA-First-Features.md` (8 kasus) | — |
| Analyst | ≥15 test case black-box | **Selesai** | `07_Evidence/P14-Test-Run.xlsx` (15 kasus: 12 lulus, 3 terblokir) | Tiga kasus terblokir karena alur verifikasi KTM dan sengketa belum dibangun |
| Analyst | Cek UI implementasi vs prototipe | **Selesai** | `07_Evidence/P14-UI-Comparison.md` (S-01 sampai S-05, 10 selisih, 6 perbaikan) | — |
| Database | Implementasi DB: PK, FK, unique, check, indeks, view | **Selesai** | `001_init.sql` (14 PK, 22 FK, 17 unique, 26 check, indeks `ix_*`), `003_procedures.sql` (`v_booking_status_summary`), `PR14-04-DDL-Run-Log.md` | — |
| Database | Pair dengan Programmer | **Selesai secara peran** | SK-004: Database dan Programmer dipegang anggota yang sama (Fazha), direview Mahesa | Catatan sesi pair tertulis |
| Programmer | 2 fitur Must end-to-end | **Selesai** | `P14-M1-Run.md`, `P14-M2-Run.md` | — |
| Programmer | Merge lewat PR yang direview | **Selesai** | PR #20, #22 direview Hanan | — |
| Network | Topologi final + IP plan | **Selesai** | `04_Technology/P14-IP-Plan.md` | — |
| Network | Deployment diagram | **Selesai** | `04_Technology/P14-Deployment-Final.md` | — |
| Network | Checklist keamanan | **Selesai** | `04_Technology/P14-Security-Checklist.md` | — |
| Network | Deploy ke staging | **Selesai** | `07_Evidence/P14-Staging-Deploy.md`, `07_Evidence/P15-Staging-Restart.md` | Nama tunnel berganti setiap restart |

## 2. PR sebelum P15

Lima butir ringkas sesuai tabel:

| # | Butir | Status | Bukti |
|---|---|---|---|
| 1 | Gap analysis **dan** jadwal UAT terkonfirmasi | **Setengah** | Gap analysis selesai; jadwal ditetapkan 6 Des 2026 tetapi konfirmasi tertulis peserta belum ada |
| 2 | Skenario UAT + SUS 10 butir | **Selesai** | `P15-UAT-Plan.md`, `P15-SUS-Template.xlsx` (11 tugas, 10 pernyataan) |
| 3 | Transaksi proses kritis + backup dicoba | **Selesai** | `003_procedures.sql`, `P15-DB-Procedures.md`, `P15-Restore-Test.md` |
| 4 | Must #3 dan #4 + TCO 12 bulan | **Selesai** | `P14-M3-Run.md`, `P14-M4-Run.md`, `P15-TCO.md` |
| 5 | Datang ke P15 dengan MVP hampir lengkap | **Selesai** | Lima Must, 80 tes, staging hidup |

Rincian per peran:

| Peran | Tuntutan | Status | Bukti | Yang kurang |
|---|---|---|---|---|
| CEO | Gap analysis per domain | **Selesai** | `05_Opportunities/P15-Gap-Analysis.md` (4 domain, 20 butir) | — |
| CEO | Jadwal UAT P15 terkonfirmasi | **Sebagian** | jadwal 6 Des 2026, 19.00 WIB lewat Discord; tiga peserta ditetapkan lisan | Konfirmasi tertulis dan izin rekaman |
| Analyst | Skenario UAT + SUS 10 butir | **Selesai** | `07_Evidence/P15-UAT-Plan.md`, `P15-SUS-Template.xlsx` | — |
| Database | Transaksi/stored procedure proses kritis | **Selesai** | `003_procedures.sql`, `P15-DB-Procedures.md` | Prosedur belum dipanggil aplikasi |
| Database | Skrip backup | **Selesai** | `database/backup/backup.sh`, `P15-Restore-Test.md` | Backup belum terjadwal dan belum offsite |
| Programmer | Fitur Must ke-3 dan ke-4 | **Selesai** | `P14-M3-Run.md`, `P14-M4-Run.md`, PR #26, #28 | — |
| Programmer | Dokumentasi route/endpoint | **Selesai** | `03_Application/Route-Endpoint.md` (30 route fitur, 15 padanan kontrak, 19 belum dibangun) | — |
| Network | Estimasi TCO 12 bulan | **Selesai** | `04_Technology/P15-TCO.md` | Enam komponen belum diverifikasi |

## 3. DoD Gate 2

| Butir | Status | Bukti |
|---|---|---|
| Demo 2 Must end-to-end, database nyata | Siap | M1 dan M2, staging hidup |
| ADR tech stack disetujui CEO | Selesai | ADR-001 bagian Status |
| Topologi + deployment final, staging | Selesai | IP plan, deployment final, bukti staging 27 Nov dan 1 Des |
| CR Kartu Kejutan terdokumentasi | **Ditunda** (SK-030) | Worksheet ada, keputusan pemilik melewati CR |
| Tidak ada anggota nol kontribusi | Selesai | PR Hanan #16–#34, Fazha #20–#30, Mahesa #33, Fharel #36, #51, #67, #70, #72 |

## 4. Perubahan sejak 27 November 2026

| Tanggal | Perubahan | Bukti |
|---|---|---|
| 29 Nov 2026 | Polish UI lima alur dan format PHP masuk `dev` | PR #67 (Fharel), #68 (Fazha), lalu #69 |
| 30 Nov 2026 | Tema layar masuk Laravel dan Keycloak diseragamkan; form Keycloak berbahasa Indonesia | PR #70, #71, `P15-Login-Theme.md` |
| 30 Nov 2026 | Staging dinyalakan ulang dengan tema baru | PR #72, `P15-Staging-Restart.md` |
| 1 Des 2026 | Mesin menyala ulang; staging dibangun lagi dan diuji ulang | `P15-Staging-Restart.md` bagian 5 |
| 1 Des 2026 | Suite naik dari 76 menjadi 80 tes (252 assertion) | `php artisan test` di `dev` |

## 5. Sisa pekerjaan, berurutan

| # | Pekerjaan | Pemilik | Ukuran |
|---|---|---|---|
| 1 | Konfirmasi tanggal dan peserta UAT | Hanan | butuh pihak luar |
| 2 | Jalankan UAT, isi SUS, tulis `P15-UAT-SUS.md` | Fharel | satu sesi, tiga peserta |
| 3 | Latihan pitch dan peer review sebelum Gate 3 | Hanan | dua kali latihan |

CR Kartu Kejutan tidak lagi masuk daftar ini. Keputusan melewatinya dicatat sebagai SK-030; akibatnya butir 4 Gate 2 tidak dapat ditutup dan itu ditulis apa adanya. Gate 2 dan Gate 3 tetap menunggu penilaian dosen.
