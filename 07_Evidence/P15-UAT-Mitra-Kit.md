**Status:** Ada. Perangkat mitra UAT (opsi A), 1 Desember 2026. Belum ada mitra yang mengonfirmasi.

# P15 — Kit Mitra UAT (Opsi A: Tiga Mahasiswa)

**Pemilik:** Fharel Sapvela Dwipa (System Analyst & UI/UX)
**Dasar:** `07_Evidence/P15-UAT-Plan.md` bagian 2, SK-021 (mitra UAT adalah mahasiswa), opsi A pada percakapan 1 Desember 2026.

Dokumen ini berisi semua berkas yang dibutuhkan untuk mengikat tiga mahasiswa sebagai mitra UAT: pesan penawaran, surat konfirmasi, lembar persetujuan rekaman, daftar hadir, dan checklist hari-H. Bagian yang diberi kurung siku **wajib diisi pemilik** sebelum dikirim. Jangan mengarang nama, tanggal, atau tempat.

## 1. Kriteria calon mitra

| Kode | Profil | Peran di sesi |
|---|---|---|
| P1 | Mahasiswa yang pernah menyewa barang | Penyewa |
| P2 | Mahasiswa yang punya barang untuk disewakan | Pemilik |
| P3 | Mahasiswa non-teknis, belum pernah memakai aplikasi sewa | Penyewa kedua dan penilai |

Syarat yang tidak boleh dilanggar:

- Bukan anggota tim SewaKampus.
- Belum pernah memakai atau melihat aplikasi ini.
- Luang ±60 menit dan memakai perangkat sendiri.
- Bersedia dicatat dan direkam setelah menandatangani lembar persetujuan.

Mitra opsi A adalah **mitra perorangan**, bukan institusi. Di laporan UAT mereka disebut **proksi mahasiswa**, bukan "mitra kampus" atau "mitra usaha".

## 2. Pesan penawaran (WhatsApp atau surel)

> Selamat siang [Nama]. Saya Fharel, anggota kelompok SewaKampus untuk mata kuliah Arsitektur Sistem Perusahaan. Kami membuat aplikasi sewa barang antar mahasiswa: barang yang jarang dipakai bisa disewakan, penyewa bisa melihat kalender kosong dan mencatat kondisi barang dengan foto.
>
> Kami butuh tiga mahasiswa untuk mencoba aplikasi selama ±60 menit. Tujuannya bukan menilai Anda, tetapi mencari bagian yang membingungkan sebelum kami serahkan ke dosen. Tidak ada jawaban benar atau salah, dan kami tidak meminta uang.
>
> Kriteria peserta: pernah menyewa atau menyewakan barang, belum pernah memakai aplikasi ini, dan memakai perangkat sendiri. Rencananya [hari, tanggal] pukul [jam] di [tempat/link].
>
> Kalau bersedia, saya kirim surat konfirmasi singkat berisi lingkup yang diuji, tanggal, dan lembar izin rekaman. Terima kasih.

Catatan: kirim satu per satu, jangan daftar nama orang lain di pesan yang sama.

## 3. Surat konfirmasi mitra UAT

Disalin ke surel atau dokumen, ditandatangani kedua pihak, satu salinan untuk mitra.

> **KONFIRMASI KESEDIAAN MITRA UAT**
> **SewaKampus — Arsitektur Sistem Perusahaan**
>
> Yang bertanda tangan di bawah ini:
> Nama: [nama mitra]
> NIM/Jabatan: [NIM]
> Kontak: [nomor atau surel]
>
> menyatakan bahwa saya adalah pengguna sasaran SewaKampus karena [pernah menyewa barang / memiliki barang untuk disewakan / belum pernah memakai aplikasi sewa], dan **bukan anggota tim pembuat aplikasi**.
>
> Saya bersedia menjadi peserta UAT dengan rincian:
>
> | Hal | Isi |
> |---|---|
> | Lingkup yang diuji | Lima fitur Must: listing barang, kalender ketersediaan, pengajuan dan persetujuan sewa, foto kondisi serah terima dan pengembalian, rating |
> | Peran saya | [P1 penyewa / P2 pemilik / P3 penyewa kedua dan penilai] |
> | Tanggal dan jam | [hari, tanggal, jam] |
> | Tempat atau tautan | [lokasi atau tautan] |
> | Perkiraan durasi | 60 menit |
> | Yang saya berikan | Pendapat dan skor kuesioner; bukan uang, bukan data pribadi selain yang saya izinkan |
>
> Saya memahami bahwa hasil sesi dipakai untuk laporan akademik, dan identitas saya diganti kode (P1, P2, P3) di laporan.
>
> [Kota], [tanggal]
>
> Mitra, [tanda tangan dan nama]
> Perwakilan tim, [tanda tangan dan nama], CEO/PO SewaKampus

