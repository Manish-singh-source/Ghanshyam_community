<?php

/** @var string $content @var array $admin @var int $pendingCount */
$nav = $nav ?? '';
$navStatus = $navStatus ?? '';
$items = [
  ['admin', 'dashboard', 'home', 'Dashboard'],
  ['admin/listings', 'listings:', 'store', 'All listings', $pendingCount],
  ['admin/cards', 'cards', 'card', 'Digital cards'],
  ['admin/searches', 'searches', 'search', 'Search activity'],
];
$current = $nav === 'listings' ? 'listings:' : $nav; // every status tab highlights All listings
?>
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

<body class="admin">
  <div class="scene" aria-hidden="true">
    <div class="scene-img"></div>
  </div>
  <header class="site-header container admin-header">
    <?= site_logo() ?>
    <span class="header-divider" aria-hidden="true"></span>
    <span class="header-eyebrow"><?= e(setting('hero_eyebrow', 'Commercial Community Society')) ?></span>
    <button class="nav-toggle btn-icon" type="button" aria-label="Menu" data-toggle-nav><?= icon('menu') ?></button>
  </header>

  <div class="container">
    <div class="glass admin-shell">
      <aside class="admin-side" id="admin-nav">
        <div class="side-head">
          <strong>Admin</strong>
          <span><?= e($admin['name']) ?></span>
        </div>
        <nav>
          <?php foreach ($items as $it): ?>
            <a href="<?= e(url($it[0])) ?>" class="<?= $current === $it[1] ? 'active' : '' ?>">
              <?= icon($it[2]) ?><span><?= e($it[3]) ?></span>
              <?php if (!empty($it[4])): ?><em class="count"><?= (int)$it[4] ?></em><?php endif; ?>
            </a>
          <?php endforeach; ?>
        </nav>
        <form method="post" action="<?= e(url('admin/logout')) ?>" class="side-logout">
          <?= csrf_field() ?>
          <button type="submit"><?= icon('logout') ?><span>Log out</span></button>
        </form>
        <a class="side-site" href="<?= e(url('')) ?>" target="_blank" rel="noopener"><?= icon('external') ?> View website</a>
      </aside>
      <section class="admin-main">
        <?php foreach (flashes() as $f): ?>
          <div class="alert alert-<?= e($f['type']) ?>" role="status"><?= icon($f['type'] === 'success' ? 'check-circle' : 'alert') ?><span><?= e($f['msg']) ?></span></div>
        <?php endforeach; ?>
        <?= $content ?>
      </section>
    </div>
  </div>

  <footer class="site-footer">
    <div class="container footer-inner">
      <span>© <?= date('Y') ?> Technofra</span>
      <nav><a href="<?= e(url('privacy-policy')) ?>">Privacy Policy</a></nav>
    </div>
  </footer>
  <div class="toast" id="toast" role="status" aria-live="polite"></div>
  <script>
    window.APP = {
      base: <?= json_encode(base_path()) ?>,
      csrf: <?= json_encode(csrf_token()) ?>
    };
  </script>
  <script src="<?= e(asset('js/app.js')) ?>" defer></script>
</body>

</html>