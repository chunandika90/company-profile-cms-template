<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title><?= e($title) ?> · CMS</title>
  <link rel="stylesheet" href="<?= asset(__DIR__ . '/..', 'assets/cms.css') ?>">
</head>
<body>
<?php if ($user): ?>
  <header class="cms-header">
    <strong>CMS</strong>
    <nav>
      <a href="/">Dasbor</a>
      <a href="/isi">Isi website</a>
      <a href="<?= e(SITE_URL) ?>" target="_blank" rel="noopener">Lihat website</a>
    </nav>
    <form method="post" action="/logout">
      <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
      <button type="submit" class="link"><?= e($user['name']) ?> · keluar</button>
    </form>
  </header>
<?php endif ?>
  <main class="cms-main">
<?= $body ?>
  </main>
</body>
</html>
