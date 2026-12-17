<?php

/** @var string $content */
$title = $title ?? setting('site_name', 'Ghanshyam Enclave');
$siteName = setting('site_name', 'Ghanshyam Enclave');
$fullTitle = isset($page) && $page === 'home' ? $title : $title . ' | ' . $siteName;
$metaDesc = $meta_desc ?? 'Ghanshyam Enclave Commercial Community Society — digital business cards and business directory.';
$ogImage = !empty($og_image) ? abs_url($og_image) : abs_url('assets/img/hero.jpg');
$heroImg = setting('hero_image') ? url(setting('hero_image')) : asset('img/hero.jpg');
$homeImg = $heroImg;
// Background video (home-bg) on every public page when the file is present; the photo stays as the fallback.
// Phones (up to 820px, where the phone layout starts) get their own clip home-bg-mob when it exists.
$bgName = 'home-bg';
$bgVideo = is_file(PUBLIC_PATH . '/assets/video/' . $bgName . '.mp4');
$bgMobile = is_file(PUBLIC_PATH . '/assets/video/' . $bgName . '-mob.mp4');
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($fullTitle) ?></title>
  <meta name="description" content="<?= e($metaDesc) ?>">
  <?php if (!empty($noindex)): ?>
    <meta name="robots" content="noindex"><?php endif; ?>
  <?php if (!empty($canonical)): ?>
    <link rel="canonical" href="<?= e($canonical) ?>"><?php endif; ?>
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="<?= e($siteName) ?>">
  <meta property="og:title" content="<?= e($title) ?>">
  <meta property="og:description" content="<?= e($metaDesc) ?>">
  <meta property="og:image" content="<?= e($ogImage) ?>">
  <?php if (!empty($canonical)): ?>
    <meta property="og:url" content="<?= e($canonical) ?>"><?php endif; ?>
  <meta name="twitter:card" content="summary_large_image">
  <meta name="theme-color" content="#0b2f86">
  <link rel="icon" href="<?= e(asset('img/favicon.svg')) ?>" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Montserrat:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
  <style>
    :root {
      --hero-img: url("<?= e($heroImg) ?>");
      --home-img: url("<?= e($homeImg) ?>");
    }
  </style>
</head>

<body class="site <?= isset($page) ? 'page-' . e($page) : '' ?><?= $bgVideo ? ' has-video' : '' ?>">
  <a class="skip" href="#main">Skip to content</a>
  <div class="scene" aria-hidden="true">
    <div class="scene-img"></div>
    <?php if ($bgVideo): ?>
      <video class="scene-video" autoplay muted loop playsinline preload="auto" poster="<?= e(asset('video/' . $bgName . '.jpg')) ?>" data-bg-video<?= $bgMobile ? ' data-poster-mobile="' . e(asset('video/' . $bgName . '-mob.jpg')) . '"' : '' ?>>
        <?php if ($bgMobile): ?>
          <!-- the browser plays the first source whose media matches: wide screens first, then the upright phone file -->
          <source src="<?= e(asset('video/' . $bgName . '.mp4')) ?>" type="video/mp4" media="(min-width: 821px)">
          <source src="<?= e(asset('video/' . $bgName . '-mob.mp4')) ?>" type="video/mp4">
        <?php else: ?>
          <source src="<?= e(asset('video/' . $bgName . '.mp4')) ?>" type="video/mp4">
        <?php endif; ?>
      </video>
    <?php endif; ?>
  </div>

  <header class="site-header container">
    <?= site_logo() ?>
    <span class="header-divider" aria-hidden="true"></span>
    <?php if (isset($page) && $page === 'home'): ?>
    <?php else: ?>
      <span class="header-eyebrow"><?= e(setting('hero_eyebrow', 'Commercial Community Society')) ?></span>
    <?php endif; ?>
  </header>

  <main id="main">
    <?php foreach (flashes() as $f): ?>
      <div class="container">
        <div class="alert alert-<?= e($f['type']) ?>" role="status"><?= icon($f['type'] === 'success' ? 'check-circle' : 'alert') ?><span><?= e($f['msg']) ?></span></div>
      </div>
    <?php endforeach; ?>
    <?= $content ?>
  </main>

  <footer class="site-footer">
    <div class="container footer-inner">
      <span>© <?= date('Y') ?> Technofra</span>
      <nav aria-label="Footer">
        <a href="<?= e(url('privacy-policy')) ?>">Privacy Policy</a>
        <a href="<?= e(url('terms')) ?>">Terms</a>
      </nav>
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