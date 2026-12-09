<?php
// Pemakaian: php tools/migrate.php
require_once __DIR__ . '/../shared/bootstrap.php';

function run_migrations(): array
{
    $pdo = db();
    $pdo->exec('CREATE TABLE IF NOT EXISTS migrations (name VARCHAR(190) PRIMARY KEY, ran_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP)');
    $done = $pdo->query('SELECT name FROM migrations')->fetchAll(PDO::FETCH_COLUMN);
    $files = glob(__DIR__ . '/../database/migrations/*.sql');
    sort($files);
    $ran = [];
    foreach ($files as $f) {
        $name = basename($f);
        if (in_array($name, $done, true)) continue;
        foreach (array_filter(array_map('trim', explode(";\n", file_get_contents($f)))) as $stmt) $pdo->exec($stmt);
        $pdo->prepare('INSERT INTO migrations (name) VALUES (?)')->execute([$name]);
        $ran[] = $name;
    }
    return $ran;
}

if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    $ran = run_migrations();
    echo $ran ? 'Migrasi dijalankan: ' . implode(', ', $ran) . "\n" : "Tidak ada migrasi baru.\n";
}
