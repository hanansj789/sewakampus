**Status:** Ada. Ringkasan tindak lanjut temuan UAT/Gate 3, disusun 24 Desember 2026. Bukan penilaian dosen dan tidak mengisi status gate.

# P16 — Tindak Lanjut Temuan UAT dan Gate 3

Dokumen ini merangkum tindak lanjut temuan UAT P15 yang tercatat di repo. Temuan berasal dari `07_Evidence/P15-UAT-SUS.md` §7 dan §10; daftar butir Gate 3 ada di `07_Evidence/P15-Gate-3.md`.

## 1. Temuan UAT dan status tindak lanjut

| # | Temuan P15 | Tindak lanjut yang tercatat | Bukti |
|---|---|---|---|
| 1 | Urutan serah terima dua pihak tidak dijelaskan | Panduan lima langkah serah terima ditambahkan; teks halaman disesuaikan | `P13-STATUS.md` pembaruan 14 Des 2026; screenshot `07_Evidence/screenshots/ui-astryx-2026-12-14/` |
| 2 | Alasan penolakan tidak tampil di daftar pengajuan penyewa | Alasan penolakan ditampilkan pada tampilan pengajuan | `P13-STATUS.md` pembaruan 14 Des 2026 |
| 3 | Total harga mencampur sewa dan deposit tanpa rincian | Rincian sewa, deposit, dan total dipisah | `P13-STATUS.md` pembaruan 14 Des 2026 |
| 4 | Sel kalender tidak bisa diklik; tanggal harus diketik manual | Kalender dibuat dapat diklik untuk memilih rentang | `P13-STATUS.md` pembaruan 14 Des 2026 |
| 5 | Format tanggal `mm/dd/yyyy` | Pencatatan tindak lanjut ada di `P15-UAT-SUS.md` §10; tidak ada bukti terpisah bahwa format tanggal sudah diubah | `P15-UAT-SUS.md` §10 |

Perbaikan UI tambahan yang tercatat pada pembaruan 14 Des 2026: token UI Astryx, `aria-current`, skip link, gambar tidak menyebabkan scroll horizontal, pencarian katalog lintas halaman di server, dan tes naik menjadi 85 lulus (270 assertion) pada pemeriksaan 14 Des 2026 (`P13-STATUS.md`). Angka tes tersebut adalah catatan historis, bukan hasil menjalankan ulang hari ini.

## 2. Yang belum tertutup

- **Peer review Gate 3:** lembar `07_Evidence/P15-Peer-Review-Template.md` belum pernah diisi; kelompok penilai, tanggal, dan masukan tertulis belum diketahui. Tidak diisi agar tidak mengarang data.
- **Latihan pitch 7 menit:** belum ada catatan durasi latihan bertimer di repo; naskah presentasi tersedia di `09_Pitch/Naskah-Presentasi-Mahesa-P16-SewaKampus.pdf`.
- **Temuan UAT nomor 2 dan 4:** dicatat dikerjakan pada pembaruan 14 Des 2026; bukti screenshot Astryx tersedia di folder screenshot. Bila dosen meminta bukti sebelum/sesudah khusus, gunakan folder tersebut.
- **Umpan balik Demo Day P16:** tiga umpan balik panel dicatat di `README.md` dan laporan akhir sebagai backlog pasca-P16: fitur rekap admin, peningkatan UI/UX + landing page, serta menu Manajemen berisi grafik peminjaman bulanan. Ketiganya belum dikerjakan.

## 3. Batas klaim

Dokumen ini tidak menyatakan Gate 3 atau P16 lulus. Yang dapat dibuka adalah artefak dan catatan perbaikan yang tercantum di atas; penilaian tetap kewenangan dosen.
