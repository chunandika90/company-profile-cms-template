<?php
// Kantor dari garis isometrik. Website dan CMS memakai gambar yang sama: tiap bagian isi punya satu benda,
// jadi admin melihat di mana teks yang diedit muncul. Koordinat dihitung di sini supaya tampil tanpa JavaScript.

const OFFICE_PARTS = [
    'sign' => 'Umum',
    'roof' => 'Bagian atas',
    'floor' => 'Tentang',
    'room1' => 'Layanan 1',
    'room2' => 'Layanan 2',
    'room3' => 'Layanan 3',
    'door' => 'Kontak',
];

function office_part(string $section, string $key): string
{
    return match ($section) {
        'umum' => 'sign',
        'hero' => 'roof',
        'about' => 'floor',
        'services' => 'room' . (int) substr($key, 8),
        'contact' => 'door',
    };
}

// Status tiap benda dari key yang sudah diisi: done (semua), partial (sebagian), empty (masih teks contoh).
function office_states(array $filledKeys): array
{
    $count = [];
    foreach (CONTENT_SCHEMA as $section => [, $fields]) {
        foreach (array_keys($fields) as $key) {
            $part = office_part($section, $key);
            $count[$part] ??= [0, 0];
            $count[$part][1]++;
            if (in_array($key, $filledKeys, true)) $count[$part][0]++;
        }
    }
    return array_map(fn($c) => [
        'state' => $c[0] === $c[1] ? 'done' : ($c[0] ? 'partial' : 'empty'),
        'filled' => $c[0],
        'total' => $c[1],
    ], $count);
}

function filled_keys(): array
{
    return db()->query('SELECT `key` FROM blocks')->fetchAll(PDO::FETCH_COLUMN);
}

// $mode 'site': dekoratif, JS website menghubungkannya ke panel layanan.
// $mode 'cms': atap selalu terangkat supaya semua ruang terlihat; tiap benda jadi tautan ke bagian form,
// berwarna sesuai $states, dan bergerak sekali kalau ada di $saved.
function office_svg(string $mode = 'site', array $states = [], array $saved = []): string
{
    $S = 26;
    $H = 1.6;
    $gap = 0.12;
    $bounds = [INF, INF, -INF, -INF];
    $p = function (float $x, float $y, float $z) use ($S, &$bounds): string {
        $px = ($x - $y) * 0.866 * $S;
        $py = ($x + $y) * 0.5 * $S - $z * $S;
        $bounds = [min($bounds[0], $px), min($bounds[1], $py), max($bounds[2], $px), max($bounds[3], $py)];
        return sprintf('%.1f,%.1f', $px, $py);
    };
    $pts = fn(array $list): string => implode(' ', array_map(fn($q) => $p(...$q), $list));
    $box = fn(float $x0, float $y0, float $x1, float $y1, float $z0, float $z1): string =>
        '<polygon class="is-top" points="' . $pts([[$x0, $y0, $z1], [$x1, $y0, $z1], [$x1, $y1, $z1], [$x0, $y1, $z1]]) . '"/>'
        . '<polygon class="is-left" points="' . $pts([[$x0, $y1, $z0], [$x1, $y1, $z0], [$x1, $y1, $z1], [$x0, $y1, $z1]]) . '"/>'
        . '<polygon class="is-right" points="' . $pts([[$x1, $y0, $z0], [$x1, $y1, $z0], [$x1, $y1, $z1], [$x1, $y0, $z1]]) . '"/>';

    $shapes = ['floor' => '<polygon class="is-top" points="' . $pts([[-0.3, -0.3, 0], [6.3, -0.3, 0], [6.3, 2.5, 0], [-0.3, 2.5, 0]]) . '"/>'];
    foreach ([0, 2, 4] as $i => $x0) {
        [$lx, $ly] = explode(',', $p($x0 + 1 - $gap / 2, 1 - $gap / 2, $H));
        $shapes['room' . ($i + 1)] = $box($x0, 0, $x0 + 2 - $gap, 2 - $gap, 0, $H)
            . sprintf('<text x="%s" y="%.1f">%02d</text>', $lx, (float) $ly + 4, $i + 1);
    }
    $shapes['door'] = '<polygon class="is-left" points="' . $pts([[0.6, 2 - $gap, 0], [0.6, 2 - $gap, 0.9], [1.1, 2 - $gap, 0.9], [1.1, 2 - $gap, 0]]) . '"/>';
    $shapes['roof'] = $box(-0.15, -0.15, 6.05, 2.03, $H, $H + 0.35);
    $shapes['sign'] = $box(2.3, 0.85, 3.9, 0.97, $H + 0.35, $H + 0.95);
    // Ruang di atas untuk atap yang terangkat 70px.
    $view = sprintf('%.0f %.0f %.0f %.0f', $bounds[0] - 8, $bounds[1] - 80, $bounds[2] - $bounds[0] + 16, $bounds[3] - $bounds[1] + 88);

    $cms = $mode === 'cms';
    $out = '<div class="office' . ($cms ? ' office--cms is-open' : '') . '" data-office' . ($cms ? '' : ' aria-hidden="true"') . '>'
        . '<svg viewBox="' . $view . '"' . ($cms ? ' role="group" aria-label="Kantor: tiap bagian isi website"' : '') . '>';
    foreach ($shapes as $part => $svg) {
        $class = 'office-' . (str_starts_with($part, 'room') ? 'room' : $part);
        if ($cms) {
            $s = $states[$part] ?? null;
            if ($s) $class .= ' is-' . $s['state'];
            if (in_array($part, $saved, true)) $class .= ' is-saved';
            $label = OFFICE_PARTS[$part] . ($s ? ": {$s['filled']} dari {$s['total']} diisi" : '');
            $anchor = match ($part) {
                'sign' => 'bagian-umum',
                'roof' => 'bagian-hero',
                'floor' => 'bagian-about',
                'door' => 'bagian-contact',
                default => 'f-service_' . substr($part, 4) . '_title',
            };
            $svg = '<a href="/isi#' . $anchor . '" aria-label="' . e($label) . '"><title>' . e($label) . '</title>' . $svg . '</a>';
        }
        $out .= '<g class="' . $class . '" data-part="' . $part . '">' . $svg . '</g>';
    }
    return $out . '</svg></div>';
}

function office_legend(): string
{
    return '<ul class="office-legend"><li><i class="is-done"></i>lengkap</li><li><i class="is-partial"></i>sebagian</li><li><i class="is-empty"></i>masih teks contoh</li></ul>';
}
