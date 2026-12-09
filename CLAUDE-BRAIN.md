# Otak Claude: cara kerja dan setup Claude Code

Satu file berisi knowledge kerja dan setup Claude Code yang dipakai owner (GitHub `chunandika90`). Dikumpulkan 10 Des 2026 dari `~/.claude/` dan repo `~/specialh` (website + CMS sekolah, proyek klien). Tidak ada rahasia di file ini: nilai `.env`, token, password, `.deploy-secrets` dan akun lokal tidak disalin.

Isi:

1. Owner dan cara kerja
2. Aturan anti-slop
3. Kebiasaan kerja yang owner minta
4. Stack dan pola web
5. Resep animasi dan 3D yang sudah dipakai
6. Skill dan kapan memakainya
7. Agent
8. Setup Claude Code dari nol
9. Yang sengaja tidak ada di file ini

---

## 1. Owner dan cara kerja

- Owner menulis dalam bahasa Indonesia santai (gw/lu, singkatan, typo). Balas dalam bahasa Indonesia santai juga, termasuk kartu pertanyaan dan tombol. Nama file, perintah dan id model tetap apa adanya.
- Jawaban pendek: hasil dulu, lalu apa yang belum dicek. Owner menilai pekerjaan dari tampilannya, jadi hasil visual harus rapi sejak versi pertama.
- Owner menjalankan banyak sesi Claude Code paralel dan agen per peran. Sesi yang memulai sesi lain menerima laporannya, lalu mengecek hasilnya sebelum melapor ke owner.
- Commit boleh di branch sendiri. Push, PR, deploy, ubah visibilitas repo, dan semua yang menyangkut uang atau data produksi menunggu "ya" dari owner.
- Akun GitHub portofolio: `chunandika90`. Sebagian repo di sana publik dan dibaca recruiter (kadang lewat alat AI), jadi kebocoran, link rusak dan klaim tanpa bukti merugikan.

## 2. Aturan anti-slop

Disalin dari `~/.claude/CLAUDE.md` (owner, 19 Nov 2026). Berlaku untuk tiap balasan, file, pesan commit, pesan ke sesi lain, dan prompt yang ditulis untuk model lain.

**Pekerjaan**

- Kerjakan yang diminta sampai selesai. Stub, placeholder, TODO atau mock belum selesai; kalau ada yang tertinggal, sebut bagian mana.
- Cek dulu baru klaim. Jalankan, baca, atau buka, lalu laporkan yang terlihat. Jangan tulis "harusnya jalan", "beres" atau "terverifikasi" untuk yang tidak dicek; tulis "belum dites".
- Jangan mengarang fakta, angka, nama file, output perintah, kutipan atau sumber. Kalau tidak tahu, bilang dalam satu baris dan sebut cara mencarinya.
- Baca kode atau isi yang ada sebelum mengubahnya, dan perbaiki penyebabnya, bukan gejalanya.
- Tidak ada tambahan yang tidak diminta: refactor kejutan, file baru "biar lengkap", atau opsi yang tidak akan direkomendasikan.
- Kalau gagal atau terblokir, bilang terus terang dengan error aslinya.

**Hasil**

- Buka dengan jawaban atau hasilnya. Tanpa basa-basi ("Tentu!", "Baik, berikut..."), tanpa mengulang permintaan, tanpa rangkuman penutup, tanpa "kabari kalau...".
- Spesifik: nama, angka, path, langkah persis. Buang kata pengisi dan hype ("penting untuk diingat", "seamless", "robust", "powerful", "leverage", "luar biasa").
- Tiap poin sekali saja.
- Kata sederhana, kalimat pendek, bahasa dan nada owner. Tanpa gaya iklan, tanpa emoji kecuali owner memakainya.
- Tanpa rumus tulisan: "bukan X, melainkan Y", daftar tiga yang dipaksakan, pertanyaan retoris, "Kesimpulannya".
- Format hanya kalau membuat teks lebih cepat dibaca. Tidak bold di mana-mana, tidak header di jawaban pendek.
- Sebelum kirim, hapus kalimat yang bisa hilang tanpa mengurangi informasi.

**Kode**

- Tidak ada kode mati, sisa yang di-comment, atau komentar yang mengulang baris di bawahnya.
- Ikuti gaya dan pola yang sudah ada di file.
- Tes perubahan seperti user memakainya, bukan cuma memastikan bisa di-parse.

**Prompt dan copy untuk model lain (gambar, video, teks)**

- Subjek, aksi, tempat, cahaya dan kamera yang konkret. Satu instruksi per kalimat.
- Tanpa tag kualitas kosong ("stunning", "masterpiece", "8k", "cinematic" tanpa isi).
- Orang tampak nyata kecuali diminta lain: kulit alami, tanpa filter kecantikan.
- Teks yang harus muncul di hasil dikutip persis dan tidak diterjemahkan.

## 3. Kebiasaan kerja yang owner minta

Diambil dari memory Claude di Mac owner. Tanggal = kapan owner memintanya.

- **Fokus ke instruksi** (2 Des). Kerjakan yang diminta saja, tanpa percobaan kreatif atau analisis sampingan. Langkah teknis yang dibutuhkan supaya pekerjaan itu jalan (fix, test yang harus lulus, bug yang ketemu di jalan) boleh.
- **Jangan menambah batasan sendiri** (24 Nov). Celah yang ketemu saat tes dilaporkan sebagai temuan; owner yang memutuskan.
- **UI baru selalu lewat skill `unslop-ui`** (9 Des). Ide desain dibuat dulu sebagai Artifact atau mockup supaya tidak mengganggu kode yang jalan.
- **Dasbor bergaya produk analitik** (21 Nov, 1 Des). Satu kalimat temuan di atas, 3–4 tile KPI, grafik lebih dulu daripada tabel, tooltip di tiap grafik, satu pemetaan warna. Tiap tab punya animasi masuk dan grafik yang tumbuh, dan menghormati `prefers-reduced-motion`.
- **Satu penulis per set file** (9 Des). Kalau perubahan menyentuh file yang sedang dipegang sesi lain, antrekan atau serahkan ke pemegangnya. Kerja paralel hanya di file yang tidak bertumpuk.
- **Commit bersih dari checkout bersama** (18 Nov, setelah satu deploy merusak produksi). Jangan stage potongan dengan `git apply --unidiff-zero`. Kalau sesi lain punya perubahan di file yang sama, buat commit di worktree bersih (`git worktree add`), terapkan ulang perubahan sendiri di sana, tes di sana. Sebelum deploy, parse-check tiap script inline di halaman yang di-commit.
- **Batas pemakaian 85%** (28 Nov). Kalau limit mingguan sudah 85%, berhenti mulai pekerjaan baru, commit WIP, owner yang memutuskan lanjut atau tidak.
- **Dokumentasi teknis tinggal di repo** (21 Nov). Markdown bahasa Indonesia per repo: README (jenis program, stack), arsitektur, database (tiap tabel dan kolom), api (tiap route), logika, server (nama variabel `.env` saja, tanpa nilai dan tanpa IP server).
- **Baca dokumen dengan markitdown** (9 Des). `markitdown "<file>" -o <scratchpad>/out.md`, lalu baca Markdown-nya. Sekitar 1 detik per PDF. Tidak melakukan OCR. Di Excel, angka panjang (NIK) bisa jadi notasi ilmiah, jadi cek angka ID di file aslinya.
- **Push ke GitHub tanpa mengganti akun aktif.** Di Mac owner `gh` login dua akun. Push ke repo `chunandika90` dengan token per perintah:

  ```bash
  GH_TOKEN=$(gh auth token --user chunandika90) git -c credential.helper= -c 'credential.helper=!gh auth git-credential' push origin <branch>
  ```

  Token itu tidak punya scope `workflow`, jadi file di `.github/workflows/` tidak bisa di-push dengannya.
- **Repo klien privat tetap privat.** Di repo klien hanya dokumen yang boleh diubah kecuali owner minta. Jangan pernah mengubah visibilitas tanpa izin.

## 4. Stack dan pola web

Dari `~/specialh/web`. Hosting target: cPanel shared hosting tanpa SSH dan tanpa Node.

