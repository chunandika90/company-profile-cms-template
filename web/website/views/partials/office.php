<?php
// Kantor dari garis isometrik: tiga ruang, satu per layanan, dengan atap yang terangkat saat layanan dibuka.
// Koordinat dihitung di sini supaya gambarnya tampil tanpa JavaScript.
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
$faces = fn(float $x0, float $y0, float $x1, float $y1, float $z0, float $z1): array => [
    'top' => $pts([[$x0, $y0, $z1], [$x1, $y0, $z1], [$x1, $y1, $z1], [$x0, $y1, $z1]]),
    'left' => $pts([[$x0, $y1, $z0], [$x1, $y1, $z0], [$x1, $y1, $z1], [$x0, $y1, $z1]]),
    'right' => $pts([[$x1, $y0, $z0], [$x1, $y1, $z0], [$x1, $y1, $z1], [$x1, $y0, $z1]]),
];

$floor = $pts([[-0.3, -0.3, 0], [6.3, -0.3, 0], [6.3, 2.5, 0], [-0.3, 2.5, 0]]);
$rooms = [];
foreach ([0, 2, 4] as $i => $x0) {
    [$lx, $ly] = explode(',', $p($x0 + 1 - $gap / 2, 1 - $gap / 2, $H));
    $rooms[] = $faces($x0, 0, $x0 + 2 - $gap, 2 - $gap, 0, $H) + ['lx' => $lx, 'ly' => (float) $ly + 4, 'num' => sprintf('%02d', $i + 1)];
}
$roof = $faces(-0.15, -0.15, 6.05, 2.03, $H, $H + 0.35);
$door = $pts([[0.6, 2 - $gap, 0], [0.6, 2 - $gap, 0.9], [1.1, 2 - $gap, 0.9], [1.1, 2 - $gap, 0]]);
// Ruang di atas untuk atap yang terangkat 70px.
$box = sprintf('%.0f %.0f %.0f %.0f', $bounds[0] - 8, $bounds[1] - 80, $bounds[2] - $bounds[0] + 16, $bounds[3] - $bounds[1] + 88);
?>
<div class="office" data-office aria-hidden="true">
  <svg viewBox="<?= $box ?>">
    <polygon class="office-floor" points="<?= $floor ?>"/>
<?php foreach ($rooms as $room): ?>
    <g class="office-room">
      <polygon class="is-top" points="<?= $room['top'] ?>"/>
      <polygon class="is-left" points="<?= $room['left'] ?>"/>
      <polygon class="is-right" points="<?= $room['right'] ?>"/>
      <text x="<?= $room['lx'] ?>" y="<?= $room['ly'] ?>"><?= $room['num'] ?></text>
    </g>
<?php endforeach ?>
    <polyline class="office-door" points="<?= $door ?>"/>
    <g class="office-roof">
      <polygon class="is-top" points="<?= $roof['top'] ?>"/>
      <polygon class="is-left" points="<?= $roof['left'] ?>"/>
      <polygon class="is-right" points="<?= $roof['right'] ?>"/>
    </g>
  </svg>
</div>
