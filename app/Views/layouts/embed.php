<?php
/**
 * Bare layout for forms shown inside a home page popup (an <iframe>).
 * No header, footer or backdrop. Forms post inside the frame, so errors stay in the popup;
 * on success the controller opens the next page in the whole window (BusinessController::leaveFrame).
 * @var string $content
 */
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title><?= e($title ?? setting('site_name', 'Ghanshyam Enclave')) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Montserrat:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
</head>

<body class="embed">
  <main id="main">
    <?php foreach (flashes() as $f): ?>
      <div class="alert alert-<?= e($f['type']) ?>" role="status"><?= icon($f['type'] === 'success' ? 'check-circle' : 'alert') ?><span><?= e($f['msg']) ?></span></div>
    <?php endforeach; ?>
    <?= $content ?>
  </main>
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