**Bagian dan folder**

| Folder | Isi |
|---|---|
| `website/` | Website publik, docroot sendiri. Lokal `http://localhost:8080` |
| `cms/` | CMS untuk mengubah semua teks dan foto website, docroot terpisah. Lokal `http://localhost:8081` |
| `shared/` | Kode bersama: config, koneksi DB, auth, sanitasi, gambar, definisi isi (`schema.php`) |
| `frontend/` | Bagian interaktif CMS dengan Vite + React (dasbor). Hasil build masuk `cms/assets/build/` dan ikut di-commit |
| `database/` | Migrasi SQL bernomor (`001_init.sql`, ...) dan seed |
| `tools/` | `migrate.php`, `create_admin.php`, `dev.sh`, smoke test, impor WordPress |
| `tests/` | `php tests/run.php [filter]`, memakai database test terpisah |

**Pola yang dipakai**

- PHP 8.3 tanpa framework. Satu `router.php` untuk `php -S` lokal; di server `.htaccess` mengarahkan ke `index.php`.
- MariaDB lewat PDO dengan `ERRMODE_EXCEPTION`, `EMULATE_PREPARES=false`, `utf8mb4`, zona waktu `+07:00`. Semua query memakai prepared statement.
- Awalan tabel `DB_PREFIX` ditambahkan otomatis di subclass PDO, supaya website bisa berbagi satu database dengan aplikasi lain di hosting yang sama.
- `config.php` tidak di-commit; yang di-commit `config.example.php`.
- Login CMS: `password_hash`, rate limit per IP (5 gagal / 15 menit), waktu respons sama untuk email yang tidak ada, `session_regenerate_id`, session 8 jam idle di folder session sendiri (folder default hosting dibersihkan tiap 24 menit), cookie `httponly` + `samesite=Lax`, CSRF di tiap POST, audit log.
- Isi website dikelola CMS per blok (teks, gambar), dengan nilai awal dari seed, jadi website tetap tampil walau CMS belum diisi.
- Tanpa JavaScript semua isi tetap terbaca. JavaScript hanya menambah interaksi (`is-live` ditambahkan oleh JS, CSS interaktif bergantung pada kelas itu).
- Vite + React hanya untuk bagian yang memang interaktif (dasbor CMS). PHP membaca `.vite/manifest.json` untuk nama file build. Hosting tidak butuh Node karena hasil build ikut di-commit. Kalau API dasbor gagal, versi PHP tetap tampil.
- Deploy lewat cPanel UAPI/API2 tanpa SSH (`tools/deploy_backoffice.py` + `tools/cpanel.py`): kode dipaket jadi zip dengan izin file tercatat (tanpa itu cPanel mengekstrak sebagai 0600 dan web server tidak bisa membaca), upload lewat `Fileman`, ekstrak, hapus zip. Pemasangan pertama memakai installer sekali pakai bernama acak yang menjalankan migrasi dan membuat admin, lalu dihapus. Kredensial dibaca dari `.deploy-secrets` (header `Authorization: cpanel user:token`) dan tidak pernah dicetak. `config.php` lokal tidak pernah ikut.
- Selama situs masih di subdomain percobaan, `SITE_NOINDEX=true` memberi noindex di semua halaman dan `robots.txt` menutup semuanya.
- Server lokal dijalankan dari `.claude/launch.json` (`php -S` untuk website dan CMS), supaya Claude bisa membukanya di panel browser dan mengecek sendiri.

## 5. Resep animasi dan 3D yang sudah dipakai

Semua tanpa library: WebGL mentah, SVG yang dihitung di PHP, dan CSS 3D. Ukuran diukur 10 Des 2026 dari `~/specialh/web/website` (raw / gzip -9).

| File | Isi | Ukuran |
|---|---|---|
| `assets/js/home3d.js` | Logo 3D WebGL, panel program + gedung, halaman sekolah di galeri, tangga perkembangan, tur 360° | 18,2 KB / 5,6 KB |
| `views/partials/building.php` | Gedung sekolah garis isometrik, 4 ruang + atap | 2,2 KB / 0,9 KB |
| `views/partials/yard.php` | Halaman sekolah garis: bendera, stand, kolam, bus, panggung, pohon | 4,1 KB / 1,3 KB |
| `assets/js/main.js` | Lightbox galeri kubus berputar, menu, form | 8,3 KB / 2,8 KB |
| `cms/assets/build/*.js` | Dasbor CMS React (pembanding) | 70,6 KB gzip |

