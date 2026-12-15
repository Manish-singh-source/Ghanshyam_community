<?php /** @var string $form @var array $errors */ ?>
<div class="field captcha<?= err_class($errors, 'captcha') ?>">
  <label for="captcha-<?= e($form) ?>">Type the code shown <b class="req">*</b></label>
  <div class="captcha-row">
    <img src="<?= e(url('captcha/' . $form)) ?>?t=<?= time() ?>" width="150" height="46" alt="Security code" data-captcha-img>
    <button type="button" class="btn-icon" data-captcha-refresh aria-label="Show a new code"><?= icon('refresh') ?></button>
    <input id="captcha-<?= e($form) ?>" name="captcha" type="text" maxlength="5" required autocomplete="off" autocapitalize="characters" spellcheck="false"
           placeholder="Code"<?= aria_err($errors, 'captcha') ?>>
  </div>
  <?= err_msg($errors, 'captcha') ?>
</div>
<?= honeypot_field() ?>
