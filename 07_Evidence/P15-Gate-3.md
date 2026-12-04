**Status:** Ada. Checklist Gate 3, disusun 27 November 2026, diperbarui 4 Desember 2026. Belum dinilai dosen. Tidak ada butir yang dinyatakan lulus.

# P15 — Paket Gate 3 Dry-run Pitch

**Pemilik:** Hanan Rizqullah (CEO/PO)
**Dasar:** TXT hlm. 34.

## 1. Lima butir resmi

| # | Butir | Status | Bukti | Yang kurang |
|---|---|---|---|---|
| 1 | MVP feature-complete, ter-deploy, bisa diakses dosen | **Siap, perlu dinyalakan ulang** | Staging tunnel (bukti 1 Des 2026), lima Must, 80 tes / 252 assertion | Staging mati sejak 3 Des; hidupkan dan periksa ulang |
| 2 | Laporan UAT dengan bukti dan skor SUS | **Belum, dijadwalkan** | `07_Evidence/P15-UAT-Plan.md`, `P15-SUS-Template.xlsx`, `P15-UAT-PELAKSANAAN.md` | Sesi 6 Des 2026 dan skor nyata |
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

## 3. Yang menahan Gate 3

Hanya dua: **UAT** dan **latihan pitch**. Keduanya butuh orang, bukan dokumen.

Rencana dan jadwal siap: Minggu, 6 Desember 2026, 19.00–20.30 WIB lewat Discord, tiga mahasiswa di luar tim. Per 4 Desember 2026 belum ada konfirmasi tertulis atau izin rekaman; batas konfirmasi Sabtu, 5 Desember 2026, pukul 18.00. Yang dibutuhkan: konfirmasi tertulis, izin rekaman, staging hidup, dan satu pencatat.

Catatan cakupan: TXT halaman 34 menutup lima butir DoD dengan "dry-run pitch 7 menit di depan kelas", lalu menaruh peer review berantai sebagai blok proses terpisah. Butir 5 di tabel ini menggabungkan keduanya agar jumlah butir tetap lima; peer review tetap wajib dan masukan Gate 3 wajib ditindaklanjuti sebelum P16.

## 4. Setelah UAT

1. Isi `P15-SUS-Template.xlsx`, lalu tulis `07_Evidence/P15-UAT-SUS.md` dengan hasil nyata.
2. Perbaiki temuan prioritas; catat yang tidak sempat diperbaiki.
3. Perbarui slide 8 pada naskah pitch.
4. Latih pitch dua kali dengan pengatur waktu.
5. Jalankan dry-run dan kumpulkan peer review.

## 5. Aturan

- Jangan mengisi skor SUS sebelum sesi.
- Jangan menyebut peserta sebagai mitra bila mereka proksi.
- Jangan mengklaim Gate 3 hijau; status warna milik dosen.
- Jangan menambah fitur setelah Gate 3; hanya bug dan perbaikan copy.

## 6. Keadaan per 4 Desember 2026

Diperiksa ulang pada 4 Desember 2026, 19.37 WIB:

- Aplikasi, MySQL, Keycloak, dan kedua tunnel **mati** setelah mesin menyala ulang 3 Desember 2026. URL 2 Desember tidak berlaku.
- `php artisan test` **tidak dijalankan ulang** karena database mati; angka 80 tes / 252 assertion tetap yang terakhir tercatat 1 Desember 2026.
- Jumlah method tes di `08_Source/tests/Feature` dihitung ulang: 80. Assertion belum diverifikasi ulang.
- UAT belum terjadi. Tidak ada skor, kutipan, atau temuan yang diisi di dokumen mana pun.
