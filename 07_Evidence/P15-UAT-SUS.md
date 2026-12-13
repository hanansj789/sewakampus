**Status:** Ada. Laporan UAT dan SUS, 13 Desember 2026. Data nyata dari Form dan database; belum dinilai dosen.

# P15 — Laporan UAT dan Skor SUS

**Pemilik:** Fharel Sapvela Dwipa (Analyst/UI/UX). **Pencatat:** Hanan Rizqullah.
**Metode:** UAT asinkron tanpa tatap muka dan tanpa rekaman layar. Peserta mengerjakan sendiri, lalu mengisi form.
**Waktu pengisian:** Minggu, 13 Desember 2026, 19.53–19.54 WIB.

## 1. Ringkasan

| Hal | Hasil |
|---|---|
| Peserta | 3 (P1, P2, P3), mahasiswa di luar tim |
| Respons valid | 3 (R5, R6, R7) |
| Respons tidak dipakai | 4 (R1–R4), digantikan respons final |
| Skor SUS rata-rata | **75,83** (P1 72,5; P2 65; P3 90) |
| Temuan utama | Urutan serah terima dua pihak tidak jelas; alasan penolakan tidak tampil; rincian harga dan deposit tercampur; kalender tidak bisa diklik |

Tidak ada peserta yang menyebut kegagalan teknis (error server, unggah foto gagal, atau logout paksa).

## 2. Metode dan batas

- UAT **unmoderated**: tidak ada fasilitator yang mengamati langsung.
- **Tanpa rekaman layar.** Bukti tugas = jawaban form + data aplikasi (booking, riwayat status, handover, rating).
- Keberhasilan tugas bersifat **self-report**; beberapa penandaan tidak konsisten dengan data aplikasi (lihat §6).
- Jumlah peserta kecil (3), jadi skor SUS bukan generalisasi.

## 3. Peserta

| Kode | Peran | Akun | Tugas yang diberikan |
|---|---|---|---|
| P1 | Penyewa | NIM, role STUDENT | U1, U4, U5, U7, U9, U11 |
| P2 | Pemilik | NIM, role STUDENT | U2, U3, U6, U7, U8, U9, U10 |
| P3 | Penyewa kedua | NIM, role STUDENT | U1, U4, U11B |

Nama dan NIM tidak ditulis di laporan ini. Kredensial ada di luar repo.

## 4. Hasil tugas (self-report)

| Tugas | P1 | P2 | P3 |
|---|---|---|---|
| U1 Masuk ke katalog | Berhasil | Berhasil | Berhasil |
| U2 Buat listing + foto | — | Berhasil | — |
| U3 Jeda lalu aktifkan | — | Berhasil | — |
| U4 Cari barang + tanggal | Berhasil | — | Berhasil |
| U5 Ajukan sewa | Berhasil | — | — |
| U6 Setujui satu, tolak satu | — | Berhasil | — |
| U7 Catat serah terima | Tidak berlaku | Berhasil | — |
| U8 Konfirmasi serah terima | Berhasil | Tidak berlaku | — |
| U9 Catat/konfirmasi pengembalian | Berhasil | Berhasil dengan bantuan | — |
| U10 Selesaikan transaksi | Tidak berlaku | Berhasil | — |
| U11A Beri rating | Berhasil | — | — |
| U11B Lihat rating | Berhasil | — | Berhasil |

Catatan: P1 menandai U7 dan U10 "tidak berlaku", P2 menandai U8 "tidak berlaku". Data aplikasi menunjukkan pencatatan dan konfirmasi tetap terjadi (lihat §6), jadi penandaan ini kemungkinan salah paham label, bukan kegagalan.

## 5. Waktu

| Peserta | Perkiraan waktu total |
|---|---|
| P1 | 25 menit |
| P2 | 22 menit |
| P3 | 7 menit |

P3 jauh lebih cepat karena hanya membuka katalog, kalender, dan rating.

## 6. Verifikasi dari database

| Bukti | Isi |
|---|---|
| Listing P2 | 2 barang: satu `PAUSED`, satu `ACTIVE`; harga Rp90.000/hari, deposit Rp45.000 |
| Booking P1 | 5 pengajuan: 1 `PENDING` (barang lain), 2 pada barang pertama (1 `HANDED_OVER`, 1 `REJECTED`), 2 pada barang kedua (1 `COMPLETED`, 1 `REJECTED`) |
| Handover transaksi selesai | OUT dan RETURN tercatat, dikonfirmasi kedua pihak |
| Handover transaksi pertama | OUT dikonfirmasi kedua pihak; RETURN hanya dikonfirmasi pemilik, transaksi berhenti di `HANDED_OVER` |
| Rating | P1 memberi rating 5 dengan komentar pada transaksi yang selesai |

Artinya alur end-to-end terbukti pada satu transaksi. Transaksi pertama berhenti karena penyewa tidak mengonfirmasi pengembalian — ini juga sinyal bahwa tombol/urutan konfirmasi membingungkan.

## 7. Temuan prioritas

