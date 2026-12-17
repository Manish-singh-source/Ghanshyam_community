<?php
/** @var array $biz @var array $photos @var ?array $ownerCard
 *  Shows only what the public List Business form collects (no hours, year, gallery or GST).
 *  Layout: a profile card (logo, name, buttons, contact, owner) that stays in view on desktop,
 *  and the details (About + Services, Location) beside it. Phones: the card on top. */
$services = array_values(array_filter(list_json($biz['services']), 'is_string'));
$address = $biz['address'] . ', ' . $biz['city'] . ', ' . $biz['state'] . ' – ' . $biz['pincode'];
$logo = $photos['logo']['file_path'] ?? null;
$cover = $photos['cover']['file_path'] ?? null;
$ref = (string)($_SERVER['HTTP_REFERER'] ?? '');
$back = str_starts_with($ref, abs_url('directory')) ? $ref : url('directory');
$category = $biz['subcategory_name'] ?: $biz['category_name'];
$mapsUrl = maps_directions_url($biz['maps_link'], $address);
$about = trim((string)$biz['about']);
$name = trim($biz['business_name']);
// last word in cyan, like the home and search headlines
$cut = mb_strrpos($name, ' ');
$nameHead = $cut === false ? '' : mb_substr($name, 0, $cut + 1);
$nameTail = $cut === false ? $name : mb_substr($name, $cut + 1);

// TEMPORARY design trial: ?v=1, ?v=2 or ?v=3 shows one of three candidate layouts.
// Remove this block (and the _v*.php files) once a design is chosen.
$trial = (int)($_GET['v'] ?? 0);
if (in_array($trial, [1, 2, 3], true)) {
    require __DIR__ . '/_v' . $trial . '.php';
    return;
}
?>
<section class="container bz-hero">
  <div class="bz-top">
    <a class="dir-back" href="<?= e($back) ?>"><?= icon('chevron-left') ?> Back to search</a>
    <button class="dir-back bz-share" type="button" data-share="<?= e(abs_url('business/' . $biz['slug'])) ?>" data-share-title="<?= e($name) ?>"><?= icon('share') ?> Share</button>
  </div>

  <?php if ($biz['status'] !== 'Live'): ?>
    <div class="alert alert-warn"><?= icon('lock') ?><span>Admin preview — this listing is <b><?= e($biz['status']) ?></b> and is not visible to the public.</span></div>
  <?php endif; ?>
</section>

<div class="container bz">
  <div class="bz-layout">
    <!-- Profile card: who they are and how to reach them -->
    <aside class="bz-profile">
      <?php if ($cover): ?>
        <div class="bz-banner"><img src="<?= e(url($cover)) ?>" alt="<?= e($name) ?> cover photo"></div>
      <?php endif; ?>
      <div class="bz-logo">
        <?php if ($logo): ?><img src="<?= e(url($logo)) ?>" alt="<?= e($name) ?> logo">
        <?php else: ?><span><?= e(initials($name)) ?></span><?php endif; ?>
      </div>

      <p class="bz-cat"><?= e($category ?: 'Business') ?></p>
      <h1 class="bz-name"><?= e($nameHead) ?><span class="hl"><?= e($nameTail) ?></span></h1>
      <p class="bz-sub"><?= icon('pin') ?><?= e($biz['city']) ?></p>

      <div class="bz-buttons">
        <a class="btn btn-primary bz-call" href="tel:+91<?= e($biz['mobile']) ?>"><?= icon('phone') ?> Call now</a>
        <?php if ($biz['whatsapp']): ?>
          <a class="btn btn-outline" href="https://wa.me/91<?= e($biz['whatsapp']) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> WhatsApp</a>
        <?php endif; ?>
        <a class="btn btn-outline" href="mailto:<?= e($biz['email']) ?>"><?= icon('mail') ?> Email</a>
      </div>

      <ul class="bz-contact">
        <li><?= icon('phone') ?><a href="tel:+91<?= e($biz['mobile']) ?>"><?= e(format_mobile($biz['mobile'])) ?></a></li>
        <?php if ($biz['whatsapp'] && $biz['whatsapp'] !== $biz['mobile']): ?>
          <li><?= icon('whatsapp') ?><a href="https://wa.me/91<?= e($biz['whatsapp']) ?>" target="_blank" rel="noopener"><?= e(format_mobile($biz['whatsapp'])) ?></a></li>
        <?php endif; ?>
        <li><?= icon('mail') ?><a href="mailto:<?= e($biz['email']) ?>"><?= e($biz['email']) ?></a></li>
        <?php if ($biz['website']): ?>
          <li><?= icon('globe') ?><a href="<?= e($biz['website']) ?>" target="_blank" rel="noopener nofollow"><?= e(short_url($biz['website'])) ?></a></li>
        <?php endif; ?>
      </ul>

      <div class="bz-owner">
        <span class="bz-owner-who"><small>Owner</small><?= e($biz['owner_name']) ?></span>
        <?php if ($ownerCard): ?>
          <a href="<?= e(url('card/' . $ownerCard['slug'])) ?>"><?= icon('card') ?> Digital card <?= icon('arrow-right') ?></a>
        <?php endif; ?>
      </div>
    </aside>

    <!-- Details -->
    <div class="bz-content">
      <?php if ($about !== '' || $services): ?>
        <section class="bz-box">
          <?php if ($about !== ''): ?>
            <h2 class="bz-h eyebrow">About</h2>
            <p class="bz-about"><?= nl2br(e($about)) ?></p>
          <?php endif; ?>
          <?php if ($services): ?>
            <h2 class="eyebrow bz-h<?= $about !== '' ? ' bz-h-gap' : '' ?>">Services</h2>
            <ul class="bz-services"><?php foreach ($services as $s): ?><li><?= icon('check') ?><?= e($s) ?></li><?php endforeach; ?></ul>
          <?php endif; ?>
        </section>
      <?php endif; ?>

      <section class="bz-box">
        <div class="bz-h-row">
          <h2 class="bz-h eyebrow">Location</h2>
          <a class="bz-dir" href="<?= e($mapsUrl) ?>" target="_blank" rel="noopener">Directions <?= icon('arrow-right') ?></a>
        </div>
        <p class="bz-address"><?= icon('pin') ?><span><?= e($address) ?></span></p>
        <div class="bz-map">
          <iframe title="Map showing <?= e($name) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                  src="https://maps.google.com/maps?q=<?= e(rawurlencode($address)) ?>&z=15&output=embed"></iframe>
        </div>
      </section>
    </div>
  </div>
</div>
