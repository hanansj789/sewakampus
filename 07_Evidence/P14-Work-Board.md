**Status:** Ada. Papan kerja P14 dan PR sebelum P15. Semua kartu belum selesai.

# Papan Kerja P14 dan PR sebelum P15

**Diperbarui:** 27 November 2026
**Dasar:** `P14-PLAN.md`, `P14-WORKFLOW.md`, `Skenario_Project ASP R001.txt` hlm. 24 dan 28.
**Aturan:** satu kartu satu pemilik. Kartu pindah status hanya setelah bukti path ada.

## Ringkasan

| Kartu | Isi | Pemilik | Status |
|---|---|---|---|
| K-M1 | Listing end-to-end | Fazha | Menunggu review |
| K-M2 | Kalender ketersediaan | Fazha | Menunggu review |
| K-TEST | Jalankan 15 test case dan cek UI | Fharel | Menunggu review |
| K-STG | IP plan, deployment, staging | Mahesa | Menunggu review |
| K-GATE2 | Paket Gate 2 | Hanan | Bersyarat — 4 dari 5 butir siap; CR Kartu Kejutan dilewati (SK-030) |
| K-M3 | Persetujuan sewa | Fazha | Menunggu review |
| K-M4 | Foto kondisi serah terima | Fazha | Menunggu review |
| K-M5 | Rating dan ulasan | Fazha | Menunggu review |
| K-DB | Prosedur transaksi dan backup | Fazha | Menunggu review |
| K-TCO | Biaya infrastruktur 12 bulan | Mahesa | Menunggu review |
| K-GAP | Gap analysis per domain | Hanan | Menunggu review |
| K-RM | Roadmap dan migration plan per gate | Hanan | Menunggu review |
| K-PITCH | Naskah pitch 7 menit dan peer review | Hanan | Siap dilatih |
| K-GUIDE | Panduan pengguna singkat | Fharel | Menunggu review |
| K-UAT | Finalisasi skenario UAT dan SUS | Fharel | Siap dijalankan |

## K-M1 — Listing end-to-end

**Pemilik:** Fazha. **Branch:** `feature/programmer-m1-listing`. **Reviewer:** Fharel.

- [x] Model dan relasi `Item`, `ItemCategory`, `ItemPhoto`.
- [x] Rute katalog, form buat, simpan, ubah, jeda.
- [x] Validasi server: judul ≤120, harga ≥0, kondisi salah satu dari tiga nilai, kategori wajib ada.
- [x] Otorisasi: hanya pemilik yang bisa mengubah atau menjeda.
- [x] Unggah foto ke disk privat, satu foto utama, path tersimpan di `item_photos`.
- [x] Listing tampil di katalog dan tetap ada setelah aplikasi dinyalakan ulang.
- [x] Test: buat valid, tolak tidak valid, tolak pengguna lain, tolak berkas bukan gambar.

**Status:** Menunggu review. Bukti: `07_Evidence/P14-M1-Run.md`, 11 tes lulus (37 assertion), total suite 27 lulus (107 assertion).

## K-M2 — Kalender ketersediaan

**Pemilik:** Fazha, pair Mahesa. **Branch:** `feature/programmer-m2-calendar`. **Reviewer:** Mahesa.

- [x] Tanggal terisi dari booking aktif dan blokir pemilik.
- [x] Tanggal kosong ditampilkan sebagai tersedia.
- [x] Rentang bentrok ditolak di server lewat endpoint ketersediaan.
- [ ] Indeks `(item_id, start_date, end_date)` diperiksa dengan EXPLAIN.
- [ ] Dua permintaan bersamaan tidak menghasilkan double booking. **Dipindah ke K-M3**, karena hanya bisa diuji setelah pembuatan booking ada.

**Status:** Menunggu review. Bukti: `07_Evidence/P14-M2-Run.md`, 10 tes lulus (20 assertion), total suite 37 lulus (127 assertion).

## K-TEST — Jalankan 15 test case dan cek UI

**Pemilik:** Fharel. **Branch:** `docs/analyst-test-run`. **Reviewer:** Hanan.

- [x] 15 kasus dijalankan dan dicatat dalam format template Test Case Design.
- [x] Hasil: 12 Pass, 0 Fail, 3 Blocked (alur KTM dan sengketa belum dibangun).
- [x] Dua cacat ditemukan dan diperbaiki: pesan validasi bahasa Inggris, foto seed hilang.
- [x] Setiap kasus menautkan bukti tes otomatis atau tangkapan layar.
- [x] Cek UI membandingkan layar nyata dengan prototipe S-01 sampai S-05 (`07_Evidence/P14-UI-Comparison.md`).

**Status:** Menunggu review. Bukti: `07_Evidence/P14-Test-Run.xlsx`, `07_Evidence/P14-Test-Run.md`, 76 tes otomatis lulus.

## K-STG — IP plan, deployment, staging

**Pemilik:** Mahesa. **Branch:** `feature/network-staging`. **Reviewer:** Fazha.

