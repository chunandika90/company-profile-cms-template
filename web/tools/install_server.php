<?php
// Installer sekali pakai untuk hosting tanpa SSH. deploy_cpanel.py --install mengunggahnya dengan nama acak
// dan token, memanggilnya sekali lewat POST, lalu menghapusnya. Tanpa token yang cocok, tidak melakukan apa-apa.
header('Content-Type: application/json');
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !hash_equals('__TOKEN__', (string) ($_POST['token'] ?? ''))) {
    http_response_code(404);
    exit('{}');
}
require_once (require __DIR__ . '/shared-path.php') . '/bootstrap.php';
require_once dirname(require __DIR__ . '/shared-path.php') . '/tools/migrate.php';

$result = ['migrations' => run_migrations()];
$st = db()->prepare('SELECT COUNT(*) FROM users WHERE email = ?');
$st->execute([mb_strtolower(trim((string) $_POST['admin_email']))]);
if ((int) $st->fetchColumn() === 0) {
    create_user((string) $_POST['admin_name'], (string) $_POST['admin_email'], (string) $_POST['admin_password']);
    $result['admin'] = 'dibuat';
} else {
    $result['admin'] = 'sudah ada';
}
echo json_encode($result);
