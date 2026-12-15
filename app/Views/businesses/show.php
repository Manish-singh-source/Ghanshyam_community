<?php
/** @var array $biz @var array $photos @var array $hours @var ?array $ownerCard */
$services = list_json($biz['services']);
$address = $biz['address'] . ', ' . $biz['city'] . ', ' . $biz['state'] . ' – ' . $biz['pincode'];
$wa = $biz['whatsapp'] ?: $biz['mobile'];
$logo = $photos['logo']['file_path'] ?? null;
$cover = $photos['cover']['file_path'] ?? null;
$ref = (string)($_SERVER['HTTP_REFERER'] ?? '');
$back = str_starts_with($ref, abs_url('directory')) ? $ref : url('directory');
?>
<section class="page-head container">
  <h1>Search <span class="hl">businesses</span></h1>
  <p class="lead">Find and explore businesses in the <?= e(setting('site_name', 'Ghanshyam Enclave')) ?> community.</p>
</section>

<div class="container">
  <div class="glass panel">
    <a class="btn btn-outline btn-sm pill-back" href="<?= e($back) ?>"><?= icon('chevron-left') ?> Back to search</a>
    <?php if ($biz['status'] !== 'Live'): ?>
      <div class="alert alert-warn"><?= icon('lock') ?><span>Admin preview — this listing is <b><?= e($biz['status']) ?></b> and is not visible to the public.</span></div>
    <?php endif; ?>

    <article class="biz">
      <header class="biz-head<?= $cover ? ' has-cover' : '' ?>">
        <?php if ($cover): ?><div class="biz-cover"><img src="<?= e(url($cover)) ?>" alt="<?= e($biz['business_name']) ?> cover photo"></div><?php endif; ?>
        <div class="biz-head-row">
          <div class="biz-logo">
            <?php if ($logo): ?><img src="<?= e(url($logo)) ?>" alt="<?= e($biz['business_name']) ?> logo">
            <?php else: ?><span><?= e(initials($biz['business_name'])) ?></span><?php endif; ?>
          </div>
          <div class="biz-title">
            <h2><?= e($biz['business_name']) ?></h2>
            <div class="chips">
              <span class="chip"><?= icon('briefcase') ?><?= e($biz['subcategory_name'] ?: $biz['category_name']) ?></span>
              <span class="chip"><?= icon('pin') ?><?= e($biz['city']) ?></span>
              <?php if ($biz['year_started']): ?><span class="chip"><?= icon('calendar') ?>Since <?= (int)$biz['year_started'] ?></span><?php endif; ?>
            </div>
          </div>
          <div class="biz-actions">
            <div class="btn-row">
              <a class="btn btn-primary" href="tel:+91<?= e($biz['mobile']) ?>"><?= icon('phone') ?> Call</a>
              <a class="btn btn-primary" href="https://wa.me/91<?= e($wa) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> WhatsApp</a>
              <a class="btn btn-primary" href="mailto:<?= e($biz['email']) ?>"><?= icon('mail') ?> Email</a>
              <a class="btn btn-primary" href="<?= e(maps_directions_url($biz['maps_link'], $address)) ?>" target="_blank" rel="noopener"><?= icon('pin') ?> Directions</a>
            </div>
            <?php if ($ownerCard): ?>
              <a class="owner-card-link" href="<?= e(url('card/' . $ownerCard['slug'])) ?>">View owner’s digital card</a>
            <?php endif; ?>
          </div>
        </div>
      </header>

      <div class="biz-grid">
        <div class="biz-main">
          <section class="box">
            <h3><?= icon('info') ?> About</h3>
            <p><?= nl2br(e($biz['about'])) ?></p>
            <?php if ($biz['website']): ?>
              <p><a href="<?= e($biz['website']) ?>" target="_blank" rel="noopener nofollow"><?= icon('globe') ?> <?= e(short_url($biz['website'])) ?></a></p>
            <?php endif; ?>
          </section>
          <?php if ($services): ?>
            <section class="box">
              <h3><?= icon('layers') ?> Services</h3>
              <ul class="checks cols"><?php foreach ($services as $s): ?><li><?= icon('check') ?><?= e($s) ?></li><?php endforeach; ?></ul>
            </section>
          <?php endif; ?>
          <?php if ($photos['gallery']): ?>
            <section class="box">
              <h3><?= icon('image') ?> Photos</h3>
              <div class="gallery">
                <?php foreach ($photos['gallery'] as $i => $g): ?>
                  <a href="<?= e(url($g['file_path'])) ?>" target="_blank" rel="noopener"><img src="<?= e(url($g['file_path'])) ?>" alt="<?= e($biz['business_name']) ?> photo <?= $i + 1 ?>" loading="lazy"></a>
                <?php endforeach; ?>
              </div>
            </section>
          <?php endif; ?>
        </div>
        <aside class="biz-side">
          <?php if ($hours): ?>
            <section class="box">
              <h3><?= icon('clock') ?> Working hours</h3>
              <table class="hours">
                <?php foreach ($hours as [$days, $time]): ?>
                  <tr><th><?= e($days) ?></th><td class="<?= $time === 'Closed' ? 'closed' : '' ?>"><?= e($time) ?></td></tr>
                <?php endforeach; ?>
              </table>
            </section>
          <?php endif; ?>
          <section class="box">
            <h3><?= icon('pin') ?> Address</h3>
            <p><?= e($address) ?></p>
            <div class="map">
              <iframe title="Map showing <?= e($biz['business_name']) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                      src="https://maps.google.com/maps?q=<?= e(rawurlencode($address)) ?>&z=15&output=embed"></iframe>
            </div>
          </section>
        </aside>
      </div>
    </article>
  </div>
</div>
