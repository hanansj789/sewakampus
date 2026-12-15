**Status:** Ada. Catatan ERD final P16, 13 Desember 2026. Menggantikan ERD lama untuk keperluan laporan dan presentasi.

# P16 — ERD Final dan Rekonsiliasi Skema

**Gambar:** `02_Data/P16-ERD-Final.png` (satu gambar, seluruh entitas dan relasi).
**Sumber:** database MySQL 8.0.43 `sewakampus` yang dipakai deployment demo, diperiksa 13 Desember 2026 lewat `information_schema`.

## 1. Angka aktual

| Objek | Jumlah |
|---|---|
| Tabel | 14 |
| Kolom | 151 |
| Foreign key | 22 |
| View | 2 (`v_item_rating`, `v_booking_status_summary`) |

Angka ini cocok dengan `08_Source/database/sql/001_init.sql`: 14 `CREATE TABLE`, 22 `FOREIGN KEY`, dan satu view; view kedua ada di `003_procedures.sql`. Jadi ERD, DDL, dan database yang dipakai demo konsisten.

## 2. Selisih dengan ERD lama

ERD lama (`P13-ERD.drawio`/.png) menyebut **14 entitas dan 17 relasi**. Pemeriksaan `information_schema` menemukan **22 foreign key**. ERD final memakai 22 relasi tersebut. Relasi yang sebelumnya tidak tergambar antara lain:

- `student_verifications.reviewed_by → users.id`
- `disputes.opened_by → users.id`
- `disputes.against_user_id → users.id`
- `disputes.resolved_by → users.id`
- `notifications.user_id → users.id`
- `audit_logs.actor_id → users.id`

Semua relasi itu sudah ada di DDL, tetapi tidak semuanya masuk gambar lama. Itu sumber selisih 17 vs 22.

## 3. Daftar entitas

| Tabel | Peran | Foreign key keluar |
|---|---|---|
| `users` | Akun, role, status | — |
| `student_verifications` | Verifikasi KTM | `user_id`, `reviewed_by` |
| `item_categories` | Kategori barang | — |
| `items` | Listing barang | `owner_id`, `category_id` |
| `item_photos` | Foto listing | `item_id` |
| `item_availabilities` | Blokir tanggal oleh pemilik | `item_id` |
| `bookings` | Pengajuan dan status sewa | `item_id`, `renter_id`, `owner_id` |
| `booking_status_histories` | Riwayat transisi status | `booking_id`, `changed_by` |
| `handovers` | Serah terima OUT/RETURN + foto | `booking_id` |
| `deposits` | Deposit simulasi | `booking_id` |
| `disputes` | Sengketa kondisi | `booking_id`, `opened_by`, `against_user_id`, `resolved_by` |
| `reviews` | Rating dan ulasan | `booking_id`, `reviewer_id`, `reviewee_id` |
| `notifications` | Catatan notifikasi | `user_id` |
| `audit_logs` | Jejak audit | `actor_id` |

## 4. Catatan gambar

- `PK` = primary key, `FK` = foreign key; garis = relasi 1..N.
- Dua view tidak digambar karena bukan tabel dan tidak punya foreign key.
- Tipe kolom ditulis apa adanya dari database (mis. `bigint unsigned`, `varchar(150)`), bukan disederhanakan.
- Gambar dibuat dari skema aktual, bukan dari gambar lama. Bila skema berubah, gambar harus dibuat ulang dan selisihnya dicatat.

## 5. Cara memeriksa ulang

```sql
SELECT TABLE_NAME, COLUMN_NAME, REFERENCED_TABLE_NAME, REFERENCED_COLUMN_NAME
FROM information_schema.KEY_COLUMN_USAGE
WHERE TABLE_SCHEMA = 'sewakampus' AND REFERENCED_TABLE_NAME IS NOT NULL
ORDER BY TABLE_NAME, COLUMN_NAME;
```

Hasil yang benar: 22 baris. Jika berbeda, ERD dan laporan harus diperbarui.

## 6. Audit terhadap database aktual (16 Desember 2026)

- Dicek langsung ke MySQL `sewakampus` (port 3311) lewat `information_schema`: 14 tabel, 2 view (`v_item_rating`, `v_booking_status_summary`), 22 foreign key, 151 kolom.
- Nama tabel, urutan kolom, primary key (semua `id bigint unsigned`), dan daftar foreign key cocok dengan `001_init.sql`.
- ERD digambar dari tipe kolom aktual database (termasuk `unsigned` pada 41 kolom dan `tinyint(1)` untuk dua kolom boolean yang di DDL ditulis `BOOLEAN`).
- Selisih tidak ditemukan setelah penyesuaian tipe tampilan tersebut.
