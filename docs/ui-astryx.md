**Status:** Implementasi sebagian — langkah 1–4 dikerjakan 14 Desember 2026. Audit, peta token, spesifikasi komponen, dan perapian UI utama selesai; format input tanggal masih mengikuti lokal peramban.

# SewaKampus × Astryx — Audit UI dan Peta Token

**Tanggal:** 14 Desember 2026
**Ruang lingkup:** Laravel 11 + Blade, CSS di `08_Source/public/css/`
**Sumber acuan:** `astryx component Card/Button/Badge`, `astryx docs tokens`, `astryx docs typography`, `astryx docs color`, `astryx docs layout` (CLI 0.7.24), serta `LibraryPage.tsx` dan `ProductDetailPage.tsx` sebagai referensi struktur, bukan kode.
**Batas:** tidak ada React, Tailwind, StyleX, build step baru, perubahan rute/controller/logika, atau perubahan tema Keycloak.

## 1. Audit halaman

| Halaman | Rute | View | CSS | Keadaan |
|---|---|---|---|---|
| Masuk | `/login` | `auth/login.blade.php` | `auth.css` | Dipakai. Panel tengah, satu CTA. |
| Dashboard siswa | `/student/dashboard` | `dashboard.blade.php` | `auth.css` + `items.css` | Dipakai. Panel tunggal, tiga aksi. |
| Dashboard admin | `/admin/dashboard` | `dashboard.blade.php` | `auth.css` + `items.css` | Dipakai. Panel sama, tanpa aksi tambah barang. |
| Katalog | `/items` | `items/index.blade.php` | `items.css` | Dipakai. Grid kartu + pagination. |
| Barang saya | `/items?mine=1` | `items/index.blade.php` | `items.css` | Dipakai. Grid sama + badge status. |
| Tambah barang | `/items/create` | `items/create.blade.php` | `items.css` | Dipakai. Form + unggah foto. |
| Kelola listing | `/items/{id}/edit` | `items/edit.blade.php` | `items.css` | Dipakai. Form, foto, jeda listing. |
| Detail barang | `/items/{id}` | `items/show.blade.php` | `items.css` | Dipakai. Detail + kalender + form pengajuan. |
| Pengajuan | `/bookings` | `bookings/index.blade.php` | `items.css` | Dipakai. Dua daftar: masuk dan saya. |
| Serah terima | `/bookings/{id}/handover` | `bookings/handover.blade.php` | `items.css` | Dipakai. OUT/RETURN, konfirmasi, selesai. |
| Rating | `/bookings/{id}/review` | `bookings/review.blade.php` | `items.css` | Dipakai. Select rating + komentar. |
| Pagination | parsial | `items/pagination.blade.php` | `items.css` | Dipakai di katalog. |
| Welcome Laravel | tidak dirutekan | `welcome.blade.php` | Tailwind inline | **Tidak dipakai.** `/` dialihkan ke `/dashboard`. |

Catatan: tidak ada halaman tabel. Daftar pengajuan memakai kartu, bukan baris.

## 2. Audit komponen

Ukuran dalam px hasil konversi rem (1 rem = 16 px). Nilai dibaca dari CSS, bukan perkiraan.

