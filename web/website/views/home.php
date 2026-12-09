<section class="hero">
  <div class="hero-text">
    <h1><?= e($c['hero_title']) ?></h1>
    <p><?= e($c['hero_text']) ?></p>
    <p><a class="btn" href="#kontak">Hubungi kami</a></p>
  </div>
  <div class="hero-logo">
    <img class="logo-flat" src="/assets/img/logo-mark.svg" alt="" width="220" height="220">
    <canvas data-logo3d data-src="/assets/img/logo-mark.svg" data-speed="<?= e($c['logo_speed']) ?>" data-follow="1" aria-hidden="true"></canvas>
  </div>
</section>

<section class="section" id="layanan">
  <h2>Layanan</h2>
  <div class="services">
    <ol class="service-panels" data-panels>
<?php foreach ([1, 2, 3] as $i): ?>
      <li>
        <button type="button" aria-expanded="false"><span class="num">0<?= $i ?></span> <?= e($c["service_{$i}_title"]) ?></button>
        <p class="service-body"><?= e($c["service_{$i}_text"]) ?></p>
      </li>
<?php endforeach ?>
    </ol>
<?= view('partials/office') ?>
  </div>
</section>

<section class="section narrow" id="tentang">
  <h2><?= e($c['about_title']) ?></h2>
<?php foreach (preg_split("/\n{2,}/", $c['about_text']) as $para): ?>
  <p><?= nl2br(e($para)) ?></p>
<?php endforeach ?>
</section>

<section class="section narrow contact" id="kontak">
  <h2><?= e($c['contact_title']) ?></h2>
  <dl>
    <dt>Email</dt><dd><a href="mailto:<?= e($c['contact_email']) ?>"><?= e($c['contact_email']) ?></a></dd>
    <dt>Telepon</dt><dd><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $c['contact_phone'])) ?>"><?= e($c['contact_phone']) ?></a></dd>
    <dt>Alamat</dt><dd><?= nl2br(e($c['contact_address'])) ?></dd>
  </dl>
</section>