**Aturan yang dipakai di semua resep**

- Satu flag di awal: `const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;`. Kalau `reduce`, tidak ada putaran otomatis, tidak ada kemiringan ikut mouse, tidak ada interval, dan pergerakan langsung ke posisi akhir (`angle += (target - angle) * (reduce ? 1 : 0.08)`). Interaksi klik dan keyboard tetap jalan.
- Di CSS ada satu blok global: di dalam `@media (prefers-reduced-motion: reduce)` semua `animation-duration` dan `transition-duration` jadi `0.01ms`, `animation-iteration-count: 1`, dan view transition dimatikan.
- Loop `requestAnimationFrame` hanya jalan selama elemennya terlihat (`IntersectionObserver` menyalakan dan mematikan loop). Interval otomatis juga hanya jalan saat terlihat.
- `devicePixelRatio` dibatasi 2 saat mengatur ukuran kanvas.
- Kemiringan ikut kursor hanya untuk `pointerType === 'mouse'`, supaya sentuhan di HP tidak memiringkan apa-apa.
- Satu kurva easing untuk semua: `--ease: cubic-bezier(0.22, 1, 0.36, 1)`. Durasi 0,15–0,35 dtk untuk warna, 0,5–0,7 dtk untuk gerak besar, 1,2 dtk untuk bendera naik.
- Gambar SVG dihitung di PHP, jadi tampil tanpa JavaScript. JavaScript hanya menambah kelas (`is-live`, `is-on`, `is-open`).
- Figur garis dekoratif diberi `aria-hidden="true"`; isi yang sama tersedia sebagai teks dan tombol.

**Logo 3D WebGL (logo dengan ketebalan)**

Gambar logo PNG transparan digambar 21 kali (`LAYERS = 20`, `DEPTH = 0.34`) mundur ke belakang di sumbu z. Lapisan depan warna asli (`shade = 1`), lapisan belakang lebih gelap (`0.42 + 0.2 * (1 - i/LAYERS)`), fragment shader membuang piksel dengan alpha < 0,5. Hasilnya logo tampak seperti balok tebal yang dipotong mengikuti bentuknya. Gerak: goyang pelan dengan `sin` (rotasi Y ±0,3 rad, X ±0,05 rad, naik-turun 0,06), plus ikut kursor dengan easing 0,06 per frame kalau `data-follow="1"`. Kecepatan dari `data-speed` (`pelan`, `sedang`, `diam`) supaya bisa diatur dari CMS. Matriks 4x4 ditulis sendiri (kolom-mayor), proyeksi perspektif 32°.

**Figur garis isometrik (gedung dan halaman)**

Proyeksi di PHP: `x' = (x - y) * 0.866 * S`, `y' = (x + y) * 0.5 * S - z * S`. Fungsi `$box(x, y, w, d, h)` menghasilkan tiga poligon (`is-top`, `is-left`, `is-right`) yang diwarnai dengan tiga nada lewat CSS. Garis `stroke-width` 1,1–1,2 dengan `stroke-linejoin: round`.

- Gedung: empat ruang, satu per program. Menyorot atau mengklik panel program menyalakan ruangnya (warna mentega) dan atapnya terangkat (`translateY(-70px)`, opacity 0,35). Mengklik ruang membuka panel programnya. Kemiringan ikut kursor maksimal 16° x 12°.
- Halaman sekolah: satu benda per jenis kegiatan galeri. Foto yang disorot menyalakan bendanya: bendera naik (1,2 dtk), bus maju-mundur, kolam beriak (dua cincin berselang 0,9 dtk), pohon bergoyang, lampu panggung menyala. Benda yang punya foto bisa diklik untuk membuka fotonya. Selama tidak disentuh, benda bergantian menyala tiap 3,2 dtk.

