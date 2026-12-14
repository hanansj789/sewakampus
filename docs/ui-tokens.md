# Peta Token dan Spesifikasi Komponen — Fase 2

**Status:** Usulan. Belum ada CSS/Blade yang diubah. Menunggu persetujuan sebelum Fase 3.
**Tanggal:** 14 Desember 2026
**Dasar:** `docs/audit-ui.md`, `astryx-prototype/docs/ui-astryx.md`, tujuh layar `.tsx`, CLI Astryx 0.7.24.
**Keputusan yang sudah diambil pemilik:** saat dokumen dan prototipe berbeda, **prototipe menang**. Yang mengikuti prototipe: kartu katalog **16:9**, tombol **pill**, dan primary memakai aksen brand maroon.

## 1. Ringkasan keputusan

| Konflik | Pemenang | Akibat |
|---|---|---|
| Rasio kartu katalog 4:3 vs 16:9 | Prototipe | Kartu katalog 16:9; hero detail tetap 4:3 karena bukan konflik yang diaudit |
| Radius tombol 8 vs pill | Prototipe | Tombol memakai radius penuh 999; input tetap 8; kartu 12 |
| Primary hitam vs maroon | Brand + dokumen | Primary `#9F2D20`, teks putih; hitam hanya untuk teks, bukan tombol utama |
| `border-strong #CFC7B8` untuk kontrol | Audit aksesibilitas | `#CFC7B8` hanya dekoratif/sekunder; batas input memakai turunan `#918E87` (3,27:1) |
| Dashboard KPI/tabel | Data belum ada | Tabel dispesifikasikan, tetapi dashboard tetap kartu aksi sampai ada data nyata |
| Booking wizard | Alur aplikasi | Tidak memaksa wizard baru; ringkasan biaya dan panduan langkah dipertahankan |

## 2. Token warna

| Peran semantik | Nilai | Variabel CSS | Dipakai di |
|---|---|---|---|
| `surface-body` | `#F5F2EA` | `--color-bg-canvas` | body, header, auth |
| `surface-card` | `#FFFFFF` | `--color-bg-surface` | kartu, panel, input |
| `surface-muted` | `#EDE6D8` | `--color-bg-muted` | hover, arsir kalender, badge netral |
| `border` | `#E4DFD4` | `--color-border` | garis kartu, pemisah |
| `border-strong` | `#CFC7B8` | `--color-border-strong` **baru** | border tombol sekunder, dekorasi |
| `border-control` | `#918E87` | `--color-border-control` | batas input/select |
| `text-primary` | `#141414` | `--color-ink` | teks utama |
| `text-secondary` | `#656159` | `--color-muted` | teks sekunder, hint |
| `text-disabled` | `#9B9891` | `--color-text-disabled` | kontrol nonaktif |
| `accent` | `#9F2D20` | `--color-accent` | primary, fokus, harga aktif |
| `accent-hover` | `#8E2A1F` | `--color-accent-hover` | hover primary |
| `accent-pressed` | `#83281E` | `--color-accent-pressed` | active primary |
| `on-accent` | `#FFFFFF` | `--color-on-accent` | teks di atas maroon |
| `accent-muted` | `#F5E1DE` | `--color-accent-muted` | latar danger, rentang kalender |
| `neutral-warm` | `#7E5F33` | `--color-bronze` | rating, aksen dekoratif |
| `success-bg` | `#E4EFE1` | `--color-success-muted` | badge aktif/selesai |
| `success-border` | `#C7DCC1` | `--color-success-border` | border badge sukses |
| `warning-bg` | `#F3E7D2` | `--color-warning-muted` | badge menunggu/dijeda |
| `warning-border` | `#E2D2B4` | `--color-warning-border` | border badge peringatan |
| `danger-bg` | `#F5E1DE` | `--color-error-muted` | badge ditolak, banner error |
| `danger-border` | `#E5C4BE` | `--color-error-border` | border badge ditolak |
| `neutral-bg` | `#EDEBE6` | `--color-neutral` | badge draf/batal |
| `neutral-border` | `#DAD5CA` | `--color-neutral-border` | border badge netral |

### 2.1 Turunan yang diizinkan

Semua turunan dihitung dari hex yang sudah ada. Nilai asal dan hasil wajib ditulis sebagai komentar di CSS.

| Turunan | Rumus | Hasil | Kontras |
|---|---|---|---|
| `accent-hover` | 12% `#141414` dicampur ke `#9F2D20` | `#8E2A1F` | putih 8,40:1 |
| `accent-pressed` | 20% `#141414` dicampur ke `#9F2D20` | `#83281E` | putih 9,18:1 |
| `border-control` | 40% `#141414` dicampur ke `#E4DFD4` | `#918E87` | putih 3,27:1 |
| `text-disabled` | 35% `#141414` dicampur ke `#E4DFD4` | `#9B9891` | putih 2,88:1; hanya untuk nonaktif |