| Komponen | Ukuran | Padding | Radius | Warna | State |
|---|---|---|---|---|---|
| Header situs | tinggi 80, lebar maks 1296 | 0 | 0, garis bawah 1 | kanvas, border `#E4DFD4` | tetap |
| Tautan navigasi | tinggi 44 | 8 horizontal | 0 | tinta, garis bawah transparan | current/hover garis bawah perunggu 2 px |
| Tombol primer | tinggi 52 | 12 × 24 | 999 | tinta `#141414`, teks putih | hover `#EDE6D8`, active `#7E5F33`, focus 3 px perunggu offset 4 |
| Tombol sekunder | tinggi 52 | 12 × 24 | 999 | transparan, border tinta | sama dengan primer |
| Tab filter | tinggi 44 | 16 horizontal | 999 | putih, border | current: tinta + teks putih |
| Kartu barang | lebar grid min 272 | isi 16, jarak 5,6 | 12 | putih, border | foto 3:2; tanpa shadow |
| Badge status | tinggi otomatis, teks 11,5 | 2,4 × 8,8 | 999 | pastel per status | aktif, jeda, draf, pending, approved, rejected, cancelled |
| Empty state | selebar induk | 32 | 12 | putih, border putus-putus | tetap |
| Panel form | selebar induk | 24 | 12 | putih, border | margin bawah 24 |
| Field input/select/textarea | tinggi min 44 | 9,6 × 12 | 8 | putih, border `#E4DFD4` | focus outline 3 px perunggu |
| Baris field | min 224 per kolom | — | — | — | auto-fit |
| Panel kalender | selebar induk | 24 | 12 | putih, border | — |
| Sel kalender | tinggi 48 | — | 8 | putih, border | terisi: arsir `#EDE6D8` + garis coret; hari ini: outline 2 px perunggu; **tidak dapat diklik** |
| Kartu pengajuan | selebar induk | 16 | 12 | putih, border | flex, pecah ke kolom di ≤640 |
| Input alasan tolak | tinggi 44, min lebar 224 | 8 × 12 | 8 | putih, border | required |
| Kartu ulasan | selebar induk | 13,6 × 16 | 8 | putih, border | — |
| Flash | selebar induk | 14,4 × 17,6 | 8 | putih, garis kiri 4 px perunggu | status/error |
| Pagination | tinggi 44 | 10,4 horizontal | 8 | putih, border | current: tinta + teks putih |

## 3. Temuan

### Tinggi
1. **Konflik peran aksen.** CSS sekarang memakai perunggu `#7E5F33` sebagai `--color-accent`, sedangkan maroon `#9F2D20` dipakai sebagai `--color-error`. Tugas meminta aksen maroon. Ini keputusan brand, bukan sekadar token.
2. **Batas kontrol gagal kontras.** Border input `#E4DFD4` di atas putih hanya **1,33:1**; batas kontrol perlu ≥3:1. Diperlukan turunan gelap.
3. **Kalender tidak interaktif.** Sel `<li>` tidak punya tombol, fokus, atau pemilihan rentang. Ini temuan UAT nomor 4.
4. **Badge menampilkan enum mentah.** `ACTIVE`, `PENDING`, `HANDED_OVER`, `COMPLETED` tampil apa adanya, bukan label Indonesia.
5. **Halaman welcome memakai Tailwind dan merah Laravel `#FF2D20`.** Tidak dirutekan, tetapi masih ada di repo dan melanggar identitas bila suatu saat dipakai.

### Sedang
6. **Skala `h1` tidak konsisten.** Login memakai 40–56 px (`auth.css`), halaman aplikasi 28–40 px (`items.css` menimpa). Dua bahasa tipografi untuk peran yang sama.
7. **`--color-muted` berbeda dari DESIGN.md.** CSS `#656159`, DESIGN.md `#6E6A63`. CSS yang dipakai aplikasi.
8. **Tombol primer 100% lebar di dalam `.form-actions`.** Di dashboard dan form, tombol primer cenderung mengambil satu baris penuh dan mendorong tombol sekunder turun. Di header sudah ditimpa `width: auto`.
9. **Kartu untuk daftar pengajuan.** Astryx menyarankan record sebagai baris/List, bukan satu Card per record. Kartu katalog tetap tepat karena item diskrit.
10. **Hex lepas di `items.css`.** `#fff` 9 kali dan 12 nilai pastel status; belum ada token.

### Rendah
11. `aria-current` belum dipakai di navigasi utama (hanya kelas `is-current`).
12. Bintang rating di daftar ulasan hanya simbol teks, tanpa teks alternatif.
13. Input tanggal tidak punya `min` dan format mengikuti lokal peramban (`mm/dd/yyyy`).
14. `welcome.blade.php` memuat CSS Tailwind 3.4.17 inline sebesar satu blok besar; tidak perlu dipertahankan.

## 3b. Spesifikasi komponen (langkah 3)

