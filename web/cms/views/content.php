<h1>Isi website</h1>
<?php if ($saved): ?>
<p class="notice" role="status">Tersimpan. Website sudah memakai isi baru.</p>
<?php elseif ($errors): ?>
<p class="error" role="alert">Belum tersimpan. Perbaiki kolom yang ditandai.</p>
<?php endif ?>
<div class="content-layout">
<form method="post" action="/isi" class="content-form">
  <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
<?php foreach (CONTENT_SCHEMA as $section => [$title, $fields]): ?>
  <fieldset class="card" id="bagian-<?= e($section) ?>">
    <legend><?= e($title) ?></legend>
<?php foreach ($fields as $key => [$label, $type]): ?>
    <label data-part="<?= office_part($section, $key) ?>">
      <?= e($label) ?>
<?php if ($type === 'textarea'): ?>
      <textarea name="<?= e($key) ?>" id="f-<?= e($key) ?>" rows="4"><?= e($values[$key]) ?></textarea>
<?php elseif (str_starts_with($type, 'choice:')): ?>
      <select name="<?= e($key) ?>" id="f-<?= e($key) ?>">
<?php foreach (explode('|', substr($type, 7)) as $option): ?>
        <option<?= $values[$key] === $option ? ' selected' : '' ?>><?= e($option) ?></option>
<?php endforeach ?>
      </select>
<?php else: ?>
      <input type="<?= $type === 'email' ? 'email' : 'text' ?>" name="<?= e($key) ?>" id="f-<?= e($key) ?>" value="<?= e($values[$key]) ?>">
<?php endif ?>
<?php if (isset($errors[$key])): ?>
      <span class="field-error"><?= e($errors[$key]) ?></span>
<?php endif ?>
    </label>
<?php endforeach ?>
  </fieldset>
<?php endforeach ?>
  <p class="actions"><button type="submit">Simpan</button></p>
</form>
<aside class="content-aside">
<?= $figure ?>
<?= office_legend() ?>
  <p class="muted">Kolom yang sedang diedit menyala di gambar. Klik bagian gambar untuk ke kolomnya.</p>
</aside>
</div>
<script src="<?= asset(__DIR__ . '/..', 'assets/cms.js') ?>" defer></script>
