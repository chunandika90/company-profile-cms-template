<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?></title>
  <meta name="description" content="<?= e($c['hero_text']) ?>">
<?php if ($noindex): ?>
  <meta name="robots" content="noindex">
<?php endif ?>
  <link rel="icon" href="/assets/img/logo-mark.svg" type="image/svg+xml">
  <link rel="stylesheet" href="<?= asset(__DIR__ . '/..', 'assets/css/style.css') ?>">
  <script src="<?= asset(__DIR__ . '/..', 'assets/js/motion.js') ?>" defer></script>
</head>
<body>
  <header class="site-header">
    <a class="brand" href="/"><img src="/assets/img/logo-mark.svg" alt="" width="28" height="28"><?= e($c['brand_name']) ?></a>
    <nav class="site-nav">
      <a href="/#layanan">Layanan</a>
      <a href="/#tentang">Tentang</a>
      <a href="/#kontak">Kontak</a>
    </nav>
  </header>
  <main>
<?= $body ?>
  </main>
  <footer class="site-footer">
    <p>© <?= date('Y') ?> <?= e($c['brand_name']) ?></p>
  </footer>
</body>
</html>
