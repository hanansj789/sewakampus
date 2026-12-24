**Status:** Ada. Checklist dan skrip demo 10 menit untuk presentasi akhir. Disusun 14 Desember 2026; diperbarui 20–24 Desember 2026 untuk lingkungan Azure VM. Bukan penilaian gate.

# P15 — Checklist Demo 10 Menit

Dipakai H-30 menit sebelum tampil dan saat presentasi. Sejak **20 Desember 2026** demo berjalan di VM Azure `vm-sewakampus`; langkah laptop lama dipertahankan sebagai arsip di `07_Evidence/P15-Staging-Restart.md`. Angka dan klaim mengikuti `P13-STATUS.md`; jangan menambah klaim di luar itu.

## 1. H-30 menit (lingkungan Azure VM)

| # | Langkah | Perintah / lokasi | Tanda berhasil |
|---|---|---|---|
| 1 | Pastikan VM menyala | Azure Portal → `vm-sewakampus` (resource group `rg-sewakampus-prod`) | Power state `Running` |
| 2 | Cek lima service | SSH ke VM lalu `systemctl is-active mysql nginx php8.4-fpm keycloak cloudflared-sewakampus` | semua `active` |
| 3 | Cek endpoint aplikasi | `curl -s -o /dev/null -w '%{http_code}' https://app.sewakampus.tech/login` | `200` |
| 4 | Cek discovery Keycloak | `curl -s -o /dev/null -w '%{http_code}' https://auth.sewakampus.tech/realms/sewakampus/.well-known/openid-configuration` | `200` |
| 5 | Cek redirect OIDC | `curl -s -D - -o /dev/null https://app.sewakampus.tech/auth/keycloak/redirect \| grep -i '^location:'` | `302` ke `auth.sewakampus.tech` |
| 6 | Uji login | akun demo, bukan akun UAT | mendarat di `/student/dashboard` |
| 7 | Uji cari katalog | `?q=kursi+lipat` | 1 hasil, bukan halaman kosong |
| 8 | Siapkan tab | katalog, detail, pengajuan, dashboard | tidak perlu mengetik URL saat tampil |

Catatan: domain tetap `app.sewakampus.tech` dan `auth.sewakampus.tech`; tidak ada lagi URL `trycloudflare` acak. Jika service mati, periksa `journalctl -u <service>` di VM. Jangan men-deallocate VM saat demo.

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
| "Ini sudah production?" | "Belum. Ini staging/demo di satu VM Azure, tidak lagi bergantung laptop; batasnya tercatat di `04_Technology/P16-Azure-Deployment.md`." |
| "Kalau VM mati?" | "Layanan berjalan lewat systemd dan otomatis start setelah reboot; jika VM di-deallocate, nyalakan lagi dari Azure Portal." |
| "Kalau internet mati?" | "Siapkan hotspot cadangan; screenshot bukti tersedia di `docs/screenshots/`." |

## 4. Sebelum tampil

- Ganti kata sandi akun demo yang pernah tercetak di log otomasi.
- Pastikan VM tidak di-deallocate dan kelima service aktif.
- Simpan salinan `.env` produksi di luar repo sebagai cadangan.
- Foto demo: sumber dan lisensi di `07_Evidence/P15-Demo-Photo-Credits.md`; berkas ada di disk privat VM Azure.
- Buka `07_Evidence/P15-Gate-3.md` untuk daftar butir historis yang belum selesai; untuk status deployment terkini lihat `04_Technology/P16-Azure-Deployment.md`.
