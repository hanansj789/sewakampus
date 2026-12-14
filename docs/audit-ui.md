# Audit UI SewaKampus — Fase 1

**Status:** Audit saja. Tidak ada CSS, Blade, atau kode yang diubah pada fase ini.
**Tanggal:** 14 Desember 2026
**Branch/commit yang diaudit:** `fix/ui-astryx`, `808d3c9`
**Acuan:** `D:\3. Portofolio\astryx-prototype\docs\ui-astryx.md`, tujuh layar `.tsx`, CLI Astryx 0.7.24, `AGENTS.md`, `auth.css`, `items.css`, dan seluruh view.

## Cara membaca

- **Nilai sekarang** diambil dari CSS/view aktual, bukan dari desain target.
- Ukuran px adalah konversi rem (1 rem = 16 px) atau nilai `clamp()` pada lebar 1440.
- **Masalah** dipisah: kontras, target sentuh, state, layout, konsistensi, aksesibilitas.
- Halaman `welcome` ikut diaudit karena masih ada di repo, meskipun tidak dirutekan.

## 1. Ringkasan halaman

| Halaman | Route / view | Komponen utama | Keadaan |
|---|---|---|---|
| Welcome | `welcome.blade.php`, tidak dirutekan | Tailwind inline, kartu Laravel, logo Laravel | Sisa scaffold; bukan brand SewaKampus |
| Auth | `/login`, `auth/login.blade.php` | Panel brand, kartu masuk, CTA SSO, catatan privasi | Sudah dua kolom; belum ada fallback KTM |
| Katalog | `/items`, `items/index.blade.php` | Heading, cari, urut, chip kategori, kartu, pagination, empty | Sudah toolbar + kartu; beberapa state belum lengkap |
| Detail | `/items/{id}`, `items/show.blade.php` | Galeri, panel lengket, kalender, form, detail, ulasan | Sudah dua kolom; tanggal masih native |
| Pengajuan | `/bookings`, `bookings/index.blade.php` | Dua daftar baris, badge, rincian biaya, aksi | Sudah berbentuk baris; belum ada tab/stepper |
| Serah terima | `/bookings/{id}/handover` | Panduan 5 langkah, OUT/RETURN, foto, konfirmasi | Alur jelas; konfirmasi belum menampilkan waktu |
| Rating | `/bookings/{id}/review` | Status, select rating, komentar, aksi | Select biasa; belum star input |
| Dashboard | `/student/dashboard`, `/admin/dashboard` | Hero, tiga kartu aksi | Bersih; belum ada KPI/tabel seperti acuan |

## 2. Audit per halaman

### 2.1 Welcome

| Komponen | Nilai sekarang | Masalah |
|---|---|---|
| Seluruh halaman | Tailwind 3.4.17 inline, font Figtree, aksen `#FF2D20`, gradien dekoratif | **Tidak memakai brand**; melanggar aturan tanpa Tailwind/gradien; bukan route aktif (`/` dialihkan ke `/dashboard`) |
| Kartu dan tautan | Kartu putih, shadow besar, tautan ke dokumentasi Laravel | Tidak relevan untuk SewaKampus; membingungkan bila suatu saat dirutekan |
| States | Hover/focus Tailwind, dark mode | Tidak konsisten dengan token aplikasi |

Rekomendasi: hapus atau ganti dengan halaman brand. Jangan dihitung sebagai halaman jadi.

### 2.2 Auth (`/login`)

| Komponen | Nilai sekarang | Masalah |
|---|---|---|
| Shell | Grid 1.05fr / 0.95fr, tinggi 100dvh, maks 1296 | Baik; di bawah 900 px menumpuk |
| Panel brand | Padding 32–72, h1 Playfair 36–60, tiga poin nilai | h1 melebihi acuan 32–40; panel panjang di 360 px |
| Kartu masuk | Lebar 26rem, padding 24–40, radius 12, border `#E4DFD4`, shadow-low | Baik |
| CTA | `.primary-action`: tinggi 52, padding 12×24, radius 999, latar `#141414`, teks putih | Acuan primary adalah maroon `#9F2D20`; radius acuan 8, bukan pill |
| Error/status | `.message-error` dengan `role="alert"`; status `role="status"` | Baik, satu-satunya `role="alert"` di aplikasi |
| SSO | Satu tautan ke Keycloak | **Tidak ada tautan/state fallback KTM**; verifikasi fase 5 menuntut fallback KTM |
| States | Default, hover, active, focus, disabled | Tidak ada loading/redirect state |

### 2.3 Katalog (`/items`)