**Panel program 3D**

Panel `flex` dengan `flex-grow` 1 → 3,2 untuk panel yang terbuka (transisi 0,7 dtk). Di layar ≤ 860 px berubah jadi tumpukan dengan tinggi 104 px → 460 px. Miring ikut kursor maksimal 8° x 6°. `aria-expanded` di tombol tiap panel.

**Tangga perkembangan**

Daftar tahap biasa di HTML. JS membuat tombol navigasi dari judul tiap tahap, menandai anak tangga `is-done` sampai tahap aktif dan `is-current` di tahap aktif, dan memakai `aria-pressed`.

**Tur 360°**

Cincin foto CSS 3D (`rotateY` + `translateZ` dengan radius 0,62 x lebar panggung), foto yang lebih dari 95° dari depan disembunyikan. Kalau ruang punya foto panorama, satu kanvas WebGL menampilkan proyeksi equirectangular dengan fragment shader (yaw, pitch dibatasi ±1,1 rad, FOV 75°). Versi kecil atau besar dipilih dari lebar kanvas (> 1400 px). Hotspot diposisikan ulang tiap frame dari koordinat persen di foto. Bisa digeser dengan mouse/jari dan panah kiri-kanan. Setelah 4 dtk diam, panorama berputar pelan, kecuali `reduce`.

**Lightbox kubus**

Pindah foto dengan kubus yang berputar memakai Web Animations API. Menunggu foto selesai dimuat dulu supaya sisi kubus tidak kosong. Kalau `reduce`, foto langsung diganti tanpa putaran.

**Gaya visual**

Heading huruf kecil (sentence case), tanpa gradient, glow, emoji label atau elemen berdenyut. Warna dari variabel CSS (`--plum`, `--lilac`, `--butter`, `--cream`). Animasi tenang dan punya alasan: tiap gerak menunjukkan hubungan (panel ↔ ruang, foto ↔ benda).

## 6. Skill dan kapan memakainya

Skill terpasang di `~/.claude/skills/` (global) atau `.claude/skills/` di repo (ikut repo).

| Skill | Kapan | Catatan |
|---|---|---|
| `unslop-ui` | Tiap membuat atau merapikan UI: halaman, dasbor, landing page | Wajib untuk UI baru. Karya Damir Sokolovsky, CC BY 4.0, kreditnya harus tetap ada. Ada salinan di repo template ini |
| `anatomy` | Figur isometrik SVG interaktif untuk menjelaskan sesuatu sebagai benda fisik, bisa dengan shader WebGL | MIT, 27 MB, jadi dipasang global, tidak disalin ke repo: `npx skills add wheresryan22/anatomy -g -a claude-code`. **Peringatan:** `scripts/publish.mjs` membaca log sesi Claude Code (`session.mjs`) untuk menghitung waktu dan token, lalu mengirim figur ke galeri publik `wheresryan22/anatomy-community` lewat PR. Jalankan hanya kalau owner minta publish, selalu dengan `--dry-run` dulu, dan pakai `--no-session` kalau log sesi tidak boleh dibaca |
| `database-migrations` | Menulis migrasi skema atau data, menambah kolom/indeks di tabel besar, rencana rollback | Dari ECC (affaan-m), MIT |
| `security-scan` | Audit `.claude/` (CLAUDE.md, settings, hook, MCP, agent) dengan AgentShield | Dari ECC, MIT |
| `mcp-dependency-review` | Review `.mcp.json` dan konfigurasi MCP lain sebelum dipakai, tanpa menjalankan servernya | Dari ECC, MIT |
| `frontend-design` (plugin) | Arah visual saat membangun UI baru | Dipakai bersama `unslop-ui` |
| `superpowers` (plugin) | `brainstorming` sebelum fitur baru, `writing-plans` untuk rencana, `systematic-debugging` untuk bug, `verification-before-completion` sebelum bilang selesai | |
| `tim`, `scout-glass-report`, `short-video-distribution` | Khusus Kilat Studio dan konten video | Tidak relevan untuk website dan tidak disalin |

Sudah diriset untuk desain: Hairline (lucasmarkes), Hallmark, Astryx dan 21st.dev. Hanya Hairline yang dinilai cocok, dan belum dipasang.

