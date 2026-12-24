**Status:** Ada. Ringkasan model biaya dan manfaat bagi mitra, disusun 24 Desember 2026 dari `P15-TCO.md`, `01_Business/P16-Business-Model.md`, `07_Evidence/P15-UAT-SUS.md`, dan `05_Opportunities/P15-Roadmap-Migration.md`. Bukan validasi pasar dan bukan angka pendapatan nyata.

# P15 — Model Biaya dan Manfaat bagi Mitra

Dokumen ini melengkapi bagian "model biaya & manfaat bagi mitra" pada job P15. Semua angka berasal dari dokumen yang sudah ada; asumsi ditandai, bukan diklaim sebagai hasil transaksi.

## 1. Siapa mitra dan apa kebutuhannya

| Pihak | Kebutuhan | Nilai yang ditawarkan | Status bukti |
|---|---|---|---|
| Mahasiswa penyewa | Barang harian dengan harga jelas dan dekat | Katalog, kalender ketersediaan, pengajuan tanpa chat, riwayat transaksi | Alur lima Must diuji di UAT; UAT 3 pengguna proksi |
| Mahasiswa pemilik | Barang menganggur lebih terpakai dan aman | Listing, persetujuan, foto kondisi OUT/RETURN, rating | Alur lima Must diuji di UAT; UAT 3 pengguna proksi |
| Kampus/pengelola | Aktivitas mahasiswa dan risiko yang terkelola | Data agregat, rencana verifikasi KTM, aturan sengketa | Belum dibangun; hanya rencana di roadmap |

Mitra UAT pada P15 adalah **tiga pengguna proksi mahasiswa di luar tim**, bukan mitra institusi. Hasil UAT mengukur kegunaan alur, bukan kemauan membayar atau likuiditas pasar.

## 2. Biaya bagi mitra

| Komponen | Nilai | Sumber/catatan |
|---|---|---|
| Biaya pengguna pada pilot | Rp0 | Rencana model bisnis P16: fase awal tanpa biaya agar likuiditas terbentuk |
| Komisi transaksi | Rencana 8–10% dari nilai sewa, dipilih pada model bisnis P16 | Belum dipungut; belum ada payment gateway |
| Deposit | Bukan pendapatan; dikembalikan sebagai jaminan | Model bisnis P16 §5 |
| Biaya infrastruktur pengelola | TCO 12 bulan: Rp0,94 juta (Oracle), Rp5,81 juta (Biznet Gio), Rp7,91 juta (Hetzner) | `04_Technology/P15-TCO.md`; enam komponen biaya masih asumsi/belum diverifikasi |
| Biaya tenaga kerja tim | Tidak dihitung | TCO §8 |

Untuk pilot satu kampus, skenario biaya yang direkomendasikan di TCO adalah **Biznet Gio (Rp5,81 juta/12 bulan)** dengan catatan harga tambahan SSD dan backup offsite masih perlu dikonfirmasi. VM Azure yang dipakai saat ini memakai kredit Azure for Students; angka tagihannya ada di portal Azure, bukan di dokumen ini.

## 3. Manfaat yang ditargetkan

| Pihak | Manfaat | Ukuran keberhasilan yang direncanakan |
|---|---|---|
| Penyewa | Barang lebih mudah ditemukan dan dipinjam daripada menunggu chat | Alur katalog → kalender → pengajuan dapat diselesaikan; SUS diuji 75,83 pada 3 peserta |
| Pemilik | Barang menganggur dapat disewakan dengan bukti kondisi | Listing, persetujuan, foto OUT/RETURN, rating tersedia di aplikasi |
| Kampus | Aktivitas mahasiswa terdokumentasi dan risiko berkurang | Rencana verifikasi KTM, retensi data, dan sengketa; belum dibangun |
| Pengelola | Model komisi selaras dengan transaksi yang selesai | Take rate 8–10%; belum ada pendapatan aktual |

## 4. Hubungan biaya–manfaat (ringkas)

Model bisnis P16 memakai contoh transaksi proyektor Rp270.000 untuk tiga hari (deposit Rp45.000, bukan pendapatan):

- Komisi 10% = Rp27.000.
- Asumsi biaya pembayaran 2,9% + Rp2.000 ≈ Rp9.800; asumsi dukungan/moderasi Rp5.000.
- Kontribusi kotor per transaksi ≈ Rp12.200 sebelum biaya tetap.
- Dengan biaya tetap Rp5.805.800/tahun, titik impas sekitar 476 transaksi/tahun atau 40 transaksi/bulan pada kontribusi tersebut (sekitar 18 transaksi/bulan bila memakai pendapatan kotor Rp27.000).

Angka di atas adalah **contoh dengan asumsi** dari `P16-Business-Model.md`, bukan capaian. Bila komisi diturunkan ke 8%, kontribusi turun sekitar Rp6.800 dan titik impas naik menjadi sekitar 854 transaksi/tahun.

## 5. Risiko dan batas klaim

- Belum ada pendapatan nyata, mitra kampus, atau bukti kemauan membayar.
- UAT 3 pengguna proksi tidak membuktikan permintaan pasar maupun likuiditas dua sisi.
- Verifikasi KTM, sengketa, payment gateway, dan deposit nyata belum dibangun.
- Enam komponen biaya pada TCO belum diverifikasi dengan penawaran resmi.
- Model biaya dan manfaat ini adalah kerangka perencanaan; keputusan model bisnis tetap di pemilik proyek.