| Komponen | Nilai sekarang | Masalah |
|---|---|---|
| Heading | Eyebrow 11 px, h1 Playfair 32–48, intro 17 px, count 14 px | h1 melebihi acuan 32–40; eyebrow 11 px di bawah 12–13 |
| Toolbar | Input cari tinggi 52 radius penuh; select urut tinggi 52 radius penuh | Dua kontrol tinggi 52; acuan input 44. Radius pill tidak konsisten dengan radius 8 acuan |
| Chip kategori | Tinggi 44, padding 16, radius penuh, border `#E4DFD4` | Baik; jumlah chip bisa memenuhi dua baris di 360 |
| Kartu | Radius 12, border, gambar **16:9**, isi padding 20, jarak 8 | Acuan dokumen **4:3**, prototipe `LibraryPage` memakai **16:9**; konflik perlu diputuskan |
| Judul kartu | Playfair 20 px, tanpa line-clamp | Bisa 3 baris dan membuat tinggi kartu tidak rata |
| Deskripsi | Arial 14,4 px, clamp 2 baris | Baik |
| Harga | 18,4 px bold, `/ hari` 12,8 px, deposit 12,8 px | Baik; `tabular-nums` belum diterapkan di kartu |
| Fakta | Kondisi dan titik serah terima 13,6 px | Baik; pemilik/rating belum tampil |
| Badge status | Hanya muncul di "Barang saya" | Katalog publik tidak menampilkan status ketersediaan di gambar seperti acuan |
| Klik kartu | Gambar dan judul adalah tautan; area lain tidak | Acuan: seluruh kartu dapat diklik, judul tetap tautan untuk keyboard |
| Pagination | Tinggi 44, radius 8, current hitam | Tidak ada state hover/disabled yang eksplisit |
| Empty | Border putus-putus, padding 32, satu CTA | Baik; belum ada ilustrasi/ikon 48 px |
| Pencarian/urut/saring | JS sisi klien pada halaman yang tampil | Bukan pencarian lintas pagination; harus disebut di UI/catatan |
| Loading/error | Tidak ada | Daftar tidak punya skeleton/error state |

### 2.4 Detail barang (`/items/{id}`)

| Komponen | Nilai sekarang | Masalah |
|---|---|---|
| Layout | Grid 1fr + 25rem, gap 24; panel kanan sticky top 96 | Baik; di ≤1024 menumpuk |
| Galeri | Hero 4:3 radius 8, thumbnail 80 px, tombol tanpa label | **Tombol thumbnail tidak punya nama aksesibel** (gambar `alt=""`) |
| Panel ringkasan | Padding 20, radius 12, h1 Playfair 28–36, harga 28 px | h1 sedikit di atas acuan judul section 24–28 |
| Rating | Bintang teks 16 px warna perunggu | Tidak ada komponen rating interaktif; hanya tampilan |
| CTA | `.primary-action` hitam, lebar penuh | Sama: acuan primary maroon; radius pill |
| Kalender | Sel 48 px, radius 8; tersedia/terisi/hari ini/dipilih/rentang | State visual lengkap; teks format tanggal masih mengikuti lokal peramban |
| Form pengajuan | Input tanggal native, catatan, tombol; min hari ini | Input `type=date` menampilkan `mm/dd/yyyy` pada peramban en-US; perlu keputusan |
| Detail | Grid meta 2 kolom, label 11 px | Label 11 px di bawah acuan 12–13 |
| Ulasan | Kartu border radius 8, bintang teks | Bintang belum punya teks alternatif per ulasan |
| Loading/error | Tidak ada | Tidak ada state saat foto gagal dimuat |

### 2.5 Pengajuan (`/bookings`)

| Komponen | Nilai sekarang | Masalah |
|---|---|---|
| Dua bagian | "Masuk sebagai pemilik" dan "Pengajuan saya" | Tidak ada hitungan/jumlah di judul |
| Baris | Satu kontainer radius 12, tiap record padding 16, garis bawah | Baik; sesuai pola List, bukan kartu bertumpuk |
| Badge | Label Indonesia, pastel, radius penuh, teks 11,5 px | Baik |
| Tanggal | `d-m-Y` | Baik |
| Rincian biaya | Sewa × hari, deposit, total; total bold | Baik; angka belum `tabular-nums` |
| Alasan penolakan | Tampil untuk status `REJECTED` | Baik |
| Tindakan berikutnya | Satu baris teks maroon | Baik; belum ada tombol aksi yang menonjol |
| Aksi | Serah terima/Batalkan/Beri rating | Tidak ada state loading/disabled saat submit |
| Timeline | Tidak ada | Acuan `detail-page` menampilkan timeline; riwayat status tidak terlihat |
| Empty/error/loading | Empty ada; error/loading tidak | Belum lengkap |

