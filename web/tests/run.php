<?php
// Pemakaian: php tests/run.php [filter]
// Memakai database cp_web_test; semua tabel dibuat ulang di awal dan dikosongkan sebelum tiap test.
putenv('APP_DB=' . (getenv('APP_TEST_DB') ?: 'cp_web_test'));
require __DIR__ . '/../shared/bootstrap.php';
require __DIR__ . '/../tools/migrate.php';

$pdo = db();
$pdo->exec('SET FOREIGN_KEY_CHECKS=0');
foreach ($pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN) as $t) $pdo->exec("DROP TABLE `$t`");
run_migrations();

$GLOBALS['__tests'] = [];
function test(string $name, callable $fn): void { $GLOBALS['__tests'][] = [$name, $fn]; }

final class AssertFail extends Exception {}
function eq($actual, $expected, string $msg = ''): void
{
    if ($actual !== $expected) throw new AssertFail(($msg ? "$msg: " : '') . 'expected ' . var_export($expected, true) . ', got ' . var_export($actual, true));
}
function ok(bool $cond, string $msg = ''): void
{
    if (!$cond) throw new AssertFail($msg ?: 'condition is false');
}

$filter = $argv[1] ?? '';
foreach (glob(__DIR__ . '/*_test.php') as $f) {
    if ($filter === '' || str_contains(basename($f), $filter)) require $f;
}

$pass = 0; $fail = 0;
foreach ($GLOBALS['__tests'] as [$name, $fn]) {
    foreach ($pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN) as $t) if ($t !== 'migrations') $pdo->exec("TRUNCATE TABLE `$t`");
    $_SESSION = [];
    try {
        $fn();
        $pass++;
        echo "  ok   $name\n";
    } catch (Throwable $e) {
        $fail++;
        echo "  FAIL $name\n       " . get_class($e) . ': ' . $e->getMessage() . ' (' . basename($e->getFile()) . ':' . $e->getLine() . ")\n";
    }
}
echo "\n$pass passed, $fail failed\n";
exit($fail ? 1 : 0);
