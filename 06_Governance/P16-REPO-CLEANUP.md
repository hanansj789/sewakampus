**Status:** Ada. Catatan pembersihan repo, 13 Desember 2026; diperbarui 19 Desember 2026.

# P16 — Pembersihan Repo

**Tujuan:** repo hanya berisi artefak yang dinilai dosen dan bukti yang benar-benar dipakai. Dokumen kerja internal tidak dihapus, tetapi dipindah ke arsip lokal di luar repo.

**Arsip lokal:** `PROYEK/_ARSIP-SEWAKAMPUS/2026-12-13/` (tidak diserahkan ke dosen).

## 1. Dipindah dari root proyek ke arsip

| Berkas | Alasan |
|---|---|
| `HANDOFF-PROMPT-P13-P16.md` | prompt internal, sudah tidak dipakai |
| `PROMPT-SESSION-BARU.md` | prompt era P13 |
| `SESSION-PROMPTS.md` | prompt internal antar-session |
| `REPO-GAP-ANALYSIS.md` | analisis internal |
| `P15-UAT-BERKAS-SESI.md` | berkas sesi UAT lama (jadwal 6 Des) |
| `P15-UAT-SUS-SESI-20261206.xlsx` | salinan sesi lama; data final ada di spreadsheet dan `P15-UAT-SUS.md` |
| `P15-UAT-PELAKSANAAN.md` | berisi nama dan NIM peserta; tidak boleh ikut repo |
| `White Minimalist Business Model Canvas Brainstorm.png` | gambar kerja, bukan artefak final |

## 2. Dipindah dari repo ke arsip

| Berkas | Alasan |
|---|---|
| `06_Governance/P13-SESSION1-HANDOFF.md` | handoff internal |
| `06_Governance/P13-SESSION3-HANDOFF.md` | handoff internal |
| `06_Governance/P13-SESSION-PR14-AUTH-HANDOFF.md` | handoff internal |
| `06_Governance/HANDOFF-UI-CODE-POLISH.md` | instruksi kerja internal |
| `06_Governance/P14-PLAN.md` | rencana kerja internal |
| `06_Governance/P14-WORKFLOW.md` | alur kerja internal |
| `06_Governance/P13-ASSET-MAP.md` | peta aset internal; audit tetap disimpan |
| `docs/superpowers/` | catatan perencanaan alat, bukan artefak proyek |

## 3. Dihapus (hanya berkas sementara)

| Berkas | Alasan |
|---|---|
| `oauth.png`, `movepick*.png` | tangkapan layar sementara saat menyiapkan form |
| `nul` | artefak Windows |
| `.playwright-mcp/` | cache alat |
| `.worktrees/` | worktree kosong |

Tidak ada berkas bukti, kode, atau dokumen yang dihapus di luar daftar ini.

## 4. Yang dipertahankan

- `00_Vision` sampai `09_Pitch`: struktur wajib laporan TOGAF.
- `06_Governance`: ADR, CR log, charter, DoD, gate checklist, traceability, audit, gap decisions.
- `07_Evidence`: run log, UAT, SUS, restore, staging, screenshot (51 berkas) untuk lampiran.
- `08_Source`: kode dan DDL tanpa `vendor/` dan `node_modules/` (keduanya memang tidak dilacak).
- `P13-STATUS.md`, `P13-DELIVERABLE-MATRIX.md`, `DECISIONS.md`, `AGENTS.md`: dokumen keadaan dan aturan, tetap di root.

## 5. Yang sengaja tidak disentuh

- `LAPORAN/`, `LAPORAN/VERSI/`, `ARSIP/`: dilarang diubah menurut `AGENTS.md`.
- `DECK-P13`, `DECK-P13-DOD`, `DECK-P14`, `DOKUMEN-P13`: arsip presentasi lama; di luar repo dan tidak diserahkan sebagai repo P16.
- `Tanda Tangan Kelompok/`: bukti tanda tangan charter.

## 6. Aturan setelah ini

1. Dokumen kerja baru diberi awalan tanggal dan ditaruh di arsip lokal bila sudah selesai.
2. Jangan menaruh nama, NIM, kata sandi, atau `.env` di repo.
3. Bukti baru harus punya tanggal dan bisa dibuka; path target bukan bukti.
4. Sebelum menyerahkan repo, jalankan `git status` dan pastikan tidak ada berkas sementara.

## 7. Pembersihan akhir repo — 19 Desember 2026

- `README.md` diperbarui ke status final P16: hasil lima Must, angka UAT/SUS, tiga umpan balik Demo Day, tautan berkas final, struktur repo, stack aktual vs target, dan batas risiko.
- `CONTRIBUTING.md` diperbarui: PR masuk ke `main`, branch kerja dihapus setelah merge, dan fase GitHub dinyatakan sudah berjalan.
- `CODEOWNERS` diisi akun kontributor terverifikasi: `hanansj789`, `fharellspv006`, `fazalshj622-del`, `mahesa778`.
- `08_Source/README.md` dan `08_Source/docs/panduan-pengguna.md` diperbarui dari catatan scaffold P14 ke status aplikasi P16.
- Dihapus karena basi/duplikat: `09_Pitch/P15-Dry-Run-Pitch.md` (naskah dry-run 10 slide sebelum deck final 11 slide), `08_Source/docs/PROGRAMMER-HANDOFF.md` (handoff internal scaffold P14), serta `.gitkeep` pada folder yang sudah berisi.
- Pull Request #137 (`TOGAF-FASE/`, salinan 67 berkas yang tidak dirujuk laporan final) ditutup; branch sementara yang sudah merge dibersihkan. Branch tetap `main` dan `dev` dipertahankan.
- Tidak ada artefak bukti, kode, atau berkas final laporan yang dihapus pada pembersihan ini.