- [x] IP plan: segmen, port yang dibuka, alasan tiap port.
- [x] Deployment diagram final: node, artefak, protokol, port.
- [x] Checklist keamanan dijalankan pada aplikasi hidup (9 lulus, 5 belum).
- [x] Staging diakses lewat tunnel dari laptop (keputusan SK-026), bukan VPS.
- [x] Catat batas staging: single node, bukan produksi, mati bila laptop mati.

**Status:** Menunggu review. Bukti: `07_Evidence/P14-Staging-Deploy.md`, `04_Technology/P14-IP-Plan.md`, `04_Technology/P14-Deployment-Final.md`, `04_Technology/P14-Security-Checklist.md`.

## K-QA — Uji dua fitur pertama

**Pemilik:** Hanan (QA P14). **Branch:** `docs/ceo-qa-first-features`. **Reviewer:** Mahesa.

- [x] M1 listing diuji di staging: buat, tampil, jeda, hilang dari katalog.
- [x] M2 kalender diuji: tanggal terpakai dan kosong.
- [x] Delapan kasus QA, semua lulus.
- [x] Bukti tangkapan layar kalender.

**Status:** Menunggu review. Bukti: `07_Evidence/P14-QA-First-Features.md`.

## K-GATE2 — Paket Gate 2

**Pemilik:** Hanan. **Branch:** `docs/ceo-gate2`. **Reviewer:** Mahesa.

- [x] ADR-001 diberi baris persetujuan CEO bertanggal.
- [ ] CR Kartu Kejutan diisi lengkap: permintaan, dampak, keputusan, komunikasi. **Menunggu kartu di kelas.**
- [x] Bukti demo dua fitur dari database nyata.
- [x] Ringkasan Gate 2: apa yang bisa dan belum bisa didemokan.
- [x] Naskah demo lima menit dan rencana cadangan.
- [x] Fharel menambah kontribusi (PR uji 15 kasus) sebelum gate — PR #36, #51, #67, #70, #72 merged.

**Status:** Bersyarat. Bukti: `07_Evidence/P14-Gate-2.md`, `06_Governance/P14-Demo-Script.md`, `06_Governance/P14-Kartu-Kejutan-Worksheet.md`. Butir 4 (CR Kartu Kejutan) dilewati atas keputusan pemilik, dicatat sebagai SK-030; butir itu tidak diklaim selesai. Staging diperiksa ulang 1 Desember 2026 (`07_Evidence/P15-Staging-Restart.md`).

## K-M3 — Persetujuan sewa

**Pemilik:** Fazha. **Branch:** `feature/programmer-m3-booking`. **Reviewer:** Fharel.

- [x] Pengajuan sewa tersimpan dengan snapshot harga.
- [x] Setujui dan tolak mengubah status berurutan, tercatat di `booking_status_histories`.
- [x] Tolak mewajibkan alasan.
- [x] Notifikasi minimal tercatat di tabel.
- [x] Test transisi status: tidak boleh melompat.
- [x] Kunci baris item saat booking dibuat (dipindah dari K-M2).

**Status:** Menunggu review. Bukti: `07_Evidence/P14-M3-Run.md`, 12 tes lulus (40 assertion), total suite 51 lulus (172 assertion), plus uji peramban dua akun.

## K-M4 — Foto kondisi serah terima

**Pemilik:** Fazha. **Branch:** `feature/programmer-m4-handover`. **Reviewer:** Mahesa.

- [x] Handover OUT dan RETURN, foto wajib (kontrak sudah multipart).
- [x] Konfirmasi dua pihak.
- [x] Status booking berubah sesuai aturan, termasuk catatan keterlambatan.
- [x] Test: permintaan tanpa foto ditolak 422.
- [x] Tombol selesaikan transaksi setelah RETURNED, deposit simulasi dikembalikan.

**Status:** Menunggu review. Bukti: `07_Evidence/P14-M4-Run.md`, 15 tes lulus, total suite 66 lulus (207 assertion).

## K-M5 — Rating dan ulasan

**Pemilik:** Fazha. **Branch:** `feature/programmer-m5-rating`. **Reviewer:** Fharel.

- [x] Rating hanya setelah transaksi `COMPLETED`.
- [x] Satu rating per peran per booking.
- [x] Rata-rata barang dihitung ulang dari review `PUBLISHED`.
- [x] Ulasan tampil di halaman barang.
- [x] Halaman rating dan tautan "Beri rating".

**Status:** Menunggu review. Bukti: `07_Evidence/P15-M5-Run.md`, 10 tes lulus, total suite 76 lulus (235 assertion).

## K-DB — Prosedur transaksi dan backup

**Pemilik:** Fazha. **Branch:** `feature/database-transactions`. **Reviewer:** Mahesa.

