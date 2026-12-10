<?php
test('tiap key di schema punya bagian kantor', function () {
    foreach (CONTENT_SCHEMA as $section => [, $fields]) {
        foreach (array_keys($fields) as $key) ok(isset(OFFICE_PARTS[office_part($section, $key)]), $key);
    }
    eq(office_part('services', 'service_2_text'), 'room2');
});

test('status bagian ikut isi yang sudah disimpan', function () {
    $uid = create_user('Admin', 'admin@contoh.co.id', 'password-panjang');
    save_content(['hero_title' => 'Judul', 'hero_text' => 'Teks', 'service_1_title' => 'Desain'], $uid);
    $states = office_states(filled_keys());
    eq($states['roof']['state'], 'done');
    eq($states['room1'], ['state' => 'partial', 'filled' => 1, 'total' => 2]);
    eq($states['door']['state'], 'empty');
});

test('simpan melaporkan key yang berubah saja', function () {
    $uid = create_user('Admin', 'admin@contoh.co.id', 'password-panjang');
    save_content(['brand_name' => 'Nama Perusahaan', 'contact_title' => 'Halo'], $uid, $changed);
    eq($changed, ['contact_title']);
});

test('gambar CMS menandai bagian yang baru disimpan dan menautkan ke kolomnya', function () {
    $svg = office_svg('cms', office_states([]), ['door']);
    ok(str_contains($svg, 'class="office-door is-empty is-saved"'), 'pintu ditandai');
    ok(str_contains($svg, 'href="/isi#f-service_3_title"'), 'ruang 3 menaut ke layanan 3');
    ok(str_contains(office_svg(), 'aria-hidden="true"') && !str_contains(office_svg(), '<a '), 'versi website dekoratif');
});
