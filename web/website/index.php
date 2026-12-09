<?php
// Di hosting, shared/ ada di luar docroot dan deploy_cpanel.py menulis shared-path.php berisi lokasinya.
require_once (is_file(__DIR__ . '/shared-path.php') ? require __DIR__ . '/shared-path.php' : __DIR__ . '/../shared') . '/bootstrap.php';

function view(string $name, array $vars = []): string
{
    extract($vars, EXTR_SKIP);
    ob_start();
    require __DIR__ . "/views/$name.php";
    return ob_get_clean();
}

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$c = content();
$noindex = defined('SITE_NOINDEX') && SITE_NOINDEX;

if ($path === '/robots.txt') {
    send(200, $noindex ? "User-agent: *\nDisallow: /\n" : "User-agent: *\nAllow: /\n", ['Content-Type' => 'text/plain; charset=utf-8']);
} elseif ($path === '/') {
    send(200, view('layout', ['c' => $c, 'noindex' => $noindex, 'title' => $c['brand_name'], 'body' => view('home', ['c' => $c])]));
} else {
    send(404, view('layout', ['c' => $c, 'noindex' => true, 'title' => 'Halaman tidak ditemukan', 'body' => view('404')]));
}
