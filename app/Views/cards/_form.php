<?php /** Get Card form — used by the /get-card page and the home page popup. @var array $card @var array $errors @var array $categories */ ?>
  <form class="glass form-card" method="post" action="<?= e(url('get-card')) ?>" enctype="multipart/form-data" novalidate data-card-form>
    <?= csrf_field() ?>
    <?php if ($errors): ?>
      <div class="alert alert-error" role="alert" tabindex="-1" data-focus><?= icon('alert') ?>
        <span><?= isset($errors['form']) ? e($errors['form']) : 'Please check the highlighted fields.' ?></span>
      </div>
    <?php endif; ?>

    <div data-step="edit">
      <?php partial('cards/_fields', ['card' => $card, 'errors' => $errors, 'categories' => $categories, 'existing' => null, 'hideMaps' => $hideMaps ?? false, 'hideSlug' => true]); ?>

      <div class="form-section form-final">
        <?php partial('partials/captcha', ['form' => 'card', 'errors' => $errors]); ?>
        <label class="check consent<?= err_class($errors, 'consent') ?>">
          <input type="checkbox" name="consent" value="1" required<?= checked($card['consent'] ?? null) ?>>
          <span>I confirm these details are correct and agree to the <a href="<?= e(url('terms')) ?>" target="_blank">terms</a> <b class="req">*</b></span>
        </label>
        <?= err_msg($errors, 'consent') ?>
        <div class="form-actions center">
          <button type="button" class="btn btn-outline" data-preview-open><?= icon('eye') ?> Preview</button>
          <button type="submit" class="btn btn-primary">Submit <?= icon('arrow-right') ?></button>
        </div>
      </div>
    </div>

    <div data-step="preview" hidden>
      <div class="preview-head">
        <h2>Preview your <span class="hl">business digital card</span></h2>
        <p>Review how your digital card will appear to others.</p>
      </div>
      <?php partial('cards/_visual', ['c' => $card, 'bind' => true]); ?>
      <div class="form-actions center">
        <button type="button" class="btn btn-outline" data-preview-close><?= icon('arrow-left') ?> Back to edit</button>
        <button type="submit" class="btn btn-primary">Submit <?= icon('arrow-right') ?></button>
      </div>
    </div>
  </form>
