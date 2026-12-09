<?php
// Login CMS: rate limit per IP, session 8 jam idle di folder sendiri, CSRF, audit log.

const LOGIN_MAX_FAILS = 5;
const LOGIN_WINDOW_MIN = 15;
const SESSION_IDLE_SECONDS = 8 * 3600;

function start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) return;
    if (PHP_SAPI === 'cli') {
        $_SESSION ??= [];
        return;
    }
    // Folder session default hosting dibersihkan tiap 24 menit; folder sendiri menjaga login 8 jam.
    $dir = dirname(__DIR__) . '/sessions';
    if (!is_dir($dir)) @mkdir($dir, 0700, true);
    if (is_writable($dir)) session_save_path($dir);
    ini_set('session.gc_maxlifetime', (string) SESSION_IDLE_SECONDS);
    session_name('cp_cms');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'secure' => str_starts_with(CMS_URL, 'https://'),
        'samesite' => 'Lax',
    ]);
    session_start();
}

function attempt_login(string $email, string $password, string $ip): ?string
{
    start_session();
    $st = db()->prepare('SELECT COUNT(*) FROM login_attempts WHERE ip = ? AND attempted_at > NOW() - INTERVAL ' . LOGIN_WINDOW_MIN . ' MINUTE');
    $st->execute([$ip]);
    if ((int) $st->fetchColumn() >= LOGIN_MAX_FAILS) return 'Terlalu banyak percobaan. Coba lagi dalam 15 menit.';

    $st = db()->prepare('SELECT * FROM users WHERE email = ?');
    $st->execute([mb_strtolower(trim($email))]);
    $user = $st->fetch();
    // Hash palsu untuk email yang tidak ada, supaya waktu respons sama dan email tidak bisa ditebak.
    $hash = $user['password_hash'] ?? '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG';
    if (!password_verify($password, $hash) || !$user) {
        db()->prepare('INSERT INTO login_attempts (ip) VALUES (?)')->execute([$ip]);
        return 'Email atau password salah.';
    }

    db()->prepare('DELETE FROM login_attempts WHERE ip = ?')->execute([$ip]);
    if (PHP_SAPI !== 'cli') session_regenerate_id(true);
    $_SESSION['uid'] = (int) $user['id'];
    $_SESSION['seen'] = time();
    audit((int) $user['id'], 'login', 'Masuk ke CMS');
    return null;
}

function logout(): void
{
    start_session();
    $_SESSION = [];
    if (PHP_SAPI !== 'cli') session_destroy();
}

function current_user(): ?array
{
    start_session();
    $uid = $_SESSION['uid'] ?? null;
    if (!$uid) return null;
    if (time() - ($_SESSION['seen'] ?? 0) > SESSION_IDLE_SECONDS) {
        logout();
        return null;
    }
    $_SESSION['seen'] = time();
    $st = db()->prepare('SELECT id, name, email FROM users WHERE id = ?');
    $st->execute([$uid]);
    return $st->fetch() ?: null;
}

function csrf_token(): string
{
    start_session();
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(16));
}

function csrf_check(array $post): bool
{
    start_session();
    return isset($_SESSION['csrf'], $post['_csrf']) && is_string($post['_csrf']) && hash_equals($_SESSION['csrf'], $post['_csrf']);
}

function create_user(string $name, string $email, string $password): int
{
    if (mb_strlen($password) < 10) throw new InvalidArgumentException('Password minimal 10 karakter.');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) throw new InvalidArgumentException('Format email belum benar.');
    db()->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)')
        ->execute([trim($name), mb_strtolower(trim($email)), password_hash($password, PASSWORD_DEFAULT)]);
    return (int) db()->lastInsertId();
}

function audit(int $userId, string $action, string $summary): void
{
    db()->prepare('INSERT INTO audit_log (user_id, action, summary) VALUES (?, ?, ?)')
        ->execute([$userId ?: null, $action, mb_substr($summary, 0, 500)]);
}
