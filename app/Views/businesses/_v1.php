<?php /* TEMPORARY design trial 1: "Hero banner". Included from show.php when ?v=1. */ ?>
<style>
  .v1-hero { padding: 4px 0 30px; }
  .v1-id { display: flex; align-items: center; gap: 26px; margin-top: 30px; }
  .v1-logo { flex: none; display: grid; place-items: center; width: 104px; height: 104px; border-radius: 28px; overflow: hidden;
    background: #fff; border: 4px solid rgba(255,255,255,.95); box-shadow: 0 0 0 8px rgba(25,179,232,.18), 0 16px 34px rgba(0,0,0,.3); }
  .v1-logo img { max-width: 84%; max-height: 84%; object-fit: contain; }
  .v1-logo span { display: grid; place-items: center; width: 100%; height: 100%; background: linear-gradient(180deg, var(--navy-2), var(--navy)); color: #fff; font: 600 34px var(--font-head); }
  .v1-id .eyebrow { margin-bottom: 14px; }
  .v1-id .eyebrow::after { width: 64px; margin-top: 12px; }
  .v1-title { margin: 0; color: #fff; font: 500 clamp(40px, 5vw, 64px)/1.04 var(--font-head); letter-spacing: -.01em; text-shadow: 0 2px 18px rgba(0,0,0,.25); word-break: break-word; }
  .v1-title .hl { color: var(--cyan); }
  .v1-city { display: inline-flex; align-items: center; gap: 6px; margin: 12px 0 0; color: rgba(255,255,255,.9); font-size: 16px; }
  .v1-city .ic { width: 17px; height: 17px; }
  .v1-acts { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 30px; }
  .v1-act { display: inline-flex; align-items: center; gap: 8px; min-height: 48px; padding: 0 24px; border-radius: 999px; text-decoration: none;
    font: 600 15px/1 var(--font-body); color: #fff; background: rgba(255,255,255,.14); border: 1px solid rgba(255,255,255,.4);
    -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px); transition: background .15s; }
  .v1-act:hover { background: rgba(255,255,255,.26); }
  .v1-act.is-main { background: var(--cyan); border-color: var(--cyan); color: #06204f; }
  .v1-act .ic { width: 18px; height: 18px; }
  .v1-body { padding-bottom: 56px; }
  .v1-panel { display: grid; grid-template-columns: minmax(0, 1.6fr) minmax(0, 1fr); border-radius: var(--radius); overflow: hidden;
    background: rgba(255,255,255,.78); -webkit-backdrop-filter: blur(20px) saturate(1.3); backdrop-filter: blur(20px) saturate(1.3);
    border: 1px solid rgba(255,255,255,.55); box-shadow: 0 14px 40px rgba(6,22,64,.28); }
  .v1-col { padding: 30px 32px; }
  .v1-col + .v1-col { border-left: 1px solid rgba(11,47,122,.12); background: rgba(255,255,255,.35); }
  .v1-panel .eyebrow, .has-video .v1-panel .eyebrow { color: var(--navy-dark); font-size: 12.5px; letter-spacing: .24em; margin: 0 0 14px; }
  .v1-panel .eyebrow::after { width: 40px; height: 3px; margin-top: 10px; }
  .v1-panel .eyebrow.gap { margin-top: 28px; }
  .v1-about { margin: 0; color: var(--ink); font-size: 16px; line-height: 1.75; }
  .v1-svc { list-style: none; display: flex; flex-wrap: wrap; gap: 8px; margin: 0; padding: 0; }
  .v1-svc li { display: inline-flex; align-items: center; gap: 7px; padding: 8px 14px; border-radius: 999px; background: #fff; color: var(--navy-dark); font-size: 14px; font-weight: 500; box-shadow: 0 2px 8px rgba(6,22,64,.06); }
  .v1-svc .ic { width: 15px; height: 15px; color: var(--cyan); stroke-width: 3; }
  .v1-contact { list-style: none; display: grid; gap: 14px; margin: 0; padding: 0; }
  .v1-contact li { display: flex; align-items: center; gap: 12px; min-width: 0; font-size: 15px; }
  .v1-contact .ic { flex: none; width: 34px; height: 34px; padding: 8px; border-radius: 10px; background: linear-gradient(180deg, var(--navy-2), var(--navy)); color: #fff; }
  .v1-contact a { min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; color: var(--ink); text-decoration: none; }
  .v1-contact a:hover { color: var(--navy-2); text-decoration: underline; }
  .v1-owner { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
  .v1-owner b { color: var(--ink); font-size: 15.5px; }
  .v1-owner a { display: inline-flex; align-items: center; gap: 6px; color: var(--navy-2); font: 600 14px var(--font-body); text-decoration: none; }
  .v1-owner .ic { width: 15px; height: 15px; }
  .v1-map { position: relative; margin-top: 22px; height: 320px; border-radius: var(--radius); overflow: hidden; border: 4px solid rgba(255,255,255,.85); box-shadow: 0 14px 40px rgba(6,22,64,.28); }
  .v1-map iframe { display: block; width: 100%; height: 100%; border: 0; }
  .v1-addr { position: absolute; left: 16px; bottom: 16px; z-index: 1; display: flex; align-items: center; gap: 14px; max-width: calc(100% - 32px); padding: 12px 12px 12px 16px;
    border-radius: 16px; background: rgba(255,255,255,.94); box-shadow: 0 8px 24px rgba(6,22,64,.2); font-size: 14px; color: var(--ink); }
  .v1-addr .btn { flex: none; min-height: 38px; padding: 0 16px; font-size: 13.5px; }
  .v1-addr .ic { width: 15px; height: 15px; }
  @media (max-width: 760px) {
    .v1-id { flex-direction: column; align-items: flex-start; gap: 18px; margin-top: 20px; }
    .v1-logo { width: 76px; height: 76px; border-radius: 22px; }
    .v1-title { font-size: 38px; }
    .v1-acts { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-top: 22px; }
    .v1-act { justify-content: center; padding: 0 10px; }
    .v1-panel { grid-template-columns: 1fr; border-radius: 18px; }
    .v1-col { padding: 22px 20px; }
    .v1-col + .v1-col { border-left: 0; border-top: 1px solid rgba(11,47,122,.12); }
    .v1-map { height: 300px; border-radius: 18px; }
    .v1-addr { flex-direction: column; align-items: flex-start; right: 12px; left: 12px; bottom: 12px; gap: 10px; }
  }
</style>

<section class="container v1-hero">
  <div class="bz-top">
    <a class="dir-back" href="<?= e($back) ?>"><?= icon('chevron-left') ?> Back to search</a>
    <button class="dir-back bz-share" type="button" data-share="<?= e(abs_url('business/' . $biz['slug'])) ?>" data-share-title="<?= e($name) ?>"><?= icon('share') ?> Share</button>
  </div>
  <?php if ($biz['status'] !== 'Live'): ?>
    <div class="alert alert-warn" style="margin-top:18px"><?= icon('lock') ?><span>Admin preview — this listing is <b><?= e($biz['status']) ?></b> and is not visible to the public.</span></div>
  <?php endif; ?>

  <div class="v1-id">
    <div class="v1-logo">
      <?php if ($logo): ?><img src="<?= e(url($logo)) ?>" alt="<?= e($name) ?> logo"><?php else: ?><span><?= e(initials($name)) ?></span><?php endif; ?>
    </div>
    <div>
      <p class="eyebrow"><?= e($category ?: 'Business') ?></p>
      <h1 class="v1-title"><?= e($nameHead) ?><span class="hl"><?= e($nameTail) ?></span></h1>
      <p class="v1-city"><?= icon('pin') ?><?= e($biz['city']) ?></p>
    </div>
  </div>

  <nav class="v1-acts" aria-label="Contact <?= e($name) ?>">
    <a class="v1-act is-main" href="tel:+91<?= e($biz['mobile']) ?>"><?= icon('phone') ?> Call now</a>
    <?php if ($biz['whatsapp']): ?><a class="v1-act" href="https://wa.me/91<?= e($biz['whatsapp']) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> WhatsApp</a><?php endif; ?>
    <a class="v1-act" href="mailto:<?= e($biz['email']) ?>"><?= icon('mail') ?> Email</a>
    <a class="v1-act" href="<?= e($mapsUrl) ?>" target="_blank" rel="noopener"><?= icon('pin') ?> Directions</a>
  </nav>
</section>

<div class="container v1-body">
  <div class="v1-panel">
    <div class="v1-col">
      <?php if ($about !== ''): ?>
        <h2 class="eyebrow">About</h2>
        <p class="v1-about"><?= nl2br(e($about)) ?></p>
      <?php endif; ?>
      <?php if ($services): ?>
        <h2 class="eyebrow<?= $about !== '' ? ' gap' : '' ?>">Services</h2>
        <ul class="v1-svc"><?php foreach ($services as $s): ?><li><?= icon('check') ?><?= e($s) ?></li><?php endforeach; ?></ul>
      <?php endif; ?>
    </div>
    <div class="v1-col">
      <h2 class="eyebrow">Contact</h2>
      <ul class="v1-contact">
        <li><?= icon('phone') ?><a href="tel:+91<?= e($biz['mobile']) ?>"><?= e(format_mobile($biz['mobile'])) ?></a></li>
        <?php if ($biz['whatsapp'] && $biz['whatsapp'] !== $biz['mobile']): ?><li><?= icon('whatsapp') ?><a href="https://wa.me/91<?= e($biz['whatsapp']) ?>" target="_blank" rel="noopener"><?= e(format_mobile($biz['whatsapp'])) ?></a></li><?php endif; ?>
        <li><?= icon('mail') ?><a href="mailto:<?= e($biz['email']) ?>"><?= e($biz['email']) ?></a></li>
        <?php if ($biz['website']): ?><li><?= icon('globe') ?><a href="<?= e($biz['website']) ?>" target="_blank" rel="noopener nofollow"><?= e(short_url($biz['website'])) ?></a></li><?php endif; ?>
      </ul>
      <h2 class="eyebrow gap">Owner</h2>
      <div class="v1-owner">
        <b><?= e($biz['owner_name']) ?></b>
        <?php if ($ownerCard): ?><a href="<?= e(url('card/' . $ownerCard['slug'])) ?>"><?= icon('card') ?> Digital card <?= icon('arrow-right') ?></a><?php endif; ?>
      </div>
    </div>
  </div>

  <div class="v1-map">
    <iframe title="Map showing <?= e($name) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
            src="https://maps.google.com/maps?q=<?= e(rawurlencode($address)) ?>&z=15&output=embed"></iframe>
    <div class="v1-addr"><span><?= e($address) ?></span><a class="btn btn-primary" href="<?= e($mapsUrl) ?>" target="_blank" rel="noopener">Directions <?= icon('arrow-right') ?></a></div>
  </div>
</div>