Larangan: jangan menambah hex di luar tabel ini. `#CFC7B8` tidak boleh menjadi batas input karena hanya 1,68:1 di putih.

## 3. Kontras terukur

| Pasangan | Rasio | Ambang | Hasil |
|---|---|---|---|
| tinta di kanvas | 16,47 | 4,5 | lulus |
| sekunder di kanvas | 5,51 | 4,5 | lulus |
| sekunder di putih | 6,16 | 4,5 | lulus |
| maroon di kanvas | 6,54 | 4,5 | lulus |
| putih di maroon | 7,32 | 4,5 | lulus |
| tinta di success-bg | 15,56 | 4,5 | lulus |
| border-control di putih | 3,27 | 3,0 | lulus batas kontrol |
| border-strong di putih | 1,68 | 3,0 | **hanya dekoratif** |
| border lama di putih | 1,33 | 3,0 | **tidak untuk batas kontrol** |

## 4. Tipografi

| Peran | Font | Ukuran | Berat | Tinggi baris |
|---|---|---|---|---|
| Judul halaman | Playfair Display | 32–40 px | 700 | 1,15 |
| Judul section | Playfair Display | 24–28 px | 600 | 1,2 |
| Judul kartu | Playfair Display | 18–20 px | 600 | 1,3 |
| Isi | Arial/system sans | 15–16 px | 400 | 1,55 |
| Label form | Arial/system sans | 13–14 px | 600 | 1,4 |
| Metadata | Arial/system sans | 12–13 px | 400 | 1,4 |
| Harga | Arial/system sans | 18–20 px | 700 | 1,2 |

Aturan:
- Playfair hanya untuk judul, tidak untuk isi, label, atau tombol.
- Maksimal dua bobot Arial per layar.
- Uang dan tanggal memakai `font-variant-numeric: tabular-nums`.
- Panjang baris isi maksimal 75 karakter.
- Perubahan dari sekarang: h1 diturunkan dari 48 ke 40; label dinaikkan dari 11 ke 12–13.

## 5. Spacing, radius, elevasi

- Skala: 4, 8, 12, 16, 24, 32, 48, 64 px.
- Padding kartu: 16 px mobile, 20–24 px desktop.
- Gap grid: 16 px mobile, 24 px desktop.
- Radius: input/select 8; kartu/panel 12; tombol **999** (prototipe); badge 999.
- Elevasi: satu tingkat `0 1px 2px rgba(20,20,20,.06), 0 8px 24px rgba(20,20,20,.06)`.
- Hover kartu: border-control + shadow-low, 120 ms.
- Tidak menumpuk dua bayangan pada satu elemen.

## 6. Spesifikasi komponen

### 6.1 Tombol

| Varian | Latar | Teks | Border | Hover | Active |
|---|---|---|---|---|---|
| Primary | `#9F2D20` | `#FFFFFF` | transparan | `#8E2A1F` | `#83281E` |
| Secondary | transparan | `#141414` | 1 px `#CFC7B8` | `#EDE6D8` | `#F5E1DE` |
| Ghost | transparan | `#656159` | transparan | `#EDE6D8`, teks tinta | `#F5E1DE` |
| Danger | `#F5E1DE` | `#9F2D20` | 1 px `#E5C4BE` | `#F1D2CD` | `#EBC4BE` |

Ukuran dan state:
- Tinggi 48 px desktop, minimum 44 px; padding 12 × 20; radius 999; font 15/600; gap 8.
- `focus-visible`: outline 2 px `#9F2D20`, offset 2 px.
- `disabled`: opacity 0,5; kursor `not-allowed`; tidak menerima klik.
- `loading`: spinner 16 px di kiri label; `aria-busy="true"`; tetap fokusable; klik ganda dicegah.
- Satu primary per layar; aksi destruktif memakai danger, bukan primary.

### 6.2 Kartu barang

- Radius 12, border `#E4DFD4`, latar putih; seluruh kartu dapat diklik.
- Gambar 16:9, `object-fit: cover`, radius atas mengikuti kartu.
- Isi padding 20, gap 8.
- Urutan: kategori (12 px kapital), judul Playfair 18–20 maksimal 2 baris, deskripsi 14 px maksimal 2 baris, harga 18 bold + `/ hari`, deposit 12 px, fakta kondisi/titik serah terima 12–13 px.
- Badge status di pojok kiri atas gambar: `Tersedia` success, `Disewa` warning, `Tidak tersedia` danger.
- Rating/pemilik ringkas di bawah judul bila tersedia.
- Judul tetap tautan nyata untuk keyboard; kartu juga punya area klik.
- Hover: border-control + shadow-low, 120 ms; focus-within sama.
- State: default, hover, focus-within, selected (untuk daftar pilihan), disabled, loading skeleton.

