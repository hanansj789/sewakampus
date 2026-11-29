**Status:** Ada. Handoff untuk session polish UI/UX dan kode, 29 November 2026.

# Handoff — Polish UI/UX dan Kode (P14/PR15)

**Untuk:** session baru yang fokus merapikan tampilan dan kode.
**Bukan:** session fitur baru, bukan P16.

## 1. Posisi saat handoff

| Hal | Nilai |
|---|---|
| Branch | `dev` dan `main` sinkron |
| Commit terakhir | `b9d99f6` |
| Tes | 79 lulus, 245 assertion |
| Fitur | Lima Must berjalan |
| Gate 2 | Belum dinilai dosen; siap demo |
| P14/PR15 | Selesai internal, kecuali jadwal UAT dan CR Kartu Kejutan |

## 2. Batas scope

**Masuk:**

- Kerapian visual: jarak, ukuran huruf, warna, state kosong/memuat/galat, konsistensi tombol dan label.
- Aksesibilitas: kontras, fokus keyboard, ukuran target sentuh, teks alternatif.
- Responsif 390 px sampai 1440 px.
- Copy antarmuka: jelas, tenang, bahasa Indonesia.
- Kerapian kode: penamaan, duplikasi, kode mati, struktur controller, komentar yang tidak berguna.
- Tambah tes untuk perilaku yang berubah.

**Tidak masuk:**

- Fitur baru atau Must keenam.
- Hero, pencarian, dan filter katalog (ditunda di `P14-UI-Comparison.md`).
- Perubahan skema, ERD, atau kontrak API tanpa CR.
- Stack baru atau library baru tanpa ADR.
- Rate limit, HSTS, MFA (itu WP3 milik Network).
- Deck P16, pitch, atau dokumen UAT.

## 3. Aturan yang tidak boleh dilanggar

1. Lima alur Must tetap: listing, kalender, pengajuan/persetujuan, foto kondisi, rating.
2. Tes tidak boleh turun dari 79 lulus. Setiap perubahan perilaku butuh tes baru.
3. Jangan mengubah `07_Evidence/` yang sudah ada. Bukti baru ditulis sebagai file baru.
4. Jangan mengubah status booking, aturan bentrok, atau hak akses tanpa CR.
5. Commit atas nama orang yang mengerjakan; PR ke `dev`, reviewer orang lain.
6. Jangan push langsung ke `dev` atau `main`.
7. Jangan menyentuh `LAPORAN/`, `LAPORAN/VERSI/`, `ARSIP/`.

## 4. Peta file

| Kebutuhan | Lokasi |
|---|---|
| Layout dan navigasi | `08_Source/resources/views/layouts/app.blade.php` |
| Halaman | `resources/views/items/*`, `bookings/*`, `dashboard.blade.php` |
| Gaya | `public/css/auth.css`, `public/css/items.css` |
| Skrip kecil | `public/js/items.js` |
| Controller | `app/Http/Controllers/{Item,Booking,Handover,Review}Controller.php` |
| Layanan | `app/Services/ItemAvailabilityService.php` |
| Model | `app/Models/*` |
| Tes | `tests/Feature/*` |
| Kontrak API | `03_Application/openapi.yaml` |
| Perbandingan UI terakhir | `07_Evidence/P14-UI-Comparison.md` |
| Perbaikan UI terakhir | `07_Evidence/P14-UI-Fixes.md` |
| Panduan pengguna | `08_Source/docs/panduan-pengguna.md` |

## 5. Temuan yang sudah diketahui

| Hal | Status | Boleh diubah? |
|---|---|---|
| Hero dan pencarian katalog | ditunda | tidak, kecuali disetujui |
| Sidebar profil penyewa | ditunda | tidak |
| Galeri thumbnail | ditunda | tidak |
| Kartu pemilik dengan rating | ditunda | tidak |
| Selisih line ending CRLF/LF membuat `pint --test` gagal di hampir semua file | belum ditangani | ya, lewat PR khusus `.gitattributes` + format |
| Pesan validasi Indonesia | selesai | jaga |
| Masking NIM | selesai | jaga |
| Pratinjau foto | selesai | jaga |

## 6. Cara memulai

```bash
# layanan
C:/Users/ASUS/tools/mysql8/mysql-8.0.43-winx64/bin/mysqld.exe \
  --datadir=C:/Users/ASUS/tools/mysql8/data --port=3311 --console

cd ARCHITECTURE_REPOSITORY/08_Source
DB_PORT=3311 php artisan serve --host=127.0.0.1 --port=8000
```

Keycloak dan tunnel hanya diperlukan bila ingin demo lewat internet. Untuk kerja lokal, `127.0.0.1:8000` cukup.

## 7. Definition of Done session polish

- [ ] Semua tes lulus, jumlah tidak berkurang.
- [ ] Tidak ada fitur baru yang masuk.
- [ ] Tampilan diperiksa pada 390 px, 768 px, dan 1440 px.
- [ ] Kontras teks minimal 4.5:1 dan target sentuh minimal 44 px.
- [ ] State kosong, memuat, dan galat ada di layar yang menampilkan data.
- [ ] `php artisan test` dijalankan dan hasilnya dilampirkan.
- [ ] Screenshot sebelum dan sesudah disimpan di `07_Evidence/screenshots/`.
- [ ] Bukti baru ditulis di `07_Evidence/P15-UI-Polish.md`.
- [ ] PR direview anggota lain sebelum merge.

## 8. Skill yang relevan

| Skill | Dipakai untuk |
|---|---|
| `impeccable` | Review dan polish antarmuka: hierarki, tipografi, warna, state, motion |
| `design-taste-frontend` | Menghindari tampilan generik; arah visual dan komposisi |
| `antislop` + `antislop-ui` + `antislop-copywriting` | Aturan anti-slop untuk UI dan teks |
| `better-interface` | Audit menyeluruh satu layar atau alur |
| `better-accessibility` | Keyboard, fokus, ARIA, nama aksesibel |
| `better-layout` | Pengelompokan, urutan baca, responsif |
| `better-typography` | Skala huruf, spasi, pemotongan teks |
| `better-colors` | Token warna dan kontras |
| `better-ui` | Radius, bayangan, ikon, detail permukaan |
| `better-motion` | Durasi dan easing bila menambah animasi |
| `better-writing` | Copy tombol, galat, empty state |
| `ponytail` | Membersihkan kode dengan perubahan terkecil |
| `test-driven-development` | Setiap perubahan perilaku |
| `verification-before-completion` | Sebelum mengklaim selesai |
| `requesting-code-review` | Sebelum merge |

Jangan memuat semuanya sekaligus. Pilih satu skill UI utama (`impeccable` atau `design-taste-frontend`), tambah `antislop` dan `ponytail`, lalu `verification-before-completion` di akhir.

## 9. Yang tidak boleh diklaim

- Gate 2 atau Gate 3 hijau.
- UAT sudah dijalankan.
- Fitur yang belum ada.
- Perbaikan yang belum diuji.
