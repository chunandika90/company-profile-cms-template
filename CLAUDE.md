# Template website company profile + CMS

Website company profile dan CMS-nya dalam PHP 8.3 tanpa framework, MariaDB, dan Vite + React untuk dasbor CMS. Target hosting: cPanel shared hosting tanpa SSH dan tanpa Node.

Baca `CLAUDE-BRAIN.md` sebelum kerja: cara kerja owner, aturan anti-slop, pola web, dan resep animasi/3D yang dipakai di sini.

## Aturan repo

- Balas owner dalam bahasa Indonesia santai, pendek, hasil dulu.
- UI baru atau yang dirapikan selalu lewat skill `unslop-ui` (ada di `.claude/skills/`).
- Gerak dan 3D tanpa library: WebGL mentah, SVG yang dihitung di PHP, CSS 3D. Tiap animasi berhenti saat elemennya tidak terlihat dan diam dengan `prefers-reduced-motion`. Resepnya di `CLAUDE-BRAIN.md` bagian 5.
- Semua isi tetap terbaca tanpa JavaScript. JS hanya menambah kelas `is-live` / `is-on` / `is-open`.
- Isi yang bisa diubah dari CMS didaftarkan di `web/shared/content.php` (`CONTENT_SCHEMA`), lengkap dengan default.
- Jangan membaca atau menyalin `.env`, `.deploy-secrets` dan `web/shared/config.php`.
- Commit di branch sendiri. Push, PR dan deploy hanya setelah owner bilang ya.

## Struktur

| Path | Isi |
|---|---|
| `web/website/` | Website publik (docroot). `views/partials/office.php` = kantor garis isometrik, `assets/js/motion.js` = logo 3D WebGL + panel layanan |
| `web/cms/` | CMS (docroot terpisah): login, dasbor, form isi website, `GET /api/dashboard` |
| `web/shared/` | Config, DB, auth, isi (`content.php`) |
| `web/frontend/` | Dasbor CMS Vite + React. Build ke `web/cms/assets/build/` dan ikut di-commit |
| `web/database/migrations/` | Migrasi SQL bernomor |
| `web/tools/` | `migrate.php`, `create_admin.php`, `dev.sh`, `deploy_cpanel.py`, `install_server.php` |
| `web/tests/` | `php tests/run.php [filter]` |

## Perintah (dari folder `web/`)

```bash
cp shared/config.example.php shared/config.php   # sekali, lalu isi APP_SECRET dan user DB
php tools/migrate.php
php tools/create_admin.php email@perusahaan.co.id "Nama"
tools/dev.sh                                      # website :8080, CMS :8081
php tests/run.php                                 # butuh database cp_web_test
cd frontend && npm install && npm run build       # wajib setelah mengubah frontend/src
python3 tools/deploy_cpanel.py --dry-run          # cek isi paket deploy
```

Server lokal juga ada di `.claude/launch.json` (`website`, `cms`) supaya Claude bisa membukanya di panel browser dan mengecek hasilnya sendiri.

## Cek sebelum bilang selesai

- `php tests/run.php` lulus.
- Halaman yang diubah dibuka di browser, konsol tanpa error, interaksi dicoba seperti user.
- Kalau `frontend/src` berubah: `npm run build` dan hasil build ikut di-commit.
