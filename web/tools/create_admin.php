<?php
// Pemakaian: php tools/create_admin.php email@perusahaan "Nama"
// Password diketik di terminal (tidak tampil) supaya tidak tersimpan di riwayat shell.
require_once __DIR__ . '/../shared/bootstrap.php';

[$email, $name] = [$argv[1] ?? '', $argv[2] ?? ''];
if ($email === '' || $name === '') exit("Pemakaian: php tools/create_admin.php email \"Nama\"\n");

echo 'Password (min. 10 karakter): ';
system('stty -echo');
$password = trim((string) fgets(STDIN));
system('stty echo');
echo "\n";

try {
    create_user($name, $email, $password);
    echo "Admin $email dibuat.\n";
} catch (InvalidArgumentException $e) {
    exit($e->getMessage() . "\n");
}
