<?php
test('isi kosong memakai default dari schema', function () {
    eq(content()['brand_name'], 'Nama Perusahaan');
});

test('simpan isi menimpa default dan mencatat audit', function () {
    $uid = create_user('Admin', 'admin@contoh.co.id', 'password-panjang');
    eq(save_content(['brand_name' => '  PT Maju  ', 'hero_title' => 'Judul baru'], $uid), []);
    eq(content()['brand_name'], 'PT Maju');
    eq(content()['hero_title'], 'Judul baru');
    $summary = db()->query("SELECT summary FROM audit_log WHERE action = 'content'")->fetchColumn();
    ok(str_contains($summary, 'Nama perusahaan') && str_contains($summary, 'Judul'), $summary);
});

test('nilai yang sama dengan sekarang tidak ditulis ulang', function () {
    $uid = create_user('Admin', 'admin@contoh.co.id', 'password-panjang');
    save_content(['brand_name' => 'Nama Perusahaan'], $uid);
    eq((int) db()->query('SELECT COUNT(*) FROM blocks')->fetchColumn(), 0);
    eq((int) db()->query('SELECT COUNT(*) FROM audit_log')->fetchColumn(), 0);
});

test('isi tidak valid ditolak tanpa menyimpan apa pun', function () {
    $uid = create_user('Admin', 'admin@contoh.co.id', 'password-panjang');
    $errors = save_content(['brand_name' => 'PT Maju', 'contact_email' => 'bukan-email', 'logo_speed' => 'kencang', 'hero_title' => ' '], $uid);
    eq(array_keys($errors), ['contact_email', 'logo_speed', 'hero_title']);
    eq(content()['brand_name'], 'Nama Perusahaan');
});

test('key yang tidak ada di schema diabaikan', function () {
    $uid = create_user('Admin', 'admin@contoh.co.id', 'password-panjang');
    eq(save_content(['tidak_ada' => 'x'], $uid), []);
    eq((int) db()->query('SELECT COUNT(*) FROM blocks')->fetchColumn(), 0);
});
