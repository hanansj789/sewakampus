**Status:** Ada. Paket UAT asinkron (tanpa tatap muka, tanpa rekaman), disusun 12 Desember 2026. Belum dijalankan.

# P15 — Paket UAT Asinkron

**Pemilik:** Fharel Sapvela Dwipa (Analyst/UI/UX). **Pelaksana lapangan:** Hanan.
**Dasar:** `07_Evidence/P15-UAT-Plan.md`, `P15-UAT-PELAKSANAAN.md`, SK-021.

## 1. Isi paket

| Berkas | Untuk |
|---|---|
| `Panduan-UAT-P1-Penyewa.docx` | P1, 6 tugas |
| `Panduan-UAT-P2-Pemilik.docx` | P2, 7 tugas |
| `Panduan-UAT-P3-Penyewa-Kedua.docx` | P3, 3 tugas |
| Form Google | Observasi tugas + SUS 10 pernyataan |

Form: `https://docs.google.com/forms/d/e/1FAIpQLSe6OW7vxnkse_gSdG5OEUYVTZAmCsuY2cWFK8ymwV7rCSVULg/viewform`

**Folder Google Drive (form + 3 panduan, satu tempat):**
`https://drive.google.com/drive/folders/13hedcjAFml28bpDyyu8WuFXXiZ0is7C2`

**Versi Google Docs (bagikan sesuai peran, bukan folder):**

| Peran | Tautan |
|---|---|
| P1 | `https://docs.google.com/document/d/1sb7QLjmUZNt1SH_EJWCjrMZN-KY-ab72UrsQHV5NdP4/edit` |
| P2 | `https://docs.google.com/document/d/1veEa7t7Dkl4uRt_IqrHXr-fdX47u067dW6LF6eeNJjE/edit` |
| P3 | `https://docs.google.com/document/d/1QOerUzyoR8EGstii4RKlMwdEknxCYkSr_4OHRuL6-zI/edit` |

Akses: siapa pun yang punya tautan dapat melihat. Teks pesan kirim ada di `PESAN-KIRIM.md`.

## 2. Tautan aplikasi

`https://standards-lists-gardens-simultaneously.trycloudflare.com`

Tautan ini **sementara**. Nama tunnel berubah setiap `cloudflared` dijalankan ulang. Kalau berubah, perbarui `.env`, redirect URI client, lalu kirim ulang tautan ke peserta. Jangan menyalin tautan ini ke dokumen panduan; panduan memakai kalimat "tautan dikirim panitia".

## 3. Akun

Username = NIM masing-masing peserta. Kata sandi **tidak ditulis di repo**; dikirim lewat DM dari `C:/Users/ASUS/tools/uat-accounts-5dec.txt`. Role seluruh akun: STUDENT.

## 4. Cara menjalankan

1. Kirim ke tiap peserta: panduan sesuai peran, tautan aplikasi, kata sandi (DM), dan tautan form.
2. Beri jendela waktu, misalnya 48 jam. Peserta mengerjakan sendiri.
3. Minta peserta mengisi form setelah selesai atau setelah berhenti karena macet.
4. Setelah jendela tutup: verifikasi tugas dari database (booking, status history, handover, rating), lalu hitung SUS dari jawaban form.
5. Tulis `07_Evidence/P15-UAT-SUS.md` hanya dari data nyata. Perbarui Gate 3 butir 2 dan matriks P15-02.

## 5. Batas yang harus ditulis di laporan

- Ini UAT **unmoderated** dan **asinkron**; tidak ada fasilitator yang mengamati langsung.
- Keberhasilan tugas sebagian **self-report**; verifikasi memakai data aplikasi dan jawaban form, bukan rekaman layar.
- Tidak ada rekaman layar, sehingga ekspresi kebingungan tidak terekam. Kutipan diambil dari kolom teks form.
- Jangan menyebut sesi ini setara UAT tatap muka. Sebut apa adanya.
