<?php
/** @var string $keyword @var ?int $catId @var string $city @var array $rows @var int $total @var array $pager @var array $logos @var array $categories @var array $subs @var array $cities @var bool $searched */

// Name of the selected category (parent or sub) for the filter chips
$catName = null;
foreach ($categories as $cat) {
    if ((int)$cat['id'] === $catId) $catName = $cat['name'];
    foreach ($subs[(int)$cat['id']] ?? [] as $sc) if ((int)$sc['id'] === $catId) $catName = $sc['name'];
}
// Link to the directory with one filter changed (null removes it); always back to page 1
$link = function (array $change) use ($keyword, $catId, $city): string {
    $p = array_merge(['q' => $keyword, 'category' => $catId, 'city' => $city], $change);
    $p = array_filter($p, fn($v) => $v !== null && $v !== '');
    return url('directory') . ($p ? '?' . http_build_query($p) : '');
};
$hasFilters = $keyword !== '' || $catId || $city !== '';
?>
<!-- Hero: same type and eyebrow as the home page -->
<section class="container ds-hero">
  <a class="dir-back" href="<?= e(url('')) ?>"><?= icon('chevron-left') ?> Back to home</a>
  <p class="eyebrow">Business Directory</p>
  <h1 class="ds-title">Find businesses in our <span class="hl">community.</span></h1>
  <p class="ds-lead">Search the members of <?= e(setting('site_name', 'Ghanshyam Enclave')) ?> by name, service, category or city.</p>
</section>

