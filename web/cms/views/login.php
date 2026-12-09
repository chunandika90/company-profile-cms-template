<form class="login card" method="post" action="/login">
  <h1>Masuk ke CMS</h1>
<?php if ($error): ?>
  <p class="error" role="alert"><?= e($error) ?></p>
<?php endif ?>
  <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
  <label>Email <input type="email" name="email" autocomplete="username" required autofocus></label>
  <label>Password <input type="password" name="password" autocomplete="current-password" required></label>
  <button type="submit">Masuk</button>
</form>
