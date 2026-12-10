<?php
// Semua isi website yang bisa diubah dari CMS. Nilai default dipakai selama blok belum diisi,
// jadi website langsung tampil setelah migrasi tanpa seed.
// Bentuk: bagian => [judul, [key => [label, jenis, default]]]. Jenis: text, textarea, email, choice:a|b|c.
const CONTENT_SCHEMA = [
    'umum' => ['Umum', [
        'brand_name' => ['Nama perusahaan', 'text', 'Nama Perusahaan'],
        'logo_speed' => ['Putaran logo 3D', 'choice:pelan|sedang|diam', 'pelan'],
    ]],
    'hero' => ['Bagian atas', [
        'hero_title' => ['Judul', 'text', 'Kami membangun hal yang dipakai orang setiap hari'],
        'hero_text' => ['Teks', 'textarea', 'Satu kalimat tentang apa yang perusahaan kerjakan dan untuk siapa.'],
    ]],
    'about' => ['Tentang', [
        'about_title' => ['Judul', 'text', 'Tentang kami'],
        'about_text' => ['Teks', 'textarea', "Ceritakan sejak kapan perusahaan berdiri, apa yang dikerjakan, dan apa bedanya.\n\nParagraf kedua untuk cara kerja atau angka yang bisa dibuktikan."],
    ]],
    'services' => ['Layanan', [
        'service_1_title' => ['Layanan 1: judul', 'text', 'Layanan pertama'],
        'service_1_text' => ['Layanan 1: teks', 'textarea', 'Apa yang klien dapat, dalam dua kalimat.'],
        'service_2_title' => ['Layanan 2: judul', 'text', 'Layanan kedua'],
        'service_2_text' => ['Layanan 2: teks', 'textarea', 'Apa yang klien dapat, dalam dua kalimat.'],
        'service_3_title' => ['Layanan 3: judul', 'text', 'Layanan ketiga'],
        'service_3_text' => ['Layanan 3: teks', 'textarea', 'Apa yang klien dapat, dalam dua kalimat.'],
    ]],
    'contact' => ['Kontak', [
        'contact_title' => ['Judul', 'text', 'Hubungi kami'],
        'contact_email' => ['Email', 'email', 'halo@contoh.co.id'],
        'contact_phone' => ['Telepon', 'text', '+62 21 0000 0000'],
        'contact_address' => ['Alamat', 'textarea', 'Jl. Contoh No. 1, Jakarta'],
    ]],
];

function content_fields(): array
{
    $all = [];
    foreach (CONTENT_SCHEMA as [, $fields]) $all += $fields;
    return $all;
}

function content(): array
{
    $values = array_map(fn($f) => $f[2], content_fields());
    foreach (db()->query('SELECT `key`, value FROM blocks') as $row) {
        if (array_key_exists($row['key'], $values)) $values[$row['key']] = $row['value'];
    }
    return $values;
}

// Mengembalikan daftar error per key; kalau kosong, semua nilai tersimpan dan $changed berisi key yang berubah.
function save_content(array $input, int $userId, ?array &$changed = null): array
{
    $fields = content_fields();
    $errors = [];
    $clean = [];
    foreach ($input as $key => $value) {
        if (!isset($fields[$key]) || !is_string($value)) continue;
        [$label, $type] = $fields[$key];
        $value = trim(str_replace("\r\n", "\n", $value));
        if ($value === '') $errors[$key] = "$label tidak boleh kosong.";
        elseif ($type === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) $errors[$key] = "$label belum berformat email.";
        elseif (str_starts_with($type, 'choice:') && !in_array($value, explode('|', substr($type, 7)), true)) $errors[$key] = "$label tidak dikenal.";
        elseif (mb_strlen($value) > 5000) $errors[$key] = "$label terlalu panjang.";
        else $clean[$key] = $value;
    }
    $changed = [];
    if ($errors) return $errors;

    $current = content();
    $changed = array_keys(array_diff_assoc($clean, $current));
    $st = db()->prepare('INSERT INTO blocks (`key`, value, updated_by) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE value = VALUES(value), updated_by = VALUES(updated_by)');
    foreach ($changed as $key) $st->execute([$key, $clean[$key], $userId]);
    if ($changed) audit($userId, 'content', 'Mengubah ' . implode(', ', array_map(fn($k) => $fields[$k][0], $changed)));
    return [];
}