### 2.6 Serah terima (`/bookings/{id}/handover`)

| Komponen | Nilai sekarang | Masalah |
|---|---|---|
| Panduan langkah | 5 langkah, selesai/aktif, teks peran | Baik; nomor langkah memakai counter CSS |
| Rincian biaya | Sewa, deposit, total | Baik |
| Panel OUT/RETURN | Judul, foto, lokasi, catatan, status konfirmasi | Konfirmasi hanya teks "sudah/belum", tanpa waktu dan nama |
| Aksi konfirmasi | Tombol primary lebar penuh | Tidak ada loading/disabled |
| Form catat | Input file native, tanpa pratinjau | Berbeda dari form listing yang punya pratinjau |
| Error | `field-error` tanpa `role="alert"` | Tidak diumumkan pembaca layar |
| Empty | Tidak relevan | — |

### 2.7 Rating (`/bookings/{id}/review`)

| Komponen | Nilai sekarang | Masalah |
|---|---|---|
| Judul dan status | h1 Playfair, badge | Baik |
| Rating | `<select>` 1–5 | Bukan kontrol bintang; acuan memakai rating visual |
| Komentar | Textarea | Baik; error tanpa `role="alert"` |
| Aksi | Kirim rating + Batal | Tidak ada loading/disabled |

### 2.8 Dashboard (`/student/dashboard`, `/admin/dashboard`)

| Komponen | Nilai sekarang | Masalah |
|---|---|---|
| Hero | Panel putih, eyebrow, h1, intro, peran | Baik |
| Kartu aksi | Grid auto-fit 16rem, padding 20, radius 12, hover border+shadow | Baik |
| Data | Tidak ada KPI, tabel, grafik | Acuan `DashboardPage` memakai KPI, tabel, grafik; data tidak tersedia tanpa controller |
| Admin | Dua kartu, catatan verifikasi KTM belum tersedia | Jujur; tetapi halaman admin sangat kosong |

## 3. Audit komponen lintas halaman

| Komponen | Nilai sekarang | State yang ada | State yang hilang / masalah |
|---|---|---|---|
| Tombol primary | 52 px, radius 999, border ink, latar `#141414`, teks putih | default, hover, active, focus, disabled | loading, latar maroon sesuai acuan |
| Tombol secondary | 52 px, radius 999, border ink, transparan | default, hover, active, focus, disabled | loading; border acuan `#CFC7B8` |
| Tombol ghost | 52 px, border transparan, teks ink | default, hover, active, focus, disabled | loading; belum dipakai di UI |
| Tombol danger | Tidak ada | — | Varian danger belum ada |
| Kartu barang | Radius 12, border, gambar 16:9, padding 20 | hover, focus-within | selected/disabled; seluruh kartu belum bisa diklik |
| Badge | Tinggi ±24, padding 2,4×8,8, radius penuh, 11,5 px | status pastel | loading; status ketersediaan di katalog |
| Input/select/textarea | Tinggi 44, padding 9,6×12, radius 8, border `#918E87` | default, focus, error | disabled, readonly, loading |
| Kalender | Sel 48, radius 8 | default, hover, focus, selected, in-range, disabled | loading; teks format tanggal |
| Baris pengajuan | Padding 16, garis bawah | default | hover, selected, loading |
| Navigasi | Tinggi header 80, tautan 44, underline 2 | active (`aria-current`), hover, focus | mobile menu/bottom sheet; loading tidak relevan |
| Pagination | 44 px, radius 8 | current | hover, disabled |
| Tabel | Tidak ada | — | Belum ada komponen tabel; dashboard acuan memakai tabel |
| Empty state | Border putus-putus, padding 32 | ada isi/kosong | ilustrasi/ikon, error, loading |
| Form error | `.field-error` 14,4 px maroon | error | **tidak ada `role="alert"`** (16 field-error, hanya 1 role alert) |
| Foto | `alt` pada hero/detail; thumbnail `alt=""` tanpa aria-label | — | nama aksesibel thumbnail |

## 4. Temuan prioritas

