# P15 — Tema masuk SewaKampus

30 November 2026. Halaman `/login` dan form Keycloak memakai wordmark Playfair Display, latar gading, panel putih selebar 30 rem, tombol gelap, dan fokus perunggu. Form Keycloak memakai templat bawaan realm.

Playwright Chromium memeriksa kedua layar pada 390, 768, dan 1440 px tanpa overflow horizontal. Di ketiga lebar, Enter pada tombol masuk membuka form Keycloak. Tab memindahkan fokus ke kata sandi dan tombol visibilitas. Spasi mengubah visibilitas, dan Keycloak menampilkan pesan saat kredensial uji ditolak.

Suite Laravel dengan PHP 8.4 dan MySQL port 3311 lulus 80 tes dengan 252 assertion.

| Layar | 390 px | 768 px | 1440 px |
|---|---|---|---|
| Laravel | [Sebelum](screenshots/P15-login-before-laravel-390.png) · [Sesudah](screenshots/P15-login-after-laravel-390.png) | [Sesudah](screenshots/P15-login-after-laravel-768.png) | [Sesudah](screenshots/P15-login-after-laravel-1440.png) |
| Keycloak | [Sebelum](screenshots/P15-login-before-keycloak-390.png) · [Sesudah](screenshots/P15-login-after-keycloak-390.png) | [Sesudah](screenshots/P15-login-after-keycloak-768.png) | [Sesudah](screenshots/P15-login-after-keycloak-1440.png) |

Pratinjau memakai salinan Keycloak lokal. Realm salinan memakai bahasa Inggris. Untuk menampilkan bahasa Indonesia di staging, pasang tema `sewakampus` dan atur locale default `id` sesuai [README](../08_Source/README.md).
