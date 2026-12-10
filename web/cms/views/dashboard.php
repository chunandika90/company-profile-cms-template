<h1>Dasbor</h1>
<section class="card dash-office">
<?= $figure ?>
  <div>
  <?= office_legend() ?>
    <p class="muted">Tiap bagian kantor adalah satu bagian website. Klik untuk mengubah isinya.</p>
  </div>
</section>
<?php // Versi PHP tampil tanpa JavaScript atau kalau API gagal; dasbor React menggantinya setelah data termuat. ?>
<div id="dashboard" data-api="/api/dashboard">
  <p class="lead"><?= $data['filled'] ?> dari <?= $data['total'] ?> blok isi sudah diubah dari teks contoh.</p>
  <table class="card">
    <thead><tr><th>Bagian</th><th>Sudah diisi</th></tr></thead>
    <tbody>
<?php foreach ($data['sections'] as $s): ?>
      <tr><td><?= e($s['title']) ?></td><td><?= $s['filled'] ?> / <?= $s['total'] ?></td></tr>
<?php endforeach ?>
    </tbody>
  </table>
  <h2>Perubahan terakhir</h2>
  <ul class="recent">
<?php foreach ($data['recent'] as $r): ?>
    <li><?= e($r['summary']) ?> <span class="muted">· <?= e($r['name'] ?? 'sistem') ?>, <?= e($r['created_at']) ?></span></li>
<?php endforeach ?>
  </ul>
</div>
<?= cms_vite() ?>
