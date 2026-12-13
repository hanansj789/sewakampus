**Status:** Ada. Model bisnis versi P16, 13 Desember 2026. Sebagian angka adalah asumsi yang dinyatakan; bukan hasil pendapatan nyata.

# P16 — Model Bisnis dan Konsep yang Dapat Dipertahankan

**Pemilik:** Hanan Rizqullah (CEO/PO).
**Dasar:** `01_Business/P13-BMC.drawio`, `01_Business/P13-Use-Cases.md`, `00_Vision/P13-Vision-v1.0.md`, `04_Technology/P15-TCO.md`, `07_Evidence/P15-UAT-SUS.md`.

## 1. Ringkasan

SewaKampus adalah marketplace penyewaan barang antar-mahasiswa dalam satu kampus. Nilainya bukan pada teknologinya, tetapi pada **kepercayaan dan kepadatan jaringan**: penyewa dan pemilik berada di kampus yang sama, barang bisa diserahkan di titik yang jelas, dan kondisi barang tercatat dengan foto.

Model bisnis yang dipertahankan: **komisi per transaksi yang diselesaikan**, dengan fase awal tanpa biaya untuk pengguna agar likuiditas terbentuk. Pendapatan lain (featured listing, lisensi kampus) menyusul setelah ada volume.

## 2. Masalah dan bukti

Mahasiswa butuh kamera, proyektor, tenda, atau alat lab untuk beberapa hari. Membeli mahal; meminjam tidak selalu ada. Transaksi sekarang terjadi di grup WhatsApp: tidak ada katalog, harga tidak jelas, dan tidak ada catatan kondisi.

Bukti dari UAT (3 peserta, 13 Desember 2026):

- Alur listing, kalender, pengajuan, serah terima, dan rating bisa diselesaikan.
- SUS rata-rata 75,83 (P1 72,5; P2 65; P3 90).
- Temuan: urutan serah terima dua pihak tidak jelas, alasan penolakan tidak tampil, rincian sewa/deposit tercampur, kalender belum bisa diklik.

Yang **belum** dibuktikan: kemauan membayar, jumlah transaksi berulang, dan likuiditas dua sisi. UAT menguji kegunaan, bukan permintaan pasar.

## 3. Segmen dan nilai

| Segmen | Kebutuhan | Nilai yang ditawarkan | Bukti/status |
|---|---|---|---|
| Penyewa mahasiswa | Barang harian, harga jelas, dekat | Katalog + kalender + pengajuan tanpa chat | Alur UAT lulus |
| Pemilik mahasiswa | Barang menganggur, aman | Listing + persetujuan + foto kondisi + rating | Alur UAT lulus |
| Kampus | Aktivitas mahasiswa, risiko | Data agregat, verifikasi KTM, kepatuhan | Belum dibangun |
| Penyedia pembayaran | Volume transaksi | Fee per transaksi | Belum diintegrasikan |

## 4. Business Model Canvas (versi P16)

| Blok | Isi |
|---|---|
| Customer segments | Mahasiswa penyewa; mahasiswa pemilik; pengelola kampus |
| Value proposition | Sewa mudah dan tepercaya di kampus; kondisi barang tercatat; harga transparan |
| Channels | Web responsif; grup WhatsApp kampus; poster/QR di fakultas |
| Customer relationships | Self-service; dukungan chat terbatas; rating dua arah |
| Revenue streams | Komisi transaksi (utama); featured listing; lisensi kampus |
| Key resources | Listing dan riwayat transaksi; data rating; protokol serah terima |
| Key activities | Akuisisi listing; moderasi; penyelesaian sengketa; dukungan |
| Key partners | Kampus/BEM; penyedia pembayaran; layanan logistik titik serah terima |
| Cost structure | Hosting, domain, backup, payment fee, dukungan, moderasi |

## 5. Model pendapatan

| Opsi | Cara | Kelebihan | Risiko | Keputusan |
|---|---|---|---|---|
| Komisi transaksi | 8–10% dari nilai sewa | Selaras dengan nilai; mudah dijelaskan | Butuh volume | **Dipilih** |
| Langganan pemilik | Rp15.000/bulan | Pendapatan berulang | Menghambat listing awal | Ditunda |
| Featured listing | Rp10.000/7 hari | Murah untuk pemilik | Bisa mengganggu keadilan katalog | Fase 2 |
| Lisensi kampus | Paket tahunan | Stabil | Butuh institusi | Fase 3 |

Asumsi komisi 10% dan tanpa biaya untuk pengguna pada pilot. Deposit **bukan pendapatan**; deposit dikembalikan dan hanya menjadi jaminan.

## 6. Unit economics (contoh, bukan hasil)

Contoh transaksi: proyektor Rp90.000/hari × 3 hari = Rp270.000; deposit Rp45.000.

| Komponen | Nilai | Catatan |
|---|---|---|
| Nilai sewa (GMV) | Rp270.000 | Dasar komisi |
| Komisi 10% | Rp27.000 | Pendapatan kotor |
| Biaya pembayaran | ±Rp9.800 | Asumsi 2,9% + Rp2.000; belum ada gateway |
| Dukungan/moderasi | ±Rp5.000 | Asumsi per transaksi |
| Kontribusi per transaksi | **±Rp12.200** | Sebelum biaya tetap |

