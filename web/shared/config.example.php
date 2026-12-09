<?php
// Salin jadi config.php (tidak di-commit) lalu isi.
// APP_DB dipakai test runner supaya test memakai database terpisah.
define('APP_ENV', 'local'); // local | production
define('DB_HOST', getenv('APP_DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('APP_DB') ?: 'cp_web');
define('DB_USER', getenv('APP_DB_USER') ?: 'root');
define('DB_PASS', getenv('APP_DB_PASS') ?: '');
define('SITE_URL', 'http://localhost:8080');
define('CMS_URL', 'http://localhost:8081');
define('APP_SECRET', 'ganti-dengan-string-acak-panjang');
// true selama website masih di subdomain percobaan: semua halaman noindex dan robots.txt menutup semua.
define('SITE_NOINDEX', false);