| # | Temuan | Bukti | Dampak | Usaha |
|---|---|---|---|---|
| 1 | Urutan dua pihak tidak dijelaskan: siapa mencatat dulu, siapa mengonfirmasi | P1 dan P2 menyebut hal yang sama; satu transaksi berhenti di `HANDED_OVER` | Tinggi | Rendah (teks/petunjuk) |
| 2 | Alasan penolakan tidak tampil di daftar pengajuan penyewa | P1 dan P2 | Sedang | Sedang (tampilkan data yang sudah ada) |
| 3 | Total harga mencampur sewa dan deposit tanpa rincian | P1 | Sedang | Rendah (rincian tampilan) |
| 4 | Sel kalender tidak bisa diklik; tanggal harus diketik manual | P3 | Sedang | Sedang (perubahan UI) |
| 5 | Format tanggal `mm/dd/yyyy`, bukan `dd/mm/yyyy` | P1 | Rendah | Rendah |

Kutipan:

> "Urutan serah terima tidak dijelaskan di aplikasi: penyewa harus menunggu pemilik mencatat serah terima, lalu penyewa baru bisa mengonfirmasi. Alasan penolakan tidak ditampilkan di daftar pengajuan penyewa, dan total harga langsung mencampur biaya sewa dengan deposit tanpa rincian." — P1

> "Alur serah terima dan pengembalian melibatkan dua pihak, tetapi aplikasi tidak menjelaskan siapa yang harus mencatat lebih dulu. Setelah satu pihak menyimpan, pihak lain baru melihat tombol Konfirmasi. Alasan penolakan juga tidak tampil di daftar pengajuan penyewa." — P2

> "Kalender ketersediaan sudah cukup jelas membedakan tanggal tersedia dan terisi, tetapi sel tanggal hanya bisa dilihat dan tidak bisa diklik untuk langsung mengisi form pengajuan. Penyewa harus mengetik tanggal secara manual di kolom terpisah." — P3

## 8. Skor SUS

Pernyataan 1–10, skala 1–5. Butir ganjil = skor − 1; butir genap = 5 − skor; jumlah × 2,5.

| Peserta | Jawaban (1–10) | Ganjil | Genap | Total | Skor |
|---|---|---|---|---|---|
| P1 | 4,2,4,2,4,2,4,3,4,2 | 15 | 14 | 29 | **72,5** |
| P2 | 4,2,3,2,4,3,3,2,4,3 | 13 | 13 | 26 | **65** |
| P3 | 5,1,5,2,5,2,4,1,5,2 | 19 | 17 | 36 | **90** |

Rata-rata: (72,5 + 65 + 90) ÷ 3 = **75,83**.

Pembanding literatur 68: P1 dan P3 di atas, P2 di bawah. Dengan tiga peserta, ini indikasi, bukan kesimpulan.

## 9. Keterbatasan

- Unmoderated dan asinkron; fasilitator tidak melihat langsung letak kebingungan.
- Tanpa rekaman layar; kutipan berasal dari kolom teks form.
- Tiga respons final masuk dalam 90 detik (19.53.17, 19.54.03, 19.54.48), jadi kemungkinan diisi berdekatan. Pola SUS berbeda, tetapi konteks pengisian tidak diawasi.
- Satu respons awal (R1) salah/terhenti dan digantikan; empat respons lama tetap disimpan di spreadsheet dengan status "digantikan".
- Penandaan tugas oleh peserta tidak selalu cocok dengan data aplikasi; laporan memakai keduanya secara terpisah.

## 10. Tindak lanjut

| # | Tindakan | Pemilik | Waktu |
|---|---|---|---|
| 1 | Tambah petunjuk urutan dua pihak di halaman serah terima (teks) | Fharel | Sebelum P16 |
| 2 | Tampilkan alasan penolakan ke penyewa | Fazha | Catat untuk P16; di luar perbaikan copy |
| 3 | Pisahkan rincian sewa dan deposit di tampilan harga | Fharel | Sebelum P16 (copy) |
| 4 | Kalender bisa diklik untuk mengisi tanggal | Fazha | P16; perubahan UI |
| 5 | Format tanggal `dd/mm/yyyy` | Fharel | Sebelum P16 (copy) |

Sesuai feature freeze, hanya butir 1, 3, dan 5 yang bisa dikerjakan sekarang sebagai perbaikan copy/tampilan. Butir 2 dan 4 dicatat sebagai usulan P16, bukan dikerjakan diam-diam.

## 11. Bukti

- Form: `https://docs.google.com/forms/d/e/1FAIpQLSe6OW7vxnkse_gSdG5OEUYVTZAmCsuY2cWFK8ymwV7rCSVULg/viewform`
- Spreadsheet respons (7 baris, kolom Status dan SUS): `https://docs.google.com/spreadsheets/d/1BK3uzUD_kKbl1Tjs_Vqjtp27XtEZ3g2igzQizRdztwY/edit`
- Panduan: `07_Evidence/P15-UAT-Kit/Panduan-UAT-P1-Penyewa.docx`, `Panduan-UAT-P2-Pemilik.docx`, `Panduan-UAT-P3-Penyewa-Kedua.docx`
- Data aplikasi: tabel `items`, `bookings`, `handovers`, `reviews` di MySQL `sewakampus`, diperiksa 13 Desember 2026.