Break-even dengan biaya tetap Rp5.805.800/tahun (skenario Biznet Gio):

- Pada kontribusi Rp12.200: ±476 transaksi/tahun, atau ±40/bulan.
- Pada pendapatan kotor Rp27.000: ±215 transaksi/tahun, atau ±18/bulan.

Dengan asumsi 300 pengguna aktif dan 100 listing, 40 transaksi/bulan berarti ±13% pengguna bertransaksi sebulan sekali. Itu target, bukan capaian.

Sensitivitas: komisi 8% menurunkan kontribusi menjadi ±Rp6.800; biaya tetap sama menaikkan break-even menjadi ±854 transaksi/tahun. Karena itu komisi 8% hanya masuk akal bila volume dua kali lipat.

## 7. Struktur biaya

| Komponen | Sifat | Sumber |
|---|---|---|
| VPS, domain, backup | Tetap | `P15-TCO.md` (Rp0,94–7,91 juta/tahun) |
| Payment fee | Variabel | Asumsi 2,9% + Rp2.000 |
| Dukungan dan moderasi | Variabel | Asumsi Rp5.000/transaksi |
| Pengembangan | Tetap, tim sendiri | Tidak dihitung sebagai gaji |
| Asuransi/kerusakan | Variabel | Belum dihitung; perlu data sengketa |

Enam komponen TCO masih asumsi. Jangan menyebut angka final sebelum ada penawaran penyedia.

## 8. Mengapa bisa dipertahankan

1. **Kepadatan kampus.** Dua sisi pasar berada di satu lokasi; biaya serah terima rendah dan kepercayaan lebih mudah dibangun.
2. **Riwayat transaksi dan rating.** Semakin lama dipakai, semakin sulit pengguna pindah karena reputasi dan riwayatnya tertinggal.
3. **Protokol kondisi barang.** Foto OUT/RETURN dan sengketa menurunkan risiko pemilik; ini operasi, bukan fitur yang mudah ditiru tanpa proses.
4. **Verifikasi kampus.** Bila terhubung KTM/SSO kampus, masuknya pesaing luar kampus lebih sulit. Ini belum dibangun dan harus dicatat sebagai rencana, bukan klaim.
5. **Bukan moat teknologi.** Aplikasi bisa ditiru; yang dipertahankan adalah jaringan, data, dan operasi.

## 9. Risiko dan mitigasi

| Risiko | Dampak | Mitigasi |
|---|---|---|
| Barang rusak/hilang | Kepercayaan turun | Foto kondisi, deposit, sengketa, rating |
| Chicken-and-egg | Katalog kosong | Mulai dari satu fakultas; rekrut pemilik dulu |
| Penyalahgunaan akun | Risiko kampus | Verifikasi KTM, MFA admin, rate limit |
| Data pribadi (NIM/KTM) | Kepatuhan | Minimalkan data, masking, retensi |
| Ketergantungan satu orang | Operasi macet | Dokumentasi dan rotasi peran |
| Kompetisi luar kampus | Pangsa turun | Fokus kepadatan dan kepercayaan lokal |
| Musiman (awal semester) | Volume naik-turun | Promo listing, kategori alat lab |

## 10. Roadmap 12 bulan

| Fase | Fokus | Ukuran keluar |
|---|---|---|
| 0–3 bulan | Pilot satu fakultas; gratis | 100 listing, 40 transaksi/bulan |
| 3–6 bulan | Komisi 10%; perbaikan alur dari UAT | Take rate stabil; sengketa <2% |
| 6–12 bulan | Fitur featured; lisensi kampus | Pendapatan berulang pertama |
| >12 bulan | Multi-kampus | Biaya akuisisi turun |

## 11. KPI

| KPI | Target | Cara ukur |
|---|---|---|
| Kelengkapan listing | 90% | Listing dengan foto, harga, titik serah terima |
| Persetujuan ≤24 jam | 80% | Waktu pengajuan → keputusan |
| Transaksi dengan foto + rating | 90% | Data handover dan review |
| GMV bulanan | Target awal Rp5 juta | Jumlah transaksi selesai |
| Take rate | 8–10% | Pendapatan komisi / GMV |
| Repeat rate | 30% dalam 3 bulan | Pengguna dengan ≥2 transaksi |
| Dispute rate | <2% | Sengketa / transaksi |

## 12. Yang tidak diklaim

- Belum ada pendapatan, mitra kampus, atau pengguna selain peserta UAT.
- Angka unit economics adalah contoh dengan asumsi yang dinyatakan.
- Verifikasi KTM, sengketa, dan layar admin belum dibangun.
- UAT 3 peserta tidak membuktikan permintaan pasar.

## 13. Sumber

- `01_Business/P13-BMC.drawio`, `00_Vision/P13-Vision-v1.0.md`
- `04_Technology/P15-TCO.md`
- `07_Evidence/P15-UAT-SUS.md`
- `05_Opportunities/P15-Roadmap-Migration.md`
