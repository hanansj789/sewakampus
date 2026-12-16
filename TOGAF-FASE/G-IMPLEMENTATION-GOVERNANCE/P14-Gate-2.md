**Status:** Ada. Paket bukti Gate 2, disusun 27 November 2026, diperbarui 1 Desember 2026. Belum dinilai dosen.

# P14 — Paket Gate 2 Build Review

**Pemilik:** Hanan Rizqullah (CEO/PO, QA P14)
**Dasar:** `Skenario_Project ASP R001.txt` hlm. 27.

## 1. Lima butir resmi Gate 2

| # | Butir | Status | Bukti | Yang kurang |
|---|---|---|---|---|
| 1 | Demo langsung 2 fitur Must end-to-end dengan database nyata | **Siap** | `07_Evidence/P14-M1-Run.md`, `07_Evidence/P14-M2-Run.md`, staging hidup | demo dijalankan saat gate |
| 2 | ADR tech stack tertulis dan disetujui CEO | **Selesai** | `06_Governance/ADR-001-tech-stack.md` bagian Status | — |
| 3 | Topologi + deployment diagram final; versi awal ter-deploy ke staging | **Selesai** | `04_Technology/P14-Deployment-Final.md`, `07_Evidence/P14-Staging-Deploy.md`, `07_Evidence/P15-Staging-Restart.md` | staging bergantung laptop hidup; URL berganti setiap restart |
| 4 | Change Request dari Kartu Kejutan terdokumentasi dengan keputusan | **Ditunda** (SK-030) | `06_Governance/P14-Kartu-Kejutan-Worksheet.md` | pemilik memutuskan melewati CR Kartu Kejutan; butir ini tetap kosong dan tidak diklaim selesai |
| 5 | Tidak ada anggota dengan nol kontribusi di repo atau artefak | **Selesai** | commit per akun; PR Hanan #16–#34, Fazha #20–#30, Mahesa #33, Fharel #36, #51, #70, #72 | — |

## 2. Bukti demo dua Must

| Must | Fitur | Bukti otomatis | Bukti manual |
|---|---|---|---|
| M1 | Listing barang | 13 tes `ItemListingTest` | katalog + form + foto di staging |
| M2 | Kalender ketersediaan | 10 tes `ItemAvailabilityTest` | kalender Desember 2026 di staging |

Total suite per 1 Desember 2026: **80 lulus, 252 assertion**.

## 3. Naskah demo

Ada di `06_Governance/P14-Demo-Script.md`, lima menit, termasuk rencana cadangan bila tunnel mati.

## 4. Kontribusi per anggota

| Anggota | Bukti kontribusi | Status |
|---|---|---|
| Hanan | 31 commit, PR #16–#34, ADR, paket gate | cukup |
| Fazha | 9 commit, PR #20, #22, #26, #28, #30 | cukup |
| Mahesa | 3 commit, PR #33, IP plan, staging, security checklist | cukup |
| Fharel | PR #36 (bukti 15 kasus black-box), #51 (panduan pengguna), #67 (polish UI), #70 (tema login), #72 (bukti staging) | cukup |

Rencana penutup: Fharel menjalankan 15 kasus black-box, membandingkan tampilan dengan prototipe, lalu membuka PR atas namanya. **Selesai**: PR #36, #51, #67, #70, dan #72 sudah merged, sehingga butir 5 tertutup.

## 5. Yang harus dilakukan sebelum gate

1. ~~Fharel membuka PR hasil uji 15 kasus~~ — selesai (PR #36, #51).
2. ~~Kartu Kejutan menjadi CR resmi~~ — ditunda atas keputusan pemilik 1 Desember 2026 (SK-030). Butir 4 Gate 2 tidak diklaim selesai.
3. Menyalakan staging 30 menit sebelum sesi dan memeriksa `/login` serta login Keycloak. Alamat terakhir dan langkahnya ada di `07_Evidence/P15-Staging-Restart.md`.
4. Menyiapkan cadangan: tangkapan layar dan server lokal bila internet bermasalah.

## 6. Setelah gate

- Perbaiki temuan dosen, catat di `P13-GAP-DECISIONS.md` bila mengubah keputusan.
- Sisa PR sebelum P15 sudah ditutup: prosedur transaksi + backup, TCO, gap analysis, dan perangkat UAT. Yang masih terbuka hanya jadwal UAT.
