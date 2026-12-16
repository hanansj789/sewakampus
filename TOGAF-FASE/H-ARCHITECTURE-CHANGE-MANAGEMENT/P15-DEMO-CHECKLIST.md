**Status:** Ada. Checklist dan skrip demo 10 menit untuk presentasi akhir. Disusun 14 Desember 2026. Bukan penilaian gate.

# P15 — Checklist Demo 10 Menit

Dipakai H-30 menit sebelum tampil dan saat presentasi. Angka dan klaim mengikuti `P13-STATUS.md`; jangan menambah klaim di luar itu.

## 1. H-30 menit

| # | Langkah | Perintah / lokasi | Tanda berhasil |
|---|---|---|---|
| 1 | Nyalakan MySQL | `C:/Users/ASUS/tools/mysql8`, port 3311 | `mysqladmin ping` atau aplikasi bisa membuka katalog |
| 2 | Nyalakan Keycloak | `kc.sh start-dev --http-port=8080 --hostname=<URL tunnel KC>` | well-known `200` |
| 3 | Nyalakan Laravel | `php artisan serve --host=127.0.0.1 --port=8000` | `/login` `200` |
| 4 | Nyalakan tunnel aplikasi | `cloudflared tunnel --url http://127.0.0.1:8000` | URL `trycloudflare` baru |
| 5 | Nyalakan tunnel Keycloak | `cloudflared tunnel --url http://127.0.0.1:8080` | URL `trycloudflare` baru |
| 6 | Selaraskan `.env` | `APP_URL`, `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REDIRECT_URI` | `php artisan config:clear` |
| 7 | Selaraskan client Keycloak | redirect URI + post-logout lewat Admin API | login berhasil |
| 8 | Uji login | akun demo, bukan akun UAT | mendarat di `/student/dashboard` |
| 9 | Uji cari katalog | `?q=kursi+lipat` | 1 hasil, bukan halaman kosong |
| 10 | Siapkan tab | katalog, detail, pengajuan, dashboard | tidak perlu mengetik URL saat tampil |

Catatan: URL tunnel berubah setiap `cloudflared` dijalankan ulang. Jangan mencetak URL lama di slide tanpa dicek ulang.

## 2. Skrip 10 menit

| Menit | Layar | Yang dilakukan | Yang dikatakan |
|---|---|---|---|
| 0–1 | `/login` | Tunjukkan tombol masuk kampus | "Login memakai akun kampus lewat Keycloak; aplikasi tidak menyimpan kata sandi." |
| 1–3 | `/items` | Cari "proyektor", saring kategori, urutkan harga | "Katalog bisa dicari seluruh data, bukan hanya halaman yang tampil." |
| 3–5 | detail barang | Tunjukkan kalender, tanggal terisi, panel harga | "Penyewa melihat ketersediaan sebelum mengajukan." |
| 5–6 | form pengajuan | Pilih rentang, kirim | "Pengajuan masuk ke pemilik; status berubah berurutan." |
| 6–7 | `/bookings` | Setujui atau tolak satu pengajuan | "Pemilik memutuskan; alasan penolakan terlihat oleh penyewa." |
| 7–8 | serah terima | Unggah foto OUT | "Foto kondisi wajib, tersimpan di disk privat." |
| 8–9 | dashboard | Tunjukkan KPI dan pengajuan terbaru | "Angka diambil dari data nyata, bukan angka contoh." |
| 9–10 | dashboard admin | Tunjukkan ringkasan | "Admin memantau platform dari layar yang sama." |

Sisakan 3–5 menit untuk tanya jawab. Jangan menambah fitur di luar lima Must.

## 3. Jebakan dan jawaban

| Jebakan | Jawaban jujur |
|---|---|
| "KTM-nya di mana?" | "Verifikasi KTM masuk kategori Should, belum dibangun. Saat ini akun diverifikasi lewat admin platform." |
| "Fotonya banyak kosong" | "Katalog memakai gambar demo berlisensi bebas, bukan foto asli barang. Unggahan nyata lewat form berjalan dan tersimpan." |
| "UAT-nya kapan?" | "UAT asinkron 13 Desember 2026, 3 peserta, SUS rata-rata 75,83. Metodenya unmoderated, bukan tatap muka." |
| "Ini sudah production?" | "Belum. Ini staging sementara lewat tunnel; batasnya tercatat di bukti staging." |
| "Kalau internet mati?" | "Demo lokal di `127.0.0.1:8000`; screenshot bukti tersedia di `docs/screenshots/after/`." |

## 4. Sebelum tampil

- Ganti kata sandi akun demo yang pernah tercetak di log otomasi.
- Pastikan laptop tidak sleep; matikan pembaruan otomatis.
- Simpan salinan `.env` staging supaya bisa dikembalikan.
- Foto demo: sumber dan lisensi di `07_Evidence/P15-Demo-Photo-Credits.md`; berkas hanya ada di disk privat laptop ini.
- Buka `07_Evidence/P15-Gate-3.md` untuk daftar butir yang belum selesai: latihan pitch dan peer review.
