<?php
test('login berhasil dengan password benar', function () {
    $uid = create_user('Admin', 'Admin@Contoh.co.id', 'password-panjang');
    eq(attempt_login('admin@contoh.co.id', 'password-panjang', '10.0.0.1'), null);
    eq($_SESSION['uid'], $uid);
    eq(current_user()['email'], 'admin@contoh.co.id');
});

test('password salah dan email tidak dikenal memberi pesan yang sama', function () {
    create_user('Admin', 'admin@contoh.co.id', 'password-panjang');
    eq(attempt_login('admin@contoh.co.id', 'salah', '10.0.0.1'), 'Email atau password salah.');
    eq(attempt_login('tidak@ada.id', 'salah', '10.0.0.1'), 'Email atau password salah.');
    ok(!isset($_SESSION['uid']));
});

test('IP dikunci setelah 5 kali gagal, walau password lalu benar', function () {
    create_user('Admin', 'admin@contoh.co.id', 'password-panjang');
    for ($i = 0; $i < 5; $i++) attempt_login('admin@contoh.co.id', 'salah', '10.0.0.2');
    eq(attempt_login('admin@contoh.co.id', 'password-panjang', '10.0.0.2'), 'Terlalu banyak percobaan. Coba lagi dalam 15 menit.');
    eq(attempt_login('admin@contoh.co.id', 'password-panjang', '10.0.0.3'), null, 'IP lain tidak ikut terkunci');
});

test('csrf menolak token kosong atau beda', function () {
    $token = csrf_token();
    ok(csrf_check(['_csrf' => $token]));
    ok(!csrf_check([]));
    ok(!csrf_check(['_csrf' => 'x' . $token]));
});

test('password pendek ditolak saat membuat user', function () {
    try {
        create_user('Admin', 'admin@contoh.co.id', 'pendek');
        ok(false, 'harusnya ditolak');
    } catch (InvalidArgumentException $e) {
        eq($e->getMessage(), 'Password minimal 10 karakter.');
    }
});
