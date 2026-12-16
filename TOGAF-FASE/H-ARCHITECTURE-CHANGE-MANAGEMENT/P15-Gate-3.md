**Status:** Ada. Checklist Gate 3, disusun 27 November 2026, diperbarui 13 Desember 2026. Belum dinilai dosen. Tidak ada butir yang dinyatakan lulus.

# P15 — Paket Gate 3 Dry-run Pitch

**Pemilik:** Hanan Rizqullah (CEO/PO)
**Dasar:** TXT hlm. 34.

## 1. Lima butir resmi

| # | Butir | Status | Bukti | Yang kurang |
|---|---|---|---|---|
| 1 | MVP feature-complete, ter-deploy, bisa diakses dosen | **Siap; staging hidup 13 Des 2026** | Staging tunnel 13 Des, lima Must, 80 tes / 252 assertion (1 Des) | Uji ulang H-1; URL berubah bila tunnel di-restart |
| 2 | Laporan UAT dengan bukti dan skor SUS | **Ada; laporan + skor tersedia, belum dinilai dosen** | `07_Evidence/P15-UAT-SUS.md`, spreadsheet respons, 3 panduan | Konfirmasi keaslian pengisian oleh dosen; belum ada penilaian |
| 3 | Architecture Roadmap dan rencana migrasi | **Selesai** | `05_Opportunities/P15-Roadmap-Migration.md` | — |
| 4 | Restore backup terbukti | **Selesai** | `07_Evidence/P15-Restore-Test.md` | — |
| 5 | Dry-run pitch 7 menit dan peer review | **Bersyarat** | `09_Pitch/P15-Dry-Run-Pitch.md`, `07_Evidence/P15-Peer-Review-Template.md` | Belum dilatih dengan pengatur waktu; peer review belum terjadi |

## 2. Yang sudah lengkap

- Lima Must berjalan dan diuji: 80 tes, 252 assertion per 1 Desember 2026.
- Staging dapat dibuka lewat HTTPS; alamat dan hasil pemeriksaan terakhir ada di `07_Evidence/P15-Staging-Restart.md`.
- Tema layar masuk Laravel dan Keycloak seragam, form Keycloak berbahasa Indonesia (PR #70).
- Roadmap, work package, dan migration plan tersedia.
- Backup dan restore terbukti dengan angka.
- TCO tiga skenario.
- Gap analysis 20 butir.
- UAT asinkron berjalan 13 Desember 2026: 3 peserta, laporan dan skor SUS 75,83 ada di `07_Evidence/P15-UAT-SUS.md`.
- Staging hidup lagi 13 Desember 2026 dengan tunnel baru; login P1, P2, P3 diuji.

## 3. Yang menahan Gate 3

Hanya satu: **latihan pitch 7 menit dan peer review di kelas**. UAT sudah berjalan, tetapi metodenya unmoderated dan asinkron tanpa rekaman; itu harus disebut apa adanya.

UAT: 3 peserta (P1, P2, P3), respons final 13 Desember 2026 pukul 19.53–19.54 WIB. Skor SUS 72,5 / 65 / 90, rata-rata **75,83**. Temuan utama: urutan serah terima dua pihak tidak dijelaskan, alasan penolakan tidak tampil, rincian sewa dan deposit tercampur, kalender tidak bisa diklik.

Catatan cakupan: TXT halaman 34 menutup lima butir DoD dengan "dry-run pitch 7 menit di depan kelas", lalu menaruh peer review berantai sebagai blok proses terpisah. Butir 5 di tabel ini menggabungkan keduanya agar jumlah butir tetap lima; peer review tetap wajib dan masukan Gate 3 wajib ditindaklanjuti sebelum P16.

## 4. Tindak lanjut

1. ~~Isi SUS dan tulis `07_Evidence/P15-UAT-SUS.md`~~ — selesai 13 Desember 2026.
2. Perbaiki temuan prioritas yang termasuk perbaikan copy: petunjuk urutan serah terima, rincian sewa/deposit, format tanggal.
3. ~~Perbarui slide 8~~ — selesai 13 Desember 2026 dengan hasil nyata.
4. Latih pitch dua kali dengan pengatur waktu; catat durasi nyata.
5. Jalankan dry-run di kelas dan kumpulkan peer review.

## 5. Aturan

- Skor SUS hanya ditulis dari sesi yang benar-benar terjadi.
- Jangan menyebut peserta sebagai mitra bila mereka proksi.
- Jangan mengklaim Gate 3 hijau; status warna milik dosen.
- Jangan menambah fitur setelah Gate 3; hanya bug dan perbaikan copy.

## 6. Keadaan per 13 Desember 2026

Diperiksa 13 Desember 2026:

- Stack dinyalakan ulang setelah laptop restart; aplikasi `https://markets-gently-license-institutional.trycloudflare.com`, Keycloak `https://wal-grand-lesser-indie.trycloudflare.com`.
- Login P1, P2, P3 diuji dan berhasil.
- UAT asinkron selesai; 3 respons final, SUS rata-rata 75,83, laporan ada di `07_Evidence/P15-UAT-SUS.md`.
- `php artisan test` tidak dijalankan ulang; angka terakhir tetap 80 tes / 252 assertion per 1 Desember 2026.
- Pitch belum dilatih; peer review belum terjadi.

## 7. Keadaan per 4 Desember 2026

Diperiksa ulang pada 4 Desember 2026, 19.37 WIB:

- Aplikasi, MySQL, Keycloak, dan kedua tunnel **mati** setelah mesin menyala ulang 3 Desember 2026. URL 2 Desember tidak berlaku.
- `php artisan test` **tidak dijalankan ulang** karena database mati; angka 80 tes / 252 assertion tetap yang terakhir tercatat 1 Desember 2026.
- Jumlah method tes di `08_Source/tests/Feature` dihitung ulang: 80. Assertion belum diverifikasi ulang.
- Per 4 Desember 2026: UAT belum terjadi. Tidak ada skor, kutipan, atau temuan yang diisi di dokumen mana pun pada tanggal itu.
