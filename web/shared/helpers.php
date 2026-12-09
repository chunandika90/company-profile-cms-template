<?php
function e(?string $s): string
{
    return htmlspecialchars($s ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// URL file statis dengan ?v= dari waktu ubah file, supaya cache browser ikut berganti setelah deploy.
function asset(string $docroot, string $path): string
{
    $file = $docroot . '/' . ltrim($path, '/');
    return '/' . ltrim($path, '/') . (is_file($file) ? '?v=' . filemtime($file) : '');
}

function client_ip(): string
{
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

function send(int $status, string $body, array $headers = []): void
{
    http_response_code($status);
    foreach ($headers + ['Content-Type' => 'text/html; charset=utf-8'] as $k => $v) header("$k: $v");
    echo $body;
}
