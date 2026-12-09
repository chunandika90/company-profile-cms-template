<h1>Isi website</h1>
<?php if ($saved): ?>
<p class="notice" role="status">Tersimpan. Website sudah memakai isi baru.</p>
<?php elseif ($errors): ?>
<p class="error" role="alert">Belum tersimpan. Perbaiki kolom yang ditandai.</p>
<?php endif ?>
<form method="post" action="/isi" class="content-form">
  <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
<?php foreach (CONTENT_SCHEMA as $section => [$title, $fields]): ?>
  <fieldset class="card">
    <legend><?= e($title) ?></legend>
<?php foreach ($fields as $key => [$label, $type]): ?>
    <label>
      <?= e($label) ?>
<?php if ($type === 'textarea'): ?>
      <textarea name="<?= e($key) ?>" rows="4"><?= e($values[$key]) ?></textarea>
<?php elseif (str_starts_with($type, 'choice:')): ?>
      <select name="<?= e($key) ?>">
<?php foreach (explode('|', substr($type, 7)) as $option): ?>
        <option<?= $values[$key] === $option ? ' selected' : '' ?>><?= e($option) ?></option>
<?php endforeach ?>
      </select>
<?php else: ?>
      <input type="<?= $type === 'email' ? 'email' : 'text' ?>" name="<?= e($key) ?>" value="<?= e($values[$key]) ?>">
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