<div class="container ds">
  <!-- Search: one glass strip split by thin dividers, like the home page action bar -->
  <form class="ds-search" method="get" action="<?= e(url('directory')) ?>" role="search">
    <label class="ds-seg ds-seg-q">
      <span class="ds-seg-label">Keyword</span>
      <span class="ds-seg-field">
        <?= icon('search') ?>
        <input type="search" name="q" value="<?= e($keyword) ?>" placeholder="Business name or service" maxlength="100">
      </span>
    </label>
    <label class="ds-seg">
      <span class="ds-seg-label">Category</span>
      <span class="ds-seg-field">
        <?= icon('tag') ?>
        <select name="category">
          <option value="">All</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= (int)$cat['id'] ?>"<?= selected($catId, $cat['id']) ?>><?= e($cat['name']) ?></option>
            <?php foreach ($subs[(int)$cat['id']] ?? [] as $sc): ?>
              <option value="<?= (int)$sc['id'] ?>"<?= selected($catId, $sc['id']) ?>>&nbsp;&nbsp;— <?= e($sc['name']) ?></option>
            <?php endforeach; ?>
          <?php endforeach; ?>
        </select>
      </span>
    </label>
    <label class="ds-seg">
      <span class="ds-seg-label">City</span>
      <span class="ds-seg-field">
        <?= icon('pin') ?>
        <select name="city">
          <option value="">All</option>
          <?php foreach ($cities as $c): ?><option<?= selected($city, $c) ?>><?= e($c) ?></option><?php endforeach; ?>
        </select>
      </span>
    </label>
    <div class="ds-seg ds-seg-go">
      <button class="btn btn-primary" type="submit">Search <?= icon('arrow-right') ?></button>
    </div>
  </form>

  <?php if ($categories): ?>
    <!-- Quick category chips (top-level categories), one scrollable row -->
    <nav class="ds-chips" aria-label="Browse by category">
      <a class="ds-chip<?= $catId ? '' : ' is-on' ?>" href="<?= e($link(['category' => null])) ?>"<?= $catId ? '' : ' aria-current="true"' ?>>All</a>
      <?php foreach ($categories as $cat): $on = (int)$cat['id'] === $catId; ?>
        <a class="ds-chip<?= $on ? ' is-on' : '' ?>" href="<?= e($link(['category' => (int)$cat['id']])) ?>"<?= $on ? ' aria-current="true"' : '' ?>><?= e($cat['name']) ?></a>
      <?php endforeach; ?>
    </nav>
  <?php endif; ?>

  <?php if ($total === 0): ?>
    <div class="ds-empty">
      <div class="ds-empty-icon"><?= icon('search') ?></div>
      <h2><?= $searched ? 'No business found' : 'No businesses listed yet' ?></h2>
      <p><?= $searched ? 'Try a different keyword, or remove a filter.' : 'Be the first to list your business in the community.' ?></p>
      <div class="ds-empty-actions">
        <?php if ($hasFilters): ?><a class="btn btn-outline" href="<?= e(url('directory')) ?>"><?= icon('x') ?> Clear search</a><?php endif; ?>
        <a class="btn btn-primary" href="<?= e(url('list-business')) ?>">List your business <?= icon('arrow-right') ?></a>
      </div>
    </div>
  <?php else: ?>
    <!-- Results header: count + active filters, and a link to list a business -->
    <div class="ds-bar">
      <div class="ds-bar-left">
        <h2 class="ds-count"><span class="hl"><?= $total ?></span> business<?= $total === 1 ? '' : 'es' ?><?= $hasFilters ? ' found' : '' ?></h2>
        <?php if ($hasFilters): ?>
          <div class="ds-filters">
            <?php if ($keyword !== ''): ?><a class="ds-filter" href="<?= e($link(['q' => null])) ?>" aria-label="Remove keyword filter">“<?= e($keyword) ?>” <?= icon('x') ?></a><?php endif; ?>
            <?php if ($catName): ?><a class="ds-filter" href="<?= e($link(['category' => null])) ?>" aria-label="Remove category filter"><?= e($catName) ?> <?= icon('x') ?></a><?php endif; ?>
            <?php if ($city !== ''): ?><a class="ds-filter" href="<?= e($link(['city' => null])) ?>" aria-label="Remove city filter"><?= e($city) ?> <?= icon('x') ?></a><?php endif; ?>
            <a class="ds-clear" href="<?= e(url('directory')) ?>">Clear all</a>
          </div>
        <?php endif; ?>
      </div>
      <a class="ds-add" href="<?= e(url('list-business')) ?>"><?= icon('plus') ?> List your business</a>
    </div>

    <div class="results">
      <?php foreach ($rows as $r): $logo = $logos[(int)$r['id']] ?? null; $href = url('business/' . $r['slug']); ?>
        <?php
          $services = array_values(array_filter(list_json($r['services']), 'is_string'));
          $wa = $r['whatsapp'] ?: $r['mobile'];
          $about = trim(preg_replace('/\s+/', ' ', (string)$r['about']));
        ?>
        <article class="result">
          <div class="result-logo" aria-hidden="true">
            <?php if ($logo): ?><img src="<?= e(url($logo)) ?>" alt="" loading="lazy">
            <?php else: ?><span><?= e(initials($r['business_name'])) ?></span><?php endif; ?>
          </div>

          <div class="result-main">
            <div class="result-head">
              <!-- the name link covers the whole row (see .result h3 a::after) -->
              <h3><a href="<?= e($href) ?>"><?= e($r['business_name']) ?></a></h3>
              <span class="result-cat"><?= e($r['subcategory_name'] ?: $r['category_name'] ?: 'Business') ?></span>
            </div>
            <?php if ($about !== ''): ?><p class="result-about"><?= e($about) ?></p><?php endif; ?>
            <div class="result-foot">
              <p class="result-meta">
                <span><?= icon('pin') ?><?= e($r['city']) ?></span>
              </p>
              <?php if ($services): ?>
                <ul class="result-tags" aria-label="Services">
                  <?php foreach (array_slice($services, 0, 3) as $sv): ?><li><?= icon('check') ?><?= e($sv) ?></li><?php endforeach; ?>
                  <?php if (count($services) > 3): ?><li class="more">+<?= count($services) - 3 ?></li><?php endif; ?>
                </ul>
              <?php endif; ?>
            </div>
          </div>

          <div class="result-actions">
            <a class="btn btn-outline" href="tel:+91<?= e($r['mobile']) ?>" aria-label="Call <?= e($r['business_name']) ?>"><?= icon('phone') ?> Call</a>
            <a class="result-wa" href="https://wa.me/91<?= e($wa) ?>" target="_blank" rel="noopener" aria-label="WhatsApp <?= e($r['business_name']) ?>" title="WhatsApp"><?= icon('whatsapp') ?></a>
            <!-- same target as the name link, so keyboard users skip it (tabindex -1) -->
            <a class="btn btn-primary result-view" href="<?= e($href) ?>" tabindex="-1" aria-hidden="true">View <?= icon('arrow-right') ?></a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
    <?= pager_html($pager) ?>
  <?php endif; ?>
</div>