| Komponen | Spesifikasi |
|---|---|
| Tombol primer | tinggi 52, padding 12 × 24, radius penuh, teks 16/600, isi `#141414`, teks putih; hover `#EDE6D8` + tinta; pressed `#83281E` + putih; focus 3 px maroon offset 3 |
| Tombol sekunder | sama ukuran; latar transparan, border 1 px tinta; hover `#EDE6D8`; pressed maroon + putih |
| Tombol ghost | tanpa border dan latar; teks tinta; hover `#EDE6D8`; focus sama |
| Kartu barang | radius 12, border 1 px, latar putih; foto 3:2; isi 16 dengan jarak 6; judul maksimal 2 baris; meta 14; badge status; hover shadow-low + border-control |
| Badge status | tinggi 24, padding 4 × 10, radius penuh, teks 12/700 huruf besar; pastel per status; teks selalu tinta, bukan warna status |
| Field | tinggi 44, padding 10 × 12, radius 8, border-control `#918E87`; fokus outline 3 px maroon; galat border maroon + teks galat |
| Baris pengajuan | bukan kartu terpisah: satu kontainer radius 12, tiap record 16 padding, garis pemisah 1 px, aksi di kanan |
| Kalender | sel 48 × 48, radius 8, border; tersedia dapat diklik; terisi arsir + garis coret dan `disabled`; dipilih maroon + putih; rentang terpilih latar `#F5E1DE` |
| Panduan serah terima | daftar 3 langkah bernomor; langkah selesai ditandai centang teks, langkah aktif bergaris maroon; menyebut peran yang harus bertindak |
| Rincian biaya | tiga baris: sewa × hari, deposit, total; total 700; angka tabular |
| Empty state | padding 32, border putus-putus, radius 12, satu aksi utama |
| Navigasi | tautan tinggi 44, garis bawah 2 px maroon untuk halaman aktif, `aria-current="page"` |

## 4. Peta token

### 4.1 Warna

| Peran Astryx | Token SewaKampus | Nilai | Status | Catatan |
|---|---|---|---|---|
| `background-body` | `--color-bg-canvas` | `#F5F2EA` | ada | kanvas gading |
| `background-surface` | `--color-bg-surface` | `#FFFFFF` | ada | panel dan kartu |
| `background-card` | `--color-bg-surface` | `#FFFFFF` | ada | alias, belum token sendiri |
| `background-muted` | `--color-accent-soft` | `#EDE6D8` | ada | nama perlu diubah menjadi `--color-bg-muted` |
| `border` | `--color-border` | `#E4DFD4` | ada | garis dekoratif |
| `border-control` | `--color-border-control` | `#918E87` | **baru, turunan** | 40% `#141414` dicampur ke `#E4DFD4`; 3,27:1 di putih |
| `text-primary` | `--color-ink` | `#141414` | ada | 16,47:1 di kanvas |
| `text-secondary` | `--color-muted` | `#656159` | ada | 5,51:1 di kanvas, 6,16:1 di putih |
| `text-disabled` | `--color-text-disabled` | `#9B9891` | **baru, turunan** | 35% `#141414` ke `#E4DFD4`; hanya untuk kontrol nonaktif |
| `text-accent` | `--color-accent` | `#9F2D20` | **keputusan** | maroon; saat ini perunggu `#7E5F33` |
| `accent` | `--color-accent` | `#9F2D20` | **keputusan** | lihat §6 |
| `on-accent` | `--color-on-accent` | `#FFFFFF` | ada | 7,32:1 di maroon |
| `accent-hover` | `--color-accent-hover` | `#8E2A1F` | **baru, turunan** | 12% `#141414` ke `#9F2D20`; 8,40:1 dengan putih |
| `accent-pressed` | `--color-accent-pressed` | `#83281E` | **baru, turunan** | 20% `#141414` ke `#9F2D20`; 9,18:1 dengan putih |
| `accent-muted` | `--color-accent-muted` | `#F5E1DE` | ada | bekas latar `rejected`; 5,82:1 dengan maroon |
| `success-muted` | `--color-success-muted` | `#E4EFE1` | ada | pasangan border `#C7DCC1`; teks `#141414` 15,56:1 |
| `warning-muted` | `--color-warning-muted` | `#F3E7D2` | ada | pasangan border `#E2D2B4`; teks `#141414` 15,06:1 |
| `error` | `--color-error` | `#9F2D20` | ada | bila aksen menjadi maroon, error perlu pembeda bentuk/ikon |
| `error-muted` | `--color-error-muted` | `#F5E1DE` | ada | border `#E5C4BE`; teks maroon 5,82:1 |
| `neutral` | `--color-neutral` | `#EDEBE6` | ada | border `#DAD5CA` |
| `focus` | `--focus-color` | `#9F2D20` | **keputusan** | 6,54:1 di kanvas, 7,32:1 di putih |
| `shadow-low` | `--shadow-low` | `0 1px 2px rgba(20,20,20,.08)` | **baru** | satu tingkat saja; kartu saat ini tanpa shadow |

Catatan aksen perunggu: `#7E5F33` tetap dipertahankan sebagai `--color-bronze` untuk harga dan detail dekoratif bila pemilik setuju maroon menjadi aksen interaktif. Tanpa persetujuan itu, aksen tetap perunggu dan peta maroon ditunda.

### 4.2 Spacing, radius, ukuran

| Peran Astryx | Token SewaKampus | Nilai | Status |
|---|---|---|---|
| `spacing-1` | `--space-1` | 4 px | baru |
| `spacing-1-5` | `--space-1-5` | 6 px | baru; menggantikan 5,6 px |
| `spacing-2` | `--space-2` | 8 px | baru |
| `spacing-3` | `--space-3` | 12 px | baru |
| `spacing-4` | `--space-4` | 16 px | baru |
| `spacing-5` | `--space-5` | 20 px | baru |
| `spacing-6` | `--space-6` | 24 px | baru |
| `spacing-8` | `--space-8` | 32 px | baru |
| `radius-inner` | `--radius-inner` | 4 px | baru |
| `radius-element` | `--radius-element` | 8 px | baru; input, sel kalender, kartu kecil |
| `radius-container` | `--radius-container` | 12 px | baru; panel dan kartu |
| `radius-page` | `--radius-page` | 28 px | tidak dipakai |
| `radius-full` | `--radius-full` | 999 px | baru; tombol dan badge |
| `size-element-sm` | `--control-sm` | 44 px | **deviasi sengaja**; Astryx 28 px, target sentuh 44 px |
| `size-element-md` | `--control-md` | 52 px | **deviasi sengaja**; Astryx 32 px |

### 4.3 Tipografi

| Peran Astryx | SewaKampus | Nilai | Catatan |
|---|---|---|---|
| `heading-1` | Playfair Display 400/500 | 40–56 px, line-height 1,1, tracking −2% | login; halaman aplikasi perlu disamakan |
| `heading-2` | Playfair Display 400 | 20–24 px, line-height 1,15 | judul kartu dan panel |
| `body` | Arial 400 | 16 px, line-height 1,5 | teks isi |
| `body-sm` | Arial 400 | 14 px, line-height 1,5 | metadata |
| `supporting` | Arial 400 | 13 px, warna muted | hint dan tanggal |
| `label` | Arial 700 | 11 px, uppercase, tracking +16% | label bidang dan meta |

## 5. Kontras terukur

Rumus WCAG 2.x relative luminance. Ambang teks 4,5:1; batas kontrol 3:1.

| Pasangan | Rasio | Hasil |
|---|---|---|
| `#141414` di `#F5F2EA` | 16,47 | lulus |
| `#656159` di `#F5F2EA` | 5,51 | lulus |
| `#656159` di `#FFFFFF` | 6,16 | lulus |
| `#7E5F33` di `#F5F2EA` | 5,26 | lulus |
| `#7E5F33` di `#EDE6D8` | 4,73 | lulus |
| `#9F2D20` di `#F5F2EA` | 6,54 | lulus |
| `#9F2D20` di `#FFFFFF` | 7,32 | lulus |
| `#FFFFFF` di `#9F2D20` | 7,32 | lulus |
| `#9F2D20` di `#F5E1DE` | 5,82 | lulus |
| `#141414` di `#E4EFE1` | 15,56 | lulus |
| `#141414` di `#F3E7D2` | 15,06 | lulus |
| `#E4DFD4` di `#FFFFFF` | **1,33** | **gagal** sebagai batas kontrol |
| `#918E87` di `#FFFFFF` | 3,27 | lulus batas kontrol |

