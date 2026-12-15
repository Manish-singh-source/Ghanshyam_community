<?php
/** @var array $biz @var array $photos @var ?array $ownerCard
 *  Shows only what the public List Business form collects (no hours, year, gallery or GST). */
$services = list_json($biz['services']);
$address = $biz['address'] . ', ' . $biz['city'] . ', ' . $biz['state'] . ' – ' . $biz['pincode'];
$logo = $photos['logo']['file_path'] ?? null;
$cover = $photos['cover']['file_path'] ?? null;
$ref = (string)($_SERVER['HTTP_REFERER'] ?? '');
$back = str_starts_with($ref, abs_url('directory')) ? $ref : url('directory');
$category = $biz['subcategory_name'] ?: $biz['category_name'];
$mapsUrl = maps_directions_url($biz['maps_link'], $address);

// Headline in the home-page style: last word in cyan
$name = trim($biz['business_name']);
$cut = mb_strrpos($name, ' ');
$nameHead = $cut === false ? '' : mb_substr($name, 0, $cut + 1);
$nameTail = $cut === false ? $name : mb_substr($name, $cut + 1);

?>
<!-- Hero on the photo: same eyebrow + headline style as the home and search pages -->
<section class="container bz-hero">
  <div class="bz-top">
    <a class="dir-back" href="<?= e($back) ?>"><?= icon('chevron-left') ?> Back to search</a>
    <button class="dir-back bz-share" type="button" data-share="<?= e(abs_url('business/' . $biz['slug'])) ?>" data-share-title="<?= e($name) ?>"><?= icon('share') ?> Share</button>
  </div>

  <?php if ($biz['status'] !== 'Live'): ?>
    <div class="alert alert-warn"><?= icon('lock') ?><span>Admin preview — this listing is <b><?= e($biz['status']) ?></b> and is not visible to the public.</span></div>
  <?php endif; ?>

  <div class="bz-id">
    <div class="bz-logo">
      <?php if ($logo): ?><img src="<?= e(url($logo)) ?>" alt="<?= e($name) ?> logo">
      <?php else: ?><span><?= e(initials($name)) ?></span><?php endif; ?>
    </div>
    <div class="bz-id-text">
      <p class="eyebrow bz-eyebrow"><?= e($category ?: 'Business') ?></p>
      <h1 class="bz-title"><?= e($nameHead) ?><span class="hl"><?= e($nameTail) ?></span></h1>
      <p class="bz-facts">
        <span><?= icon('pin') ?><?= e($biz['city']) ?></span>
        <?php if ($biz['website']): ?><span><?= icon('globe') ?><a href="<?= e($biz['website']) ?>" target="_blank" rel="noopener nofollow"><?= e(short_url($biz['website'])) ?></a></span><?php endif; ?>
      </p>
    </div>
  </div>
</section>

<div class="container bz">
  <!-- Contact strip: glass bar split by thin dividers, like the home and search bars -->
  <nav class="bz-strip" aria-label="Contact <?= e($name) ?>">
    <a class="bz-seg" href="tel:+91<?= e($biz['mobile']) ?>">
      <span class="bz-seg-label">Mobile</span>
      <span class="bz-seg-value"><?= icon('phone') ?><?= e(format_mobile($biz['mobile'])) ?></span>
    </a>
    <?php if ($biz['whatsapp']): ?>
      <a class="bz-seg" href="https://wa.me/91<?= e($biz['whatsapp']) ?>" target="_blank" rel="noopener">
        <span class="bz-seg-label">WhatsApp</span>
        <span class="bz-seg-value"><?= icon('whatsapp') ?><?= e(format_mobile($biz['whatsapp'])) ?></span>
      </a>
    <?php endif; ?>
    <a class="bz-seg bz-seg-mail" href="mailto:<?= e($biz['email']) ?>">
      <span class="bz-seg-label">Email</span>
      <span class="bz-seg-value"><?= icon('mail') ?><span><?= e($biz['email']) ?></span></span>
    </a>
    <div class="bz-seg bz-seg-go">
      <a class="btn btn-primary" href="tel:+91<?= e($biz['mobile']) ?>">Call now <?= icon('arrow-right') ?></a>
    </div>
  </nav>

  <?php if ($cover): ?>
    <div class="bz-cover"><img src="<?= e(url($cover)) ?>" alt="<?= e($name) ?> cover photo"></div>
  <?php endif; ?>

  <div class="bz-grid">
    <div class="bz-main">
      <section class="bz-card bz-c-about">
        <h2 class="bz-h">About the Business</h2>
        <p class="bz-about"><?= nl2br(e($biz['about'])) ?></p>

        <?php if ($services): ?>
          <h3 class="bz-h bz-h-sm">Services / Products</h3>
          <ul class="bz-services"><?php foreach ($services as $s): ?><li><?= icon('check') ?><?= e($s) ?></li><?php endforeach; ?></ul>
        <?php endif; ?>
      </section>

      <section class="bz-card bz-c-loc">
        <div class="bz-h-row">
          <h2 class="bz-h">Location details</h2>
          <a class="btn btn-outline btn-sm" href="<?= e($mapsUrl) ?>" target="_blank" rel="noopener">Get directions <?= icon('arrow-right') ?></a>
        </div>
        <div class="bz-map">
          <p class="bz-address"><?= icon('pin') ?><span><?= e($address) ?></span></p>
          <iframe title="Map showing <?= e($name) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                  src="https://maps.google.com/maps?q=<?= e(rawurlencode($address)) ?>&z=15&output=embed"></iframe>
        </div>
      </section>
    </div>

    <aside class="bz-side">
      <section class="bz-card bz-c-glance">
        <h2 class="bz-h">Basic details</h2>
        <dl class="bz-facts-list">
          <div><dt>Owner Name</dt><dd><?= e($biz['owner_name']) ?></dd></div>
          <?php if ($biz['category_name']): ?><div><dt>Category</dt><dd><?= e($biz['category_name']) ?></dd></div><?php endif; ?>
          <?php if ($biz['subcategory_name']): ?><div><dt>Sub-Category</dt><dd><?= e($biz['subcategory_name']) ?></dd></div><?php endif; ?>
          <?php if ($biz['website']): ?><div><dt>Website</dt><dd><a href="<?= e($biz['website']) ?>" target="_blank" rel="noopener nofollow"><?= e(short_url($biz['website'])) ?></a></dd></div><?php endif; ?>
        </dl>
      </section>

      <?php if ($ownerCard): ?>
        <a class="bz-card bz-owner" href="<?= e(url('card/' . $ownerCard['slug'])) ?>">
          <i><?= icon('card') ?></i>
          <span><b>Owner’s digital card</b><small>Save contact, socials and more</small></span>
          <?= icon('arrow-right') ?>
        </a>
      <?php endif; ?>
    </aside>
  </div>
</div>