### 6.3 Badge status

- Tinggi 24, padding 4 × 8, radius 999, teks 12/600.
- Pasangan: success `#E4EFE1`/`#C7DCC1`, warning `#F3E7D2`/`#E2D2B4`, danger `#F5E1DE`/`#E5C4BE`, neutral `#EDEBE6`/`#DAD5CA`.
- Teks selalu tinta gelap, bukan putih di atas pastel.
- Label: Aktif, Dijeda, Draf, Menunggu keputusan, Disetujui, Ditolak, Dibatalkan, Barang diserahkan, Dikembalikan, Selesai.

### 6.4 Input, select, textarea

- Tinggi 44; padding 10 × 12; radius 8; border `#918E87`; latar putih; font 15–16.
- Label di atas, 13–14/600, terhubung `for`.
- `focus-visible`: border `#9F2D20` + ring 2 px `#F5E1DE`.
- Error: border `#9F2D20`; pesan 13 px maroon; `role="alert"`; `aria-describedby` ke pesan.
- Disabled: latar `#EDE6D8`, teks `#9B9891`.
- Help text 12–13 px `#656159`, `aria-describedby`.
- Select memakai chevron teks/CSS, bukan emoji; textarea `resize: vertical`.

### 6.5 Tabel

- Belum dipakai di UI saat ini; spesifikasi siap untuk dashboard bila data tersedia.
- Header 12 px kapital 600, latar `#EDE6D8`, rata kiri.
- Baris 48 px, border bawah `#E4DFD4`; hover `#EDE6D8`.
- Angka rata kanan, `tabular-nums`; teks rata kiri.
- Di bawah 768 px menjadi daftar kartu, bukan scroll horizontal.
- State: kosong, memuat (skeleton baris), error, tanpa izin.

### 6.6 Navigasi

- Top nav tinggi 64 px desktop, 60 px mobile; latar kanvas; border bawah.
- Tautan tinggi 44 px; aktif: teks tinta + garis bawah 2 px maroon + `aria-current="page"`.
- Aksi utama di kanan; keluar sebagai secondary/ghost.
- Mobile: menu/bottom sheet, bukan hanya wrap dua baris.
- Fokus terlihat; tidak menutupi konten saat dibuka.

### 6.7 Kalender

- Sel 44–48 px, radius 8.
- Tersedia: putih, border; hover border maroon.
- Terisi: arsir `#EDE6D8` + garis coret; `disabled`.
- Dipilih: maroon + putih; rentang: `#F5E1DE`.
- Hari ini: outline maroon.
- Tombol, bukan `li`; `aria-pressed`; Enter/Space berfungsi.
- Teks bantuan format tanggal; tidak mengandalkan locale peramban.

### 6.8 Empty, loading, error

- Empty: ikon/ilustrasi 48 px, satu kalimat, satu aksi.
- Loading daftar: skeleton berbentuk kartu/baris, bukan spinner penuh layar.
- Error: banner `#F5E1DE`, teks `#9F2D20`, tombol coba lagi, `role="alert"`.
- Tanpa izin: halaman 403 yang menjelaskan peran yang dibutuhkan.

## 7. Matriks state halaman

| Halaman | Kosong | Memuat | Ada isi | Error | Tanpa izin |
|---|---|---|---|---|---|
| Login | — | redirect SSO | form | pesan error | — |
| Katalog | empty state | skeleton kartu | grid | banner + coba lagi | 403 |
| Detail | foto/ulasan kosong | skeleton galeri | galeri + kalender | foto gagal | 403 |
| Pengajuan | empty per bagian | skeleton baris | daftar baris | banner | 403 |
| Serah terima | belum ada catatan | tombol loading | langkah + foto | error unggah | 403 |
| Rating | belum ada rating | tombol loading | form | error validasi | 403 |
| Dashboard | kartu aksi | skeleton kartu | kartu/KPI | banner | 403 |

## 8. Perubahan yang akan dilakukan di Fase 3

1. Primary dari hitam ke maroon; tambah token `--color-border-strong`.
2. Tinggi tombol 52 → 48; radius tetap pill; focus 2 px offset 2.
3. h1 maksimum 40; label minimum 12; kartu judul line-clamp 2.
4. Katalog: badge ketersediaan di gambar, rating/pemilik ringkas, kartu dapat diklik.
5. Detail: thumbnail `aria-label`, hero 4:3 dipertahankan, form tanggal diputuskan.
6. Form: error `role="alert"`, loading submit, disabled state.
7. Navigasi: tinggi 64, menu mobile.
8. Dashboard: kartu aksi sampai data KPI tersedia; tabel disiapkan tetapi tidak dipaksa.

## 9. Keputusan yang sudah diambil

- **Input tanggal:** tetap `input type="date"` native, ditambah hint format dan pemilihan lewat kalender. Ini praktik terbaik untuk keyboard, pembaca layar, dan pemilih tanggal mobile; tidak ada parsing teks buatan sendiri.
- **Dashboard:** tetap kartu aksi sampai ada data KPI nyata. Tabel sudah dispesifikasikan, tetapi tidak diisi angka karangan.
- **Fallback KTM:** tidak ditambahkan sebagai tautan palsu karena belum ada rute/alur. Dicatat sebagai celah sampai pemilik menyetujui alurnya.
- **Primary:** maroon `#9F2D20`; hitam hanya untuk teks.
- **Bentuk:** tombol pill (prototipe), kartu katalog 16:9 (prototipe), input radius 8, kartu 12.

**Status Fase 3:** token dan tombol, kartu katalog (16:9, badge ketersediaan, rating, klik penuh), `role="alert"` pada error, state loading submit, nama aksesibel thumbnail, dan perbaikan tinggi gambar sudah diimplementasikan. Sisa: menu mobile, tabel/dashboard KPI, fallback KTM.

## 10. Verifikasi Fase 3–5

| Pemeriksaan | Hasil |
|---|---|
| `php artisan test` | 80 lulus, 252 assertion |
| `pint --test` | lulus |
| `view:cache` | lulus |
| 360 px | tanpa scroll horizontal pada login, katalog, detail, pengajuan, dashboard (`scrollWidth` 345) |
| 768 px | tanpa scroll horizontal (`scrollWidth` 753) |
| 1440 px | tanpa scroll horizontal (`scrollWidth` 1425–1440) |
| Kontras teks | tinta 16,47; sekunder 5,51; maroon 7,32; putih di maroon 7,32 |
| Batas kontrol | `#918E87` 3,27:1 |
| Target sentuh | tombol 48, nav/filter/pagination 44, sel kalender 48 |
| Error form | 16 pesan memakai `role="alert"` |
| Thumbnail galeri | `aria-label` dan `aria-pressed` |

Screenshot before/after: `docs/screenshots/`.

**Sisa yang jujur:** menu mobile masih berupa wrap, dashboard belum punya KPI/tabel karena data belum tersedia, fallback KTM belum punya rute, dan input tanggal tetap native.

## 11. Tindak lanjut 14 Desember 2026

- **Keycloak:** tema `sewakampus` diselaraskan dengan form Astryx: kartu radius 12, input 44 px radius 8 border `#918E87`, tombol primary maroon 48 px, fokus 2 px, label 13 px. Sumber ada di `08_Source/keycloak/themes/sewakampus/login/resources/css/sewakampus.css`; salinan deployment harus disamakan ke `C:/Users/ASUS/tools/keycloak/keycloak-26.4.0/themes/sewakampus/...` lalu Keycloak dijalankan ulang.
- **Welcome:** `welcome.blade.php` dihapus karena tidak dirutekan dan memuat Tailwind/merah Laravel. `/` tetap dialihkan ke dashboard.
- **Menu mobile:** tombol `Menu` 44 px, panel navigasi, `aria-expanded`, fokus pindah ke tautan pertama, Escape menutup dan mengembalikan fokus, klik luar menutup.
- **Dashboard:** KPI dan tabel pengajuan terbaru memakai data nyata melalui `App\View\Composers\DashboardComposer`; tidak ada angka karangan. Tabel berubah menjadi daftar kartu di ≤768 px.
- **KTM:** belum ada rute/controller/alur unggah. UI hanya menambahkan arahan "Hubungi admin platform untuk verifikasi KTM"; tidak ada tautan palsu.
- **Verifikasi:** 80 tes lulus (252 assertion), Pint lulus, tanpa scroll horizontal 360/768/1440.
- **Navbar sticky:** pembungkus `.site-header-shell` full-width, tinggi 64 px, latar kanvas, border bawah; isi tetap di kolom 1296 px. `scroll-margin-top` 5rem pada target anchor. Diverifikasi `position: sticky`, `top: 0` pada scroll 700 px.
