# P15 — Perapian UI dan kode SewaKampus

29 November 2026. Baseline `93f7402`, branch `fix/ui-code-polish`.

## Perubahan dan tes

Suite lokal dijalankan dengan PHP 8.4.4 dari Herd dan MySQL pada port 3311. Padanan PowerShell untuk `DB_PORT=3311 php artisan test` adalah `$env:DB_PORT='3311'; php84 artisan test --compact`.

| Commit | Perubahan | Lulus | Assertion |
|---|---|---:|---:|
| `93f7402` | Baseline sebelum perapian | 79 | 245 |
| `e8bedde` | Form listing dan navigasi muat pada layar kecil | 79 | 245 |
| `588f913` | Paginasi berlabel Indonesia dengan penanda halaman aktif | 80 | 250 |
| `f4591d3` | Kartu katalog memakai label kondisi dari form listing | 80 | 251 |
| `d6b1a94` | Petunjuk format dan ukuran foto terkait dengan input. URL pratinjau dilepas saat foto diganti atau dihapus | 80 | 252 |
| `c3947d8` | Urutan visual navigasi sesuai urutan fokus. Tombol tambah barang mengikuti lebar label | 80 | 252 |
| `607af96` | Kontras teks sekunder ditingkatkan | 80 | 252 |

## Pemeriksaan peramban

Chromium melalui Playwright. Pemeriksaan menggunakan data seed lokal dan sesi mahasiswa yang disiapkan melalui harness pengujian GET di loopback. Bukti ini memeriksa UI setelah masuk. Login OIDC dan pengiriman form dicakup oleh suite otomatis.

**Catatan bukti:** tangkapan layar tidak diambil melalui login OIDC penuh. Sesi disiapkan di loopback, sehingga yang dibuktikan adalah tampilan setelah masuk, bukan alur masuk itu sendiri.

- Katalog, detail dengan kalender, pengajuan, dan form listing muat tanpa gulir horizontal pada 390, 768, dan 1440 px. Sebelum perubahan, form listing pada viewport 390 px melebar sampai 399 px.
- Tinggi tautan paginasi meningkat dari 17 px menjadi 44 px pada ketiga lebar. Tautan sebelumnya dan berikutnya membawa kembali ke halaman yang benar. Halaman aktif memiliki `aria-current="page"`.
- Pada ketiga lebar, fokus terlihat dan mengikuti urutan SewaKampus, Katalog, Barang saya, Pengajuan, Tambah barang, Keluar.
- Pada ketiga lebar, petunjuk unggah terbaca sebagai deskripsi input. Pratinjau tampil saat foto dipilih atau diganti dan tersembunyi saat pilihan dihapus.
- Rasio kontras teks sekunder pada latar placeholder foto meningkat dari 4,33:1 menjadi 4,96:1.

### Screenshot sebelum dan sesudah

| Layar | 390 px | 768 px | 1440 px |
|---|---|---|---|
+| Katalog | [Sebelum](screenshots/P15-polish-before-katalog-390.png) · [Sesudah](screenshots/P15-polish-after-katalog-390.png) | [Sebelum](screenshots/P15-polish-before-katalog-768.png) · [Sesudah](screenshots/P15-polish-after-katalog-768.png) | [Sebelum](screenshots/P15-polish-before-katalog-1440.png) · [Sesudah](screenshots/P15-polish-after-katalog-1440.png) |
| Detail dan kalender | [Sebelum](screenshots/P15-polish-before-detail-390.png) · [Sesudah](screenshots/P15-polish-after-detail-390.png) | [Sebelum](screenshots/P15-polish-before-detail-768.png) · [Sesudah](screenshots/P15-polish-after-detail-768.png) | [Sebelum](screenshots/P15-polish-before-detail-1440.png) · [Sesudah](screenshots/P15-polish-after-detail-1440.png) |
| Pengajuan | [Sebelum](screenshots/P15-polish-before-pengajuan-390.png) · [Sesudah](screenshots/P15-polish-after-pengajuan-390.png) | [Sebelum](screenshots/P15-polish-before-pengajuan-768.png) · [Sesudah](screenshots/P15-polish-after-pengajuan-768.png) | [Sebelum](screenshots/P15-polish-before-pengajuan-1440.png) · [Sesudah](screenshots/P15-polish-after-pengajuan-1440.png) |
| Form listing | [Sebelum](screenshots/P15-polish-before-listing-390.png) · [Sesudah](screenshots/P15-polish-after-listing-390.png) | [Sebelum](screenshots/P15-polish-before-listing-768.png) · [Sesudah](screenshots/P15-polish-after-listing-768.png) | [Sebelum](screenshots/P15-polish-before-listing-1440.png) · [Sesudah](screenshots/P15-polish-after-listing-1440.png) |

Format PHP ditangani melalui branch terpisah. Gate 2 dan Gate 3 belum dinilai. Jadwal UAT masih terbuka.