## 4. Lembar persetujuan rekaman

Satu lembar per peserta, ditandatangani sebelum sesi dimulai.

> **PERSETUJUAN REKAMAN SESI UAT**
>
> Saya, [nama], peserta dengan kode [P1/P2/P3], mengizinkan tim SewaKampus merekam sesi ini berupa:
>
> - [ ] rekaman layar perangkat saya
> - [ ] rekaman suara (komentar saya)
> - [ ] tangkapan layar pada momen tertentu
>
> Batasan yang saya tetapkan:
>
> - Rekaman hanya untuk penyusunan laporan akademik dan perbaikan aplikasi.
> - Di laporan, nama saya diganti kode peserta.
> - Rekaman tidak diunggah ke media sosial atau repo publik.
> - Saya boleh meminta rekaman dihapus setelah laporan dinilai, lewat kontak [kontak tim].
> - Saya boleh berhenti kapan saja tanpa harus menjelaskan alasan.
>
> [Kota], [tanggal]
>
> Peserta, [tanda tangan dan nama]
> Fasilitator, [tanda tangan dan nama]

## 5. Daftar hadir

Diisi fasilitator, disimpan sebagai bukti, tidak dipublikasikan.

| No | Kode | Nama lengkap | Peran | Hadir (ya/tidak) | Tanda tangan | Izin rekaman |
|---|---|---|---|---|---|---|
| 1 | P1 | | Penyewa | | | |
| 2 | P2 | | Pemilik | | | |
| 3 | P3 | | Penyewa kedua dan penilai | | | |
| 4 | — | [fasilitator] | Fharel | | | — |
| 5 | — | [pencatat] | Hanan | | | — |

## 6. Checklist hari-H

Diperiksa 30 menit sebelum sesi.

- [ ] Staging hidup; `/login` menjawab 200 dan form Keycloak tampil berbahasa Indonesia.
- [ ] `.env` dan redirect URI cocok dengan nama tunnel hari itu (lihat `07_Evidence/P15-Staging-Restart.md`).
- [ ] Tiga akun siap: `hanan` (penyewa), `mahesa` (pemilik), `admin` (pengelola).
- [ ] Data contoh ada: minimal satu barang dengan harga dan titik serah terima.
- [ ] `P15-SUS-Template.xlsx` terbuka di perangkat pencatat.
- [ ] Tiga lembar persetujuan rekaman tercetak atau siap tanda tangan digital.
- [ ] Pengatur waktu dan lembar observasi tugas (11 tugas).
- [ ] Cadangan bila internet mati: tangkapan layar alur dan server lokal.
- [ ] Kesepakatan peran: fasilitator membacakan tugas apa adanya, pencatat tidak membantu peserta.

## 7. Setelah sesi

1. Isi lembar observasi tugas dan kuesioner SUS di `P15-SUS-Template.xlsx`.
2. Hitung skor SUS per peserta dan rata-ratanya.
3. Tulis `07_Evidence/P15-UAT-SUS.md`: peserta (kode saja), hasil per tugas, tiga temuan prioritas, skor SUS.
4. Perbarui `07_Evidence/P15-Gate-3.md` butir 2 dan `P14-PR15-Conformance.md` butir 1.
5. Jangan mengisi skor sebelum sesi benar-benar terjadi.