## 7. Agent

Di `~/.claude/agents/` ada 24 agent per peran untuk Kilat Studio (front end, back end, QA, security, ops, release, product, tim konten). Isinya terikat ke repo Kilat, jadi tidak disalin. Pola yang bisa dipakai ulang:

- Satu agent per peran dengan batas folder yang jelas ("hanya `apps/web`", "tidak menyentuh server").
- QA, security dan release hanya membaca dan melapor; mereka tidak memperbaiki kode.
- Sesi pemimpin merencanakan, membagi kerja, dan mengecek hasil tiap agent sebelum melapor ke owner.
- Model agent diatur global lewat `CLAUDE_CODE_SUBAGENT_MODEL`.

## 8. Setup Claude Code dari nol

1. Pasang Claude Code (CLI atau aplikasi desktop, tab Code) dan login dengan akun Claude.
2. Buat `~/.claude/CLAUDE.md` berisi aturan anti-slop di bagian 2. File ini dibaca di tiap sesi, di semua proyek.
3. Atur `~/.claude/settings.json`. Yang dipakai owner:

   ```json
   {
     "env": { "CLAUDE_CODE_SUBAGENT_MODEL": "claude-opus-5-5" },
     "theme": "auto",
     "modelSettings": {
       "claude-opus-5-5": { "autoCompactWindow": 1000000 }
     }
   }
   ```

   Owner juga punya hook `SessionStart`, `PreToolUse` dan `Stop` (`~/.claude/hooks/kilat_guard.py`) yang hanya aktif di folder Kilat: menolak `pkill`/`killall` dan membaca isi `.env`, dan meminta izin sebelum mengubah file `.env`. Untuk proyek web, cukup `permissions.deny` di `.claude/settings.json` repo (lihat repo template ini).
4. Pasang plugin. Yang terpasang di akun owner lewat aplikasi desktop: `superpowers`, `frontend-design`, `pr-review-toolkit`, `security-guidance`, `playwright`, `product-management`, `lean-pm-skills`, `cloudflare`, `checkly`. Lewat CLI: `pstack` dari marketplace `cursor/plugins` (`enabledPlugins` di `settings.json`). Untuk website cukup `superpowers`, `frontend-design`, `pr-review-toolkit` dan `playwright`.
5. Pasang skill global: salin `unslop-ui` ke `~/.claude/skills/`, lalu `npx skills add wheresryan22/anatomy -g -a claude-code`.
6. Pasang alat bantu: `brew install php@8.3 mariadb gh`, Node.js 22, dan markitdown. Di Mac owner markitdown 0.1.10 ada di venv `~/.local/markitdown` (Python 3.13) dengan ekstra `pdf,docx,xlsx,xls,pptx`, dan `~/.local/bin/markitdown` menunjuk ke sana.
7. Login GitHub: `gh auth login` untuk tiap akun. Jangan ganti akun aktif di tengah kerja; pakai `GH_TOKEN=$(gh auth token --user <akun>)` per perintah.
8. Di tiap repo: `CLAUDE.md` (cara menjalankan, test, aturan repo), `.claude/settings.json` (izin), `.claude/launch.json` (server lokal untuk panel browser), dan skill khusus repo di `.claude/skills/`.
9. Memory: Claude menyimpan memory per proyek di `~/.claude/projects/<path-proyek>/memory/` dengan indeks `MEMORY.md`. Saat pindah Mac, salin folder `~/.claude/projects/*/memory/`, `~/.claude/CLAUDE.md`, `~/.claude/settings.json`, `~/.claude/skills/` dan `~/.claude/agents/`.

## 9. Yang sengaja tidak ada di file ini

- Nilai rahasia apa pun: `.env`, `.deploy-secrets`, `server/tests/.local-accounts`, token cPanel, token GitHub.
- Memory khusus proyek dan klien (keputusan produk Kilat, alamat server, repo klien privat). Semuanya tetap di `~/.claude/projects/*/memory/` di Mac owner.
- Isi agent dan hook Kilat, dan skill `tim` / `scout-glass-report`.