- [x] Prosedur perubahan status booking (`sp_transition_booking`) dengan validasi transisi dan riwayat.
- [x] View laporan `v_booking_status_summary`.
- [x] Skrip backup dan perintah restore.
- [x] Uji restore ke database baru: 2 detik, 14 tabel, jumlah baris identik.
- [x] Hasil ditulis apa adanya, termasuk batas (belum offsite, belum terjadwal, Keycloak tidak termasuk).

**Status:** Menunggu review. Bukti: `07_Evidence/P15-DB-Procedures.md`, `07_Evidence/P15-Restore-Test.md`.

## K-TCO — Biaya infrastruktur 12 bulan

**Pemilik:** Mahesa. **Branch:** `docs/network-tco`. **Reviewer:** Hanan.

- [x] Komponen biaya: VPS, domain, Cloudflare, monitoring, penyimpanan.
- [x] Setiap angka punya sumber dan tanggal; asumsi ditandai terpisah.
- [x] Komponen belum pasti ditandai belum diverifikasi (enam butir).
- [x] Tiga skenario 12 bulan: Biznet Gio Rp5,81 juta, Hetzner Rp7,91 juta, Oracle Rp0,94 juta.
- [x] Rekomendasi dan sensitivitas (promo berakhir, Cloudflare Pro).

**Status:** Menunggu review. Bukti: `04_Technology/P15-TCO.md`.

## K-GAP — Gap analysis per domain

**Pemilik:** Hanan. **Branch:** `docs/ceo-gap-analysis`. **Reviewer:** Fazha.

- [x] Gap bisnis, data, aplikasi, teknologi (20 butir).
- [x] Setiap gap punya dampak, tindakan, pemilik, dan target gate.
- [x] Prioritas dibagi tinggi/sedang/rendah dengan alasan.
- [x] Daftar "bukan gap" ditulis agar tidak ada klaim berlebih.

**Status:** Menunggu review. Bukti: `05_Opportunities/P15-Gap-Analysis.md`.

## K-RM — Roadmap dan migration plan

**Pemilik:** Hanan. **Branch:** `docs/ceo-roadmap`. **Reviewer:** Mahesa.

- [x] Plateau baseline, transisi 1, transisi 2, dan fase 2.
- [x] Tujuh work package dengan pemilik, prasyarat, dan estimasi.
- [x] Migration plan untuk data mitra, aplikasi ke VPS, dan identitas.
- [x] Milestone per gate dan risiko.
- [x] Roadmap lama M1–M6 dinyatakan historis.

**Status:** Menunggu review. Bukti: `05_Opportunities/P15-Roadmap-Migration.md`.

## K-GUIDE — Panduan pengguna

**Pemilik:** Fharel. **Branch:** `docs/analyst-user-guide`. **Reviewer:** Hanan.

- [x] Alur penyewa, pemilik, serah terima, dan rating.
- [x] Arti status dan penanganan masalah umum.
- [x] Daftar fitur yang belum tersedia agar tidak menyesatkan.
- [x] Bahasa Indonesia, tanpa istilah teknis yang tidak perlu.

**Status:** Menunggu review. Bukti: `08_Source/docs/panduan-pengguna.md`.

## K-PITCH — Naskah pitch dan peer review

**Pemilik:** Hanan. **Branch:** `docs/ceo-pitch`. **Reviewer:** Mahesa.

- [x] Struktur 10 slide dengan pembawa dan durasi.
- [x] Naskah per slide dan alur demo.
- [x] Bank pertanyaan dan rencana cadangan.
- [x] Lembar peer review sesuai format kelas.
- [ ] Latihan dua kali dengan pengatur waktu.
- [ ] Slide UAT diisi setelah sesi nyata.

**Status:** Siap dilatih. Bukti: `09_Pitch/P15-Dry-Run-Pitch.md`, `07_Evidence/P15-Peer-Review-Template.md`.

## K-UAT — Finalisasi skenario UAT dan SUS

**Pemilik:** Fharel. **Branch:** `docs/analyst-uat`. **Reviewer:** Hanan.

- [x] Skenario tugas disesuaikan dengan fitur yang benar-benar ada (U1–U11).
- [x] Kuesioner SUS 10 butir final dengan lembar hitung otomatis.
- [x] Rencana peserta: tiga pengguna proksi dengan profil jelas.
- [x] Cara mencatat bukti: waktu, kesalahan, kutipan, izin rekaman.
- [x] Lembar observasi dan ringkasan hasil tersedia.
- [ ] Jalankan sesi UAT dan isi hasil (belum terjadi).

**Status:** Siap dijalankan, hasil belum ada. Bukti: `07_Evidence/P15-UAT-Plan.md`, `07_Evidence/P15-SUS-Template.xlsx`.

## Catatan

- P14 dianggap siap Gate 2 hanya bila K-M1, K-M2, K-TEST, K-STG, dan K-GATE2 selesai.
- PR sebelum P15 mencakup K-M3, K-M4, K-DB, K-TCO, K-GAP, dan K-UAT.
- Status gate tetap milik dosen. Papan ini hanya mencatat pekerjaan.
