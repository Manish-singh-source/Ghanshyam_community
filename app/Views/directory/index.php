<?php
/** @var string $keyword @var ?int $catId @var string $city @var array $rows @var int $total @var array $pager @var array $logos */
?>
<section class="page-head container">
  <h1>Search <span class="hl">businesses</span></h1>
  <p class="lead">Find and connect with businesses at <?= e(setting('site_name', 'Ghanshyam Enclave')) ?>.</p>
</section>

<div class="container">
  <div class="glass panel">
    <a class="btn btn-outline btn-sm pill-back" href="<?= e(url('')) ?>"><?= icon('chevron-left') ?> Back to home</a>

    <form class="search-bar" method="get" action="<?= e(url('directory')) ?>" role="search">
      <label class="search-input">
        <?= icon('search') ?>
        <span class="sr-only">Business name or keyword</span>
        <input type="search" name="q" value="<?= e($keyword) ?>" placeholder="Search by business name or keyword" maxlength="100">
      </label>
      <label class="sr-only" for="f-category">Category</label>
      <select id="f-category" name="category">
        <option value="">All categories</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?= (int)$cat['id'] ?>"<?= selected($catId, $cat['id']) ?>><?= e($cat['name']) ?></option>
          <?php foreach ($subs[(int)$cat['id']] ?? [] as $sc): ?>
            <option value="<?= (int)$sc['id'] ?>"<?= selected($catId, $sc['id']) ?>>&nbsp;&nbsp;— <?= e($sc['name']) ?></option>
          <?php endforeach; ?>
        <?php endforeach; ?>
      </select>
      <label class="sr-only" for="f-city">City</label>
      <select id="f-city" name="city">
        <option value="">All cities</option>
        <?php foreach ($cities as $c): ?><option<?= selected($city, $c) ?>><?= e($c) ?></option><?php endforeach; ?>
      </select>
      <button class="btn btn-primary" type="submit"><?= icon('search') ?> Search</button>
    </form>

    <?php if ($total === 0): ?>
      <div class="empty">
        <div class="empty-icon"><?= icon('search') ?></div>
        <h2><?= $searched ? 'No business found, try another search' : 'No businesses listed yet' ?></h2>
        <a class="btn btn-primary btn-lg" href="<?= e(url('list-business')) ?>">List your business</a>
      </div>
    <?php else: ?>
      <h2 class="results-title"><?= $total ?> business<?= $total === 1 ? '' : 'es' ?> found</h2>
      <div class="results">
        <?php foreach ($rows as $r): $logo = $logos[(int)$r['id']] ?? null; ?>
          <article class="result">
            <a class="result-logo" href="<?= e(url('business/' . $r['slug'])) ?>" tabindex="-1" aria-hidden="true">
              <?php if ($logo): ?><img src="<?= e(url($logo)) ?>" alt="" loading="lazy">
              <?php else: ?><span><?= e(initials($r['business_name'])) ?></span><?php endif; ?>
            </a>
            <h3><a href="<?= e(url('business/' . $r['slug'])) ?>"><?= e($r['business_name']) ?></a></h3>
            <p class="meta">
              <span><?= icon('tag') ?><?= e($r['subcategory_name'] ?: $r['category_name']) ?></span>
              <span><?= icon('pin') ?><?= e($r['city']) ?></span>
            </p>
            <div class="result-actions">
              <a class="btn btn-outline" href="tel:+91<?= e($r['mobile']) ?>"><?= icon('phone') ?> Call</a>
              <a class="btn btn-primary" href="<?= e(url('business/' . $r['slug'])) ?>">View Details</a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
      <?= pager_html($pager) ?>
    <?php endif; ?>
  </div>
</div>
