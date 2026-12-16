<?php /** @var array $biz @var array $errors @var array $photos @var array $media @var string $token @var bool $embed */ ?>
<?php $embed = $embed ?? false; ?>
<?php if (!$embed): ?>
<section class="page-head container">
  <a class="back-link" href="<?= e(url('')) ?>"><?= icon('arrow-left') ?> Back to home</a>
  <h1><?= $errors ? 'Check your <span class="hl">details</span>' : 'List your <span class="hl">business</span>' ?></h1>
  <p class="lead">Join the <?= e(setting('site_name', 'Ghanshyam Enclave')) ?> business community.</p>
</section>
<?php endif; ?>

<div class="container">
  <form class="glass form-card" method="post" action="<?= e(url('list-business')) ?>" enctype="multipart/form-data" novalidate data-listing-form>
    <?= csrf_field() ?>
    <?php if ($embed): ?><input type="hidden" name="embed" value="1"><?php endif; ?>
    <?php if ($token): ?>
      <input type="hidden" name="resubmit_token" value="<?= e($token) ?>">
      <div class="alert alert-warn"><?= icon('info') ?>
        <span>You are correcting a listing we could not approve.
        <?php if (!empty($biz['rejection_reason'])): ?><br><b>Reason:</b> <?= e($biz['rejection_reason']) ?><?php endif; ?></span>
      </div>
    <?php endif; ?>
    <?php if ($errors): ?>
      <div class="alert alert-error" role="alert" tabindex="-1" data-focus><?= icon('alert') ?>
        <span><?= isset($errors['form']) ? e($errors['form']) : 'Please check the highlighted fields.' ?></span>
      </div>
    <?php endif; ?>

    <?php partial('businesses/_fields', compact('biz', 'errors', 'photos', 'media', 'categories', 'subs')); ?>

    <div class="form-section form-final">
      <?php partial('partials/captcha', ['form' => 'listing', 'errors' => $errors]); ?>
      <div class="final-row">
        <div>
          <label class="check consent<?= err_class($errors, 'consent') ?>">
            <input type="checkbox" name="consent" value="1" required<?= checked($biz['consent'] ?? null) ?>>
            <span>I agree to the <a href="<?= e(url('terms')) ?>" target="_blank">terms</a> <b class="req">*</b></span>
          </label>
          <?= err_msg($errors, 'consent') ?>
        </div>
        <button type="submit" class="btn btn-primary btn-lg"><?= icon('send') ?> Submit</button>
      </div>
    </div>
  </form>
</div>