## 6. Keputusan yang diminta

1. **Aksen.** Ganti `--color-accent` dari perunggu `#7E5F33` ke maroon `#9F2D20`, dan pertahankan perunggu sebagai `--color-bronze` untuk harga? Atau tetap perunggu sebagai aksen dan maroon hanya untuk error?
2. **Error vs aksen.** Bila keduanya maroon, error harus dibedakan lewat ikon/teks, bukan warna saja.
3. **Welcome.** Hapus `welcome.blade.php` yang tidak dirutekan, atau ganti nanti dengan halaman brand?
4. **Kontrol.** Setuju memakai `#918E87` sebagai `--color-border-control` (turunan 40% tinta ke border lama) agar input lolos 3:1?

## 7. Langkah berikutnya (belum dikerjakan)

Setelah tabel token disetujui: spesifikasi komponen (langkah 3), lalu implementasi bertahap layout → kartu/tombol/badge → welcome/katalog → detail → bookings → dashboard → auth, dengan screenshot 360/768/1440 dan uji keyboard.

**Tidak ada kode yang diubah pada dokumen ini.**

## 8. Status implementasi — 14 Desember 2026

**Token.** `auth.css` memakai token warna, spacing, radius, kontrol, fokus, dan shadow. Aksen interaktif menjadi maroon `#9F2D20`; perunggu disimpan sebagai `--color-bronze`. Semua hex pastel status di `items.css` diganti token. `#fff` untuk teks di atas latar gelap memakai `--color-on-dark`.

**Komponen.** Tombol primer/sekunder/ghost, kartu barang, badge status, field, baris pengajuan, kalender interaktif, panduan serah terima, rincian biaya, empty state, navigasi `aria-current`, dan skip link sudah memakai token. Tombol di `.form-actions` tidak lagi memaksa selebar baris.

**Struktur.** Login memakai dua kolom: panel brand editorial dan kartu masuk ringkas. Katalog memakai toolbar cari/urut, chip kategori, kartu 16:9 dengan judul–deskripsi–harga–fakta, dan hitungan hasil. Detail memakai grid dua kolom: galeri + kalender + form di kiri, panel ringkasan lengket di kanan. Dashboard memakai hero dan kartu aksi. Pencarian, urutan, dan saring kategori bekerja di sisi klien pada halaman katalog yang sedang tampil.

**Perilaku.** Kalender dapat diklik untuk memilih rentang; tombol tanggal memakai `aria-pressed`, mendukung Enter, dan mengisi input tanggal. Alasan penolakan tampil. Rincian sewa/deposit/total dipisah. Badge memakai label Indonesia. Panduan serah terima lima langkah menyebut siapa mencatat dan siapa mengonfirmasi. Gambar dibatasi `max-inline-size: 100%`.

**Verifikasi.** `php artisan view:cache` lolos. `php artisan test`: **80 lulus, 252 assertion**. Tidak ada scroll horizontal pada 360, 768, dan 1440 px (`scrollWidth` 345, 753, 1425). Enter pada tombol kalender mengisi tanggal mulai. Screenshot: `07_Evidence/screenshots/ui-astryx-2026-12-14/`.

**Belum selesai.** Input `type="date"` masih menampilkan format menurut lokal peramban (mis. `mm/dd/yyyy`); kalender sudah menghindarkan pengetikan manual. Pencarian/urutan/saring katalog hanya berlaku pada halaman yang sedang tampil, bukan lintas pagination. `welcome.blade.php` tidak dirutekan dan masih memuat Tailwind/merah Laravel; kandidat dihapus. Cek piksel akhir tetap milik pemilik produk.

**Catatan lingkungan.** Untuk preview lokal, `.env` sementara diarahkan ke `http://127.0.0.1:8000` dan `http://127.0.0.1:8080`; cadangan ada di `.env.bak-preview` dan tidak di-commit.
