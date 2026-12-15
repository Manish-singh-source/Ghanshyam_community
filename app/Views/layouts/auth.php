<?php

/** @var string $content */ ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title><?= e($title ?? 'Admin') ?> | Admin</title>
  <link rel="icon" href="<?= e(asset('img/favicon.svg')) ?>" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Montserrat:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/admin.css')) ?>">
  <style>
    :root {
      --hero-img: url("<?= e(setting('hero_image') ? url(setting('hero_image')) : asset('img/hero.jpg')) ?>")
    }
  </style>
</head>

<body class="admin auth">
  <div class="scene" aria-hidden="true">
    <div class="scene-img"></div>
  </div>
  <header class="site-header container">
    <?= site_logo() ?>
    <span class="header-divider" aria-hidden="true"></span>
    <span class="header-eyebrow"><?= e(setting('hero_eyebrow', 'Commercial Community Society')) ?></span>
  </header>
  <main class="container auth-wrap">
    <div class="glass auth-card">
      <?php foreach (flashes() as $f): ?>
        <div class="alert alert-<?= e($f['type']) ?>" role="status"><?= icon($f['type'] === 'success' ? 'check-circle' : 'alert') ?><span><?= e($f['msg']) ?></span></div>
      <?php endforeach; ?>
      <?= $content ?>
    </div>
  </main>
  <footer class="site-footer">
    <div class="container footer-inner"><span>© <?= date('Y') ?> Technofra</span></div>
  </footer>
</body>

</html>