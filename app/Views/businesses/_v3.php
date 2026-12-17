<?php /* TEMPORARY design trial 3: "Dark glass". Included from show.php when ?v=3. */ ?>
<style>
  .v3 { padding-bottom: 56px; color: #fff; }
  .v3 .bz-top { margin-bottom: 26px; }
  .v3-glass { border-radius: var(--radius); background: rgba(8, 26, 72, .55); -webkit-backdrop-filter: blur(22px) saturate(1.4); backdrop-filter: blur(22px) saturate(1.4);
    border: 1px solid rgba(255,255,255,.14); box-shadow: 0 18px 44px rgba(0,0,0,.3), inset 0 1px 0 rgba(255,255,255,.1); }
  /* header panel */
  .v3-head { display: flex; align-items: center; gap: 24px; padding: 28px 30px; }
  .v3-logo { flex: none; display: grid; place-items: center; width: 92px; height: 92px; border-radius: 24px; overflow: hidden; background: #fff; box-shadow: 0 0 0 1px rgba(255,255,255,.2), 0 12px 28px rgba(0,0,0,.35); }
  .v3-logo img { max-width: 84%; max-height: 84%; object-fit: contain; }
  .v3-logo span { display: grid; place-items: center; width: 100%; height: 100%; background: linear-gradient(160deg, var(--cyan), var(--navy-2)); color: #fff; font: 600 32px var(--font-head); }
  .v3-id { flex: 1; min-width: 0; }
  .v3-cat { display: inline-block; margin: 0 0 10px; padding: 5px 12px; border-radius: 999px; background: rgba(25,179,232,.18); color: #8fdcff; font: 600 11.5px/1.3 var(--font-head); letter-spacing: .18em; text-transform: uppercase; }
  .v3-name { margin: 0; font: 500 clamp(32px, 4vw, 48px)/1.06 var(--font-head); letter-spacing: -.01em; word-break: break-word; }
  .v3-name .hl { color: var(--cyan); }
  .v3-city { display: inline-flex; align-items: center; gap: 6px; margin: 10px 0 0; color: rgba(255,255,255,.75); font-size: 15px; }
  .v3-city .ic { width: 16px; height: 16px; }
  .v3-acts { display: flex; flex-wrap: wrap; gap: 10px; }
  .v3-act { display: inline-flex; align-items: center; gap: 8px; min-height: 46px; padding: 0 20px; border-radius: 14px; text-decoration: none; color: #fff;
    font: 600 14.5px/1 var(--font-body); background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.18); transition: background .15s; }
  .v3-act:hover { background: rgba(255,255,255,.16); }
  .v3-act.is-main { background: var(--cyan); border-color: var(--cyan); color: #04163d; }
  .v3-act .ic { width: 18px; height: 18px; }
  /* body grid */
  .v3-grid { display: grid; grid-template-columns: minmax(0, 1.7fr) minmax(0, 1fr); gap: 20px; margin-top: 20px; align-items: start; }
  .v3-col { display: grid; gap: 20px; min-width: 0; }
  .v3-box { padding: 26px 28px; }
  .v3-h { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin: 0 0 14px; color: rgba(255,255,255,.6); font: 600 12px/1.3 var(--font-head); letter-spacing: .22em; text-transform: uppercase; }
  .v3-h a { color: var(--cyan); letter-spacing: 0; text-transform: none; font: 600 14px var(--font-body); text-decoration: none; display: inline-flex; align-items: center; gap: 6px; }
  .v3-h .ic { width: 15px; height: 15px; }
  .v3-h.gap { margin-top: 26px; }
  .v3-about { margin: 0; color: rgba(255,255,255,.92); font-size: 16px; line-height: 1.75; }
  .v3-svc { list-style: none; display: flex; flex-wrap: wrap; gap: 8px; margin: 0; padding: 0; }
  .v3-svc li { display: inline-flex; align-items: center; gap: 7px; padding: 8px 14px; border-radius: 999px; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.16); font-size: 14px; }
  .v3-svc .ic { width: 15px; height: 15px; color: var(--cyan); stroke-width: 3; }
  .v3-addr { display: flex; gap: 8px; margin: 0 0 14px; color: rgba(255,255,255,.85); font-size: 14.5px; }
  .v3-addr .ic { flex: none; width: 17px; height: 17px; margin-top: 1px; color: var(--cyan); }
  .v3-map { height: 280px; border-radius: 16px; overflow: hidden; border: 1px solid rgba(255,255,255,.18); }
  .v3-map iframe { display: block; width: 100%; height: 100%; border: 0; filter: saturate(.85); }
  .v3-contact { list-style: none; display: grid; gap: 4px; margin: 0; padding: 0; }
  .v3-contact a { display: flex; align-items: center; gap: 12px; min-width: 0; padding: 10px 12px; margin: 0 -12px; border-radius: 12px; color: #fff; text-decoration: none; font-size: 15px; transition: background .15s; }
  .v3-contact a:hover { background: rgba(255,255,255,.08); }
  .v3-contact a span { min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
  .v3-contact .ic { flex: none; width: 34px; height: 34px; padding: 8px; border-radius: 10px; background: rgba(25,179,232,.18); color: var(--cyan); }
  .v3-owner b { display: block; font-size: 16px; }
  .v3-owner a { display: inline-flex; align-items: center; gap: 8px; margin-top: 14px; padding: 10px 16px; border-radius: 12px; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.18); color: #fff; font: 600 14px var(--font-body); text-decoration: none; }
  .v3-owner a:hover { background: rgba(255,255,255,.16); }
  .v3-owner .ic { width: 16px; height: 16px; }
  @media (min-width: 901px) { .v3-side { position: sticky; top: 20px; } }
  @media (max-width: 900px) {
    .v3-head { flex-wrap: wrap; }
    .v3-acts { width: 100%; }
    .v3-grid { grid-template-columns: 1fr; gap: 16px; margin-top: 16px; }
    .v3-col { gap: 16px; }
  }
  @media (max-width: 640px) {
    .v3-head { padding: 22px 18px; gap: 16px; }
    .v3-logo { width: 68px; height: 68px; border-radius: 18px; }
    .v3-logo span { font-size: 24px; }
    .v3-name { font-size: 30px; }
    .v3-acts { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
    .v3-act { justify-content: center; padding: 0 8px; }
    .v3-box { padding: 20px 18px; }
    .v3-glass { border-radius: 18px; }
    .v3-map { height: 220px; }
  }
</style>

<div class="container v3">
  <div class="bz-top">
    <a class="dir-back" href="<?= e($back) ?>"><?= icon('chevron-left') ?> Back to search</a>
    <button class="dir-back bz-share" type="button" data-share="<?= e(abs_url('business/' . $biz['slug'])) ?>" data-share-title="<?= e($name) ?>"><?= icon('share') ?> Share</button>
  </div>
  <?php if ($biz['status'] !== 'Live'): ?>
    <div class="alert alert-warn" style="margin-bottom:18px"><?= icon('lock') ?><span>Admin preview — this listing is <b><?= e($biz['status']) ?></b> and is not visible to the public.</span></div>
  <?php endif; ?>

  <header class="v3-glass v3-head">
    <div class="v3-logo"><?php if ($logo): ?><img src="<?= e(url($logo)) ?>" alt="<?= e($name) ?> logo"><?php else: ?><span><?= e(initials($name)) ?></span><?php endif; ?></div>
    <div class="v3-id">
      <p class="v3-cat"><?= e($category ?: 'Business') ?></p>
      <h1 class="v3-name"><?= e($nameHead) ?><span class="hl"><?= e($nameTail) ?></span></h1>
      <p class="v3-city"><?= icon('pin') ?><?= e($biz['city']) ?></p>
    </div>
    <nav class="v3-acts" aria-label="Contact <?= e($name) ?>">
      <a class="v3-act is-main" href="tel:+91<?= e($biz['mobile']) ?>"><?= icon('phone') ?> Call now</a>
      <?php if ($biz['whatsapp']): ?><a class="v3-act" href="https://wa.me/91<?= e($biz['whatsapp']) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> WhatsApp</a><?php endif; ?>
    </nav>
  </header>

  <div class="v3-grid">
    <div class="v3-col">
      <?php if ($about !== '' || $services): ?>
        <section class="v3-glass v3-box">
          <?php if ($about !== ''): ?><h2 class="v3-h">About</h2><p class="v3-about"><?= nl2br(e($about)) ?></p><?php endif; ?>
          <?php if ($services): ?>
            <h2 class="v3-h<?= $about !== '' ? ' gap' : '' ?>">Services</h2>
            <ul class="v3-svc"><?php foreach ($services as $s): ?><li><?= icon('check') ?><?= e($s) ?></li><?php endforeach; ?></ul>
          <?php endif; ?>
        </section>
      <?php endif; ?>
      <section class="v3-glass v3-box">
        <h2 class="v3-h">Location <a href="<?= e($mapsUrl) ?>" target="_blank" rel="noopener">Directions <?= icon('arrow-right') ?></a></h2>
        <p class="v3-addr"><?= icon('pin') ?><span><?= e($address) ?></span></p>
        <div class="v3-map"><iframe title="Map showing <?= e($name) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
          src="https://maps.google.com/maps?q=<?= e(rawurlencode($address)) ?>&z=15&output=embed"></iframe></div>
      </section>
    </div>
    <aside class="v3-col v3-side">
      <section class="v3-glass v3-box">
        <h2 class="v3-h">Contact</h2>
        <ul class="v3-contact">
          <li><a href="tel:+91<?= e($biz['mobile']) ?>"><?= icon('phone') ?><span><?= e(format_mobile($biz['mobile'])) ?></span></a></li>
          <?php if ($biz['whatsapp'] && $biz['whatsapp'] !== $biz['mobile']): ?><li><a href="https://wa.me/91<?= e($biz['whatsapp']) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?><span><?= e(format_mobile($biz['whatsapp'])) ?></span></a></li><?php endif; ?>
          <li><a href="mailto:<?= e($biz['email']) ?>"><?= icon('mail') ?><span><?= e($biz['email']) ?></span></a></li>
          <?php if ($biz['website']): ?><li><a href="<?= e($biz['website']) ?>" target="_blank" rel="noopener nofollow"><?= icon('globe') ?><span><?= e(short_url($biz['website'])) ?></span></a></li><?php endif; ?>
        </ul>
      </section>
      <section class="v3-glass v3-box v3-owner">
        <h2 class="v3-h">Owner</h2>
        <b><?= e($biz['owner_name']) ?></b>
        <?php if ($ownerCard): ?><a href="<?= e(url('card/' . $ownerCard['slug'])) ?>"><?= icon('card') ?> View digital card <?= icon('arrow-right') ?></a><?php endif; ?>
      </section>
    </aside>
  </div>
</div>