| # | Tingkat | Temuan | Bukti | Saran fase berikut |
|---|---|---|---|---|
| 1 | Tinggi | Primary button masih hitam, bukan maroon | `.primary-action` latar `#141414` | Ubah ke `#9F2D20`, putih 7,32:1; satu CTA utama per layar |
| 2 | Tinggi | State loading/disabled submit tidak ada | Semua form | Tambah spinner/teks "Mengirim…", `aria-busy`, cegah klik ganda |
| 3 | Tinggi | Error field tidak diumumkan | 16 `.field-error`, 1 `role="alert"` | Tambah `role="alert"` pada ringkasan error atau field yang gagal |
| 4 | Tinggi | Thumbnail galeri tanpa nama aksesibel | `button.gallery-thumb` + `img alt=""` | Tambah `aria-label="Foto N"` dan `aria-pressed` |
| 5 | Sedang | Konflik rasio kartu 4:3 vs 16:9 | Dokumen 4:3; `LibraryPage` 16:9; CSS 16:9 | Putuskan satu; jangan campur |
| 6 | Sedang | Primary/secondary radius pill vs acuan 8 | CSS 999; dokumen 8 | Putuskan bahasa bentuk: pill atau 8 |
| 7 | Sedang | `border-strong #CFC7B8` gagal 3:1 | 1,68:1 di putih; 1,50:1 di cream | Jangan pakai untuk batas kontrol; pertahankan `#918E87` (3,27:1) atau putuskan turunan lain |
| 8 | Sedang | Judul h1 sampai 48 px; acuan 32–40 | `clamp(2rem,4vw,3rem)` | Turunkan batas atas ke 40 px |
| 9 | Sedang | Label form/meta 11 px | `.eyebrow` 11; `.item-meta` 13,6 | Naikkan label minimum ke 12–13 |
| 10 | Sedang | Katalog tanpa badge ketersediaan di gambar, tanpa rating/pemilik | `items/index` | Tambah badge status dan rating ringkas |
| 11 | Sedang | Tanggal form native `mm/dd/yyyy` | `input type=date` | Putuskan: pertahankan + hint, atau field teks `dd/mm/yyyy` |
| 12 | Sedang | Dashboard tidak punya KPI/tabel | `dashboard.blade.php` | Keputusan: biarkan ringkas, atau tambah data nyata (butuh controller) |
| 13 | Rendah | `welcome.blade.php` memakai Tailwind/merah Laravel | File tidak dirutekan | Hapus atau ganti |
| 14 | Rendah | Baris pengajuan tanpa jumlah dan timeline | `bookings/index` | Tambah count dan tautan riwayat status |
| 15 | Rendah | Tombol pagination tanpa hover/disabled | `items/pagination` | Lengkapi state |
| 16 | Rendah | Fallback KTM tidak ada di login | `auth/login` | Putuskan apakah link/state KTM dibuat |
| 17 | Rendah | Mobile nav hanya wrap, bukan menu | `.site-header-actions` | Pertimbangkan menu/bottom sheet |

## 5. Kontras terukur

| Pasangan | Rasio | Hasil |
|---|---|---|
| `#141414` di `#F5F2EA` | 16,47 | lulus |
| `#656159` di `#F5F2EA` | 5,51 | lulus |
| `#656159` di `#FFFFFF` | 6,16 | lulus |
| `#9F2D20` di `#F5F2EA` | 6,54 | lulus |
| `#9F2D20` di `#FFFFFF` | 7,32 | lulus |
| `#FFFFFF` di `#9F2D20` | 7,32 | lulus |
| `#141414` di `#E4EFE1` | 15,56 | lulus |
| `#E4DFD4` di `#FFFFFF` | 1,33 | gagal untuk batas kontrol |
| `#CFC7B8` di `#FFFFFF` | 1,68 | gagal untuk batas kontrol |
| `#918E87` di `#FFFFFF` | 3,27 | lulus batas kontrol |

## 6. Konflik acuan yang harus diputuskan

1. **Rasio gambar kartu:** dokumen `ui-astryx.md` menulis 4:3; `LibraryPage.tsx` memakai 16:9; CSS sekarang 16:9.
2. **Warna primary:** dokumen menulis maroon `#9F2D20`; CSS sekarang hitam `#141414`.
3. **Radius tombol:** dokumen menulis 8; CSS sekarang pill 999.
4. **Border control:** token `border-strong #CFC7B8` tidak mencapai 3:1; CSS sekarang memakai turunan `#918E87` (3,27:1).
5. **Dashboard:** acuan memakai KPI/tabel/grafik; aplikasi tidak punya data tersebut dan controller tidak boleh diubah.
6. **Booking:** acuan memakai checkout wizard/stepper; aplikasi memakai daftar pengajuan + form di detail.
7. **Login:** acuan `login-sso` menyertakan fallback; aplikasi belum punya tautan KTM.

## 7. Batas fase ini

- Tidak ada CSS/Blade yang diubah.
- Angka di atas adalah keadaan aktual `808d3c9`, bukan target.
- Langkah berikutnya Fase 2: peta token dan spesifikasi komponen di `docs/ui-tokens.md`, lalu berhenti untuk persetujuan.
