<?php /* TEMPORARY design trial 2: "Business card". Included from show.php when ?v=2. */ ?>
<style>
  .v2 { max-width: 780px; margin: 0 auto; padding-bottom: 56px; }
  .v2 .bz-top { margin-bottom: 22px; }
  /* the visiting card */
  .v2-card { position: relative; overflow: hidden; padding: 30px 32px 26px; border-radius: 24px; color: #fff;
    background: radial-gradient(90% 120% at 100% 0%, rgba(25,179,232,.55) 0%, transparent 55%), linear-gradient(135deg, #1747b0 0%, #0b2f7a 55%, #061a4a 100%);
    box-shadow: 0 24px 50px rgba(0,0,0,.35), inset 0 1px 0 rgba(255,255,255,.2); }
  .v2-card::before { content: ""; position: absolute; right: -70px; bottom: -90px; width: 260px; height: 260px; border-radius: 50%; border: 36px solid rgba(255,255,255,.06); }
  .v2-card::after { content: ""; position: absolute; left: 32px; right: 32px; top: 0; height: 3px; background: linear-gradient(90deg, var(--cyan), transparent); }
  .v2-head { position: relative; display: flex; align-items: center; gap: 20px; }
  .v2-logo { flex: none; display: grid; place-items: center; width: 84px; height: 84px; border-radius: 22px; overflow: hidden; background: #fff; box-shadow: 0 10px 24px rgba(0,0,0,.25); }
  .v2-logo img { max-width: 84%; max-height: 84%; object-fit: contain; }
  .v2-logo span { display: grid; place-items: center; width: 100%; height: 100%; background: #fff; color: var(--navy); font: 700 30px var(--font-head); }
  .v2-cat { margin: 0 0 6px; color: var(--cyan); font: 600 12px/1.3 var(--font-head); letter-spacing: .24em; text-transform: uppercase; }
  .v2-name { margin: 0; color: #fff; font: 500 clamp(30px, 4vw, 42px)/1.08 var(--font-head); letter-spacing: -.01em; word-break: break-word; }
  .v2-city { display: inline-flex; align-items: center; gap: 6px; margin: 8px 0 0; color: rgba(255,255,255,.8); font-size: 14.5px; }
  .v2-city .ic { width: 15px; height: 15px; }
  .v2-lines { position: relative; display: flex; flex-wrap: wrap; gap: 10px 26px; margin: 26px 0 0; padding: 18px 0 0; border-top: 1px solid rgba(255,255,255,.18); list-style: none; }
  .v2-lines a { display: inline-flex; align-items: center; gap: 8px; color: #fff; text-decoration: none; font-size: 14.5px; }
  .v2-lines a:hover { color: var(--cyan); }
  .v2-lines .ic { width: 16px; height: 16px; color: var(--cyan); }
  /* action tiles */
  .v2-acts { display: grid; grid-template-columns: repeat(auto-fit, minmax(0, 1fr)); gap: 10px; margin-top: 16px; }
  .v2-act { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 7px; min-height: 78px; border-radius: 18px; text-decoration: none;
    color: var(--navy); font: 600 13.5px/1 var(--font-body); background: rgba(255,255,255,.82); -webkit-backdrop-filter: blur(14px); backdrop-filter: blur(14px);
    border: 1px solid rgba(255,255,255,.9); box-shadow: 0 8px 22px rgba(6,22,64,.2); transition: transform .15s, background .15s; }
  .v2-act:hover { transform: translateY(-2px); background: #fff; }
  .v2-act .ic { width: 22px; height: 22px; }
  .v2-act.is-main { background: var(--cyan); border-color: var(--cyan); color: #06204f; }
  /* details */
  .v2-sheet { margin-top: 16px; border-radius: 24px; overflow: hidden; background: rgba(255,255,255,.8); -webkit-backdrop-filter: blur(20px) saturate(1.3); backdrop-filter: blur(20px) saturate(1.3);
    border: 1px solid rgba(255,255,255,.6); box-shadow: 0 14px 40px rgba(6,22,64,.28); }
  .v2-sec { padding: 24px 28px; }
  .v2-sec + .v2-sec { border-top: 1px solid rgba(11,47,122,.1); }
  .v2-h { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin: 0 0 12px; color: var(--ink); font: 600 17px/1.3 var(--font-head); }
  .v2-h a { color: var(--navy-2); font: 600 14px var(--font-body); text-decoration: none; display: inline-flex; align-items: center; gap: 6px; }
  .v2-h .ic { width: 15px; height: 15px; }
  .v2-about { margin: 0; color: var(--text); font-size: 15.5px; line-height: 1.7; }
  .v2-svc { list-style: none; display: flex; flex-wrap: wrap; gap: 8px; margin: 0; padding: 0; }
  .v2-svc li { display: inline-flex; align-items: center; gap: 7px; padding: 8px 14px; border-radius: 12px; background: #fff; color: var(--navy-dark); font-size: 14px; font-weight: 500; border: 1px solid #e3edf9; }
  .v2-svc .ic { width: 15px; height: 15px; color: var(--cyan); stroke-width: 3; }
  .v2-owner { display: flex; align-items: center; gap: 14px; }
  .v2-owner i { display: grid; place-items: center; width: 44px; height: 44px; border-radius: 50%; background: var(--cyan-soft); color: var(--navy); font: 700 15px var(--font-head); font-style: normal; }
  .v2-owner div { flex: 1; min-width: 0; }
  .v2-owner b { display: block; color: var(--ink); font-size: 15.5px; }
  .v2-owner small { color: var(--muted); font-size: 12.5px; }
  .v2-owner a { display: inline-flex; align-items: center; gap: 6px; padding: 9px 14px; border-radius: 999px; background: linear-gradient(180deg, var(--navy-2), var(--navy)); color: #fff; font: 600 13px var(--font-body); text-decoration: none; }
  .v2-owner a .ic { width: 15px; height: 15px; }
  .v2-addr { margin: 0 0 14px; color: var(--text); font-size: 14.5px; }
  .v2-map { height: 260px; border-radius: 16px; overflow: hidden; border: 1px solid #e3edf9; }
  .v2-map iframe { display: block; width: 100%; height: 100%; border: 0; }
  @media (max-width: 640px) {
    .v2-card { padding: 24px 20px 20px; border-radius: 20px; }
    .v2-card::after { left: 20px; right: 20px; }
    .v2-head { gap: 14px; }
    .v2-logo { width: 64px; height: 64px; border-radius: 18px; }
    .v2-logo span { font-size: 24px; }
    .v2-name { font-size: 28px; }
    .v2-lines { flex-direction: column; gap: 10px; margin-top: 20px; }
    .v2-acts { gap: 8px; }
    .v2-act { min-height: 68px; border-radius: 16px; font-size: 12px; }
    .v2-sheet { border-radius: 20px; }
    .v2-sec { padding: 20px 18px; }
    .v2-map { height: 220px; }
  }
</style>

<div class="container">
  <div class="v2">
    <div class="bz-top">
      <a class="dir-back" href="<?= e($back) ?>"><?= icon('chevron-left') ?> Back to search</a>
      <button class="dir-back bz-share" type="button" data-share="<?= e(abs_url('business/' . $biz['slug'])) ?>" data-share-title="<?= e($name) ?>"><?= icon('share') ?> Share</button>
    </div>
    <?php if ($biz['status'] !== 'Live'): ?>
      <div class="alert alert-warn" style="margin-bottom:18px"><?= icon('lock') ?><span>Admin preview — this listing is <b><?= e($biz['status']) ?></b> and is not visible to the public.</span></div>
    <?php endif; ?>

    <div class="v2-card">
      <div class="v2-head">
        <div class="v2-logo"><?php if ($logo): ?><img src="<?= e(url($logo)) ?>" alt="<?= e($name) ?> logo"><?php else: ?><span><?= e(initials($name)) ?></span><?php endif; ?></div>
        <div>
          <p class="v2-cat"><?= e($category ?: 'Business') ?></p>
          <h1 class="v2-name"><?= e($name) ?></h1>
          <p class="v2-city"><?= icon('pin') ?><?= e($biz['city']) ?></p>
        </div>
      </div>
      <ul class="v2-lines">
        <li><a href="tel:+91<?= e($biz['mobile']) ?>"><?= icon('phone') ?><?= e(format_mobile($biz['mobile'])) ?></a></li>
        <li><a href="mailto:<?= e($biz['email']) ?>"><?= icon('mail') ?><?= e($biz['email']) ?></a></li>
        <?php if ($biz['website']): ?><li><a href="<?= e($biz['website']) ?>" target="_blank" rel="noopener nofollow"><?= icon('globe') ?><?= e(short_url($biz['website'])) ?></a></li><?php endif; ?>
      </ul>
    </div>

    <nav class="v2-acts" aria-label="Contact <?= e($name) ?>">
      <a class="v2-act is-main" href="tel:+91<?= e($biz['mobile']) ?>"><?= icon('phone') ?>Call</a>
      <?php if ($biz['whatsapp']): ?><a class="v2-act" href="https://wa.me/91<?= e($biz['whatsapp']) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?>WhatsApp</a><?php endif; ?>
      <a class="v2-act" href="mailto:<?= e($biz['email']) ?>"><?= icon('mail') ?>Email</a>
      <a class="v2-act" href="<?= e($mapsUrl) ?>" target="_blank" rel="noopener"><?= icon('pin') ?>Directions</a>
    </nav>

    <div class="v2-sheet">
      <?php if ($about !== ''): ?>
        <section class="v2-sec"><h2 class="v2-h">About</h2><p class="v2-about"><?= nl2br(e($about)) ?></p></section>
      <?php endif; ?>
      <?php if ($services): ?>
        <section class="v2-sec"><h2 class="v2-h">Services</h2><ul class="v2-svc"><?php foreach ($services as $s): ?><li><?= icon('check') ?><?= e($s) ?></li><?php endforeach; ?></ul></section>
      <?php endif; ?>
      <section class="v2-sec">
        <div class="v2-owner">
          <i><?= e(initials($biz['owner_name'])) ?></i>
          <div><b><?= e($biz['owner_name']) ?></b><small>Owner</small></div>
          <?php if ($ownerCard): ?><a href="<?= e(url('card/' . $ownerCard['slug'])) ?>"><?= icon('card') ?> Digital card</a><?php endif; ?>
        </div>
      </section>
      <section class="v2-sec">
        <h2 class="v2-h">Location <a href="<?= e($mapsUrl) ?>" target="_blank" rel="noopener">Directions <?= icon('arrow-right') ?></a></h2>
        <p class="v2-addr"><?= e($address) ?></p>
        <div class="v2-map"><iframe title="Map showing <?= e($name) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
          src="https://maps.google.com/maps?q=<?= e(rawurlencode($address)) ?>&z=15&output=embed"></iframe></div>
      </section>
    </div>
  </div>
</div>
