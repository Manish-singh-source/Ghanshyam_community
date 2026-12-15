<section class="home-hero container">
  <div class="home-copy">
    <p class="eyebrow"><?= e(setting('hero_eyebrow', 'Commercial Community Society')) ?></p>
    <h1 class="home-title"><?= highlight_last(setting('hero_headline', 'A connected business community.')) ?></h1>
  </div>
</section>

<section class="container home-actions-wrap" aria-label="What you can do">
  <div class="glass home-actions">
    <div class="home-action">
      <h2>Get Your First Business Digital Card</h2>
      <a class="btn btn-primary" href="<?= e(url('get-card')) ?>" data-modal-open="card-modal" aria-haspopup="dialog">Get Card <?= icon('arrow-right') ?></a>
    </div>
    <div class="home-action">
      <h2>List Your Business with World Class Business Community</h2>
      <a class="btn btn-primary" href="<?= e(url('list-business')) ?>" data-modal-open="biz-modal" aria-haspopup="dialog">List Business <?= icon('arrow-right') ?></a>
    </div>
    <div class="home-action">
      <h2>Search Business List</h2>
      <a class="btn btn-primary" href="<?= e(url('directory')) ?>">Search <?= icon('arrow-right') ?></a>
    </div>
  </div>
</section>

<dialog class="modal" id="card-modal" aria-labelledby="card-modal-title">
  <div class="modal-head">
    <h2 id="card-modal-title">Create your digital <span class="hl">business card</span></h2>
    <button type="button" class="btn-icon" data-modal-close aria-label="Close"><?= icon('x') ?></button>
  </div>
  <div class="modal-body">
    <?php partial('cards/_form', ['card' => [], 'errors' => [], 'categories' => $categories ?? [], 'hideMaps' => true]); ?>
  </div>
</dialog>

<dialog class="modal modal-frame" id="biz-modal" aria-labelledby="biz-modal-title">
  <div class="modal-head">
    <h2 id="biz-modal-title">List your <span class="hl">business</span></h2>
    <button type="button" class="btn-icon" data-modal-close aria-label="Close"><?= icon('x') ?></button>
  </div>
  <iframe title="List your business form" data-src="<?= e(url('list-business')) ?>?embed=1"></iframe>
</dialog>
