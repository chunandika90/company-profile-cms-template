# Company profile + CMS template

Titik awal untuk website company profile dengan CMS, untuk cPanel shared hosting tanpa SSH.

![Website dan CMS memakai gambar kantor yang sama: layanan 2 dibuka di website, kolom layanan 2 diedit di CMS, ruang 02 menyala di keduanya](docs/screenshots/website-cms.png)

## At a glance

- **What it is:** A starter for company profile websites with their CMS. The site and the CMS share one isometric office drawing: each room or part is one section of the site, so an editor sees where the text they are typing will appear.
- **Stack:** PHP 8.3 with PDO (no framework), MariaDB, raw WebGL and SVG computed in PHP (no JS libraries), a React 19 + Vite dashboard with a PHP fallback, deploy to cPanel over UAPI without SSH.
- **My role:** Built alone: design, code, tests and the deploy script.
- **How it was built:** with Claude Code (Anthropic's AI coding agent): I set the requirements, then reviewed, tested and shipped each change. The repo also carries the Claude Code setup used to build it (`CLAUDE.md`, `.claude/`, `CLAUDE-BRAIN.md`).
- **Tests:** 14 PHP tests for login, content saving and the shared drawing.
- **Period:** Dec 2026.

- Website publik PHP tanpa framework: logo 3D WebGL yang ikut kursor, dan panel layanan yang terhubung ke gambar kantor garis isometrik (atap terangkat, ruang menyala). Tanpa library JS: `motion.js` 8,2 KB (3,0 KB gzip).
- CMS: login dengan rate limit dan CSRF, form isi website per bagian, audit log, dasbor React (Vite) dengan cadangan versi PHP.
- Gambar kantor yang sama tampil di website dan CMS (`web/shared/office.php`): di form, kolom yang diedit menyalakan bagiannya; di dasbor, bagian yang sudah diisi berwarna dan yang masih teks contoh bergaris putus.
- Deploy lewat cPanel UAPI: satu zip, ekstrak di server, installer sekali pakai untuk migrasi dan admin pertama.
- Setup Claude Code siap pakai: `CLAUDE.md`, `.claude/settings.json`, `.claude/launch.json`, skill `unslop-ui`, dan `CLAUDE-BRAIN.md`.

## Mulai

Butuh PHP 8.3, MariaDB, Node.js 22 (hanya untuk mengubah dasbor).

```bash
cd web
cp shared/config.example.php shared/config.php
mysql -e "CREATE DATABASE cp_web CHARACTER SET utf8mb4; CREATE DATABASE cp_web_test CHARACTER SET utf8mb4;"
php tools/migrate.php
php tools/create_admin.php email@perusahaan.co.id "Nama"
tools/dev.sh
```

Website di http://localhost:8080, CMS di http://localhost:8081.

## Deploy ke cPanel

1. Buat database dan user MariaDB di cPanel, lalu buat API token (Security > Manage API Tokens).
2. Salin `.deploy-secrets.example` jadi `.deploy-secrets` di root repo dan isi.
3. `python3 web/tools/deploy_cpanel.py --dry-run` untuk melihat isi paket.
4. Pemasangan pertama: `python3 web/tools/deploy_cpanel.py --install`. Password admin dibuat acak dan disimpan di `.deploy-secrets`.
5. Update kode berikutnya: `python3 web/tools/deploy_cpanel.py`.

## Lisensi pihak ketiga

`.claude/skills/unslop-ui/` dibuat oleh Damir Sokolovsky, CC BY 4.0. Salinan ini menambah satu blok aturan repo di awal `SKILL.md`.
