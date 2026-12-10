<?php
// Di hosting, shared/ ada di luar docroot dan deploy_cpanel.py menulis shared-path.php berisi lokasinya.
require_once (is_file(__DIR__ . '/shared-path.php') ? require __DIR__ . '/shared-path.php' : __DIR__ . '/../shared') . '/bootstrap.php';

function cms_view(string $name, array $vars = []): string
{
    extract($vars, EXTR_SKIP);
    ob_start();
    require __DIR__ . "/views/$name.php";
    return ob_get_clean();
}

function cms_page(string $title, string $body, ?array $user): void
{
    send(200, cms_view('layout', ['title' => $title, 'body' => $body, 'user' => $user]), [
        'X-Frame-Options' => 'DENY',
        'Referrer-Policy' => 'same-origin',
    ]);
}

// Tag script dan CSS dasbor React. Hasil build dibaca dari manifest Vite; APP_VITE_DEV memakai dev server Vite.
function cms_vite(): string
{
    $dev = getenv('APP_VITE_DEV');
    if ($dev) return '<script type="module" src="' . e($dev) . '/@vite/client"></script><script type="module" src="' . e($dev) . '/src/main.jsx"></script>';
    $manifest = __DIR__ . '/assets/build/.vite/manifest.json';
    if (!is_file($manifest)) return '';
    $entry = json_decode((string) file_get_contents($manifest), true)['src/main.jsx'] ?? null;
    if (!$entry) return '';
    $tags = '';
    foreach ($entry['css'] ?? [] as $css) $tags .= '<link rel="stylesheet" href="/assets/build/' . e($css) . '">';
    return $tags . '<script type="module" src="/assets/build/' . e($entry['file']) . '"></script>';
}

function dashboard_data(): array
{
    $fields = content_fields();
    $filled = (int) db()->query('SELECT COUNT(*) FROM blocks')->fetchColumn();
    $sections = [];
    foreach (CONTENT_SCHEMA as $key => [$title, $sectionFields]) {
        $st = db()->prepare('SELECT COUNT(*) FROM blocks WHERE `key` IN (' . implode(',', array_fill(0, count($sectionFields), '?')) . ')');
        $st->execute(array_keys($sectionFields));
        $sections[] = ['key' => $key, 'title' => $title, 'filled' => (int) $st->fetchColumn(), 'total' => count($sectionFields)];
    }
    $recent = db()->query('SELECT a.summary, a.created_at, u.name FROM audit_log a LEFT JOIN users u ON u.id = a.user_id ORDER BY a.id DESC LIMIT 6')->fetchAll();
    return ['filled' => $filled, 'total' => count($fields), 'sections' => $sections, 'recent' => $recent];
}

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$user = current_user();

if ($path === '/login') {
    $error = null;
    if ($method === 'POST') {
        $error = csrf_check($_POST) ? attempt_login((string) ($_POST['email'] ?? ''), (string) ($_POST['password'] ?? ''), client_ip()) : 'Sesi habis, coba lagi.';
        if ($error === null) {
            send(303, '', ['Location' => '/']);
            return;
        }
    }
    cms_page('Masuk', cms_view('login', ['error' => $error]), null);
    return;
}

if (!$user) {
    if (str_starts_with($path, '/api/')) send(401, '{"error":"login"}', ['Content-Type' => 'application/json']);
    else send(303, '', ['Location' => '/login']);
    return;
}

if ($method === 'POST' && !csrf_check($_POST)) {
    send(400, 'Sesi habis. Muat ulang halaman lalu coba lagi.', ['Content-Type' => 'text/plain; charset=utf-8']);
    return;
}

switch ($path) {
    case '/logout':
        if ($method === 'POST') logout();
        send(303, '', ['Location' => '/login']);
        break;
    case '/api/dashboard':
        send(200, json_encode(dashboard_data(), JSON_UNESCAPED_UNICODE), ['Content-Type' => 'application/json', 'Cache-Control' => 'no-store']);
        break;
    case '/isi':
        $errors = [];
        $saved = false;
        $changed = [];
        $values = content();
        if ($method === 'POST') {
            $errors = save_content($_POST, (int) $user['id'], $changed);
            $saved = !$errors;
            $values = $errors ? array_merge($values, array_intersect_key($_POST, $values)) : content();
        }
        $parts = [];
        foreach (CONTENT_SCHEMA as $section => [, $fields]) {
            foreach (array_keys($fields) as $key) if (in_array($key, $changed, true)) $parts[] = office_part($section, $key);
        }
        $figure = office_svg('cms', office_states(filled_keys()), array_unique($parts));
        cms_page('Isi website', cms_view('content', ['values' => $values, 'errors' => $errors, 'saved' => $saved, 'figure' => $figure]), $user);
        break;
    case '/':
        cms_page('Dasbor', cms_view('dashboard', ['data' => dashboard_data(), 'figure' => office_svg('cms', office_states(filled_keys()))]), $user);
        break;
    default:
        send(404, 'Halaman tidak ditemukan.', ['Content-Type' => 'text/plain; charset=utf-8']);
}
