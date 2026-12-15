<?php

/**
 * Get Card form fields — shared by the public form and the admin editor.
 * @var array $card @var array $errors @var array $categories
 * @var bool $isAdmin @var ?int $existingId
 */
$isAdmin = $isAdmin ?? false;
$existingId = $existingId ?? null;
$hideSlug = $hideSlug ?? false; // public form: the link is made from the name on submit
$hideMaps = $hideMaps ?? false; // the home page popup leaves out the Google Maps link
// A path in $card that differs from the saved DB value came from this submit: keep it via *_keep
$keepPhoto = !empty($card['photo']) && (!$existingId || ($card['photo'] !== ($existing['photo'] ?? null)));
$keepLogo = !empty($card['logo']) && (!$existingId || ($card['logo'] !== ($existing['logo'] ?? null)));
?>
<fieldset class="form-section">
  <legend><?= icon('user') ?><span>Personal</span></legend>
  <div class="form-grid with-aside">
    <div class="form-grid cols-2">
      <div class="field">
        <label for="full_name">Full Name <b class="req">*</b></label>
        <input id="full_name" name="full_name" type="text" maxlength="60" required autocomplete="name" placeholder="Enter your full name"
          value="<?= e(val($card, 'full_name')) ?>" class="<?= err_class($errors, 'full_name') ?>" <?= aria_err($errors, 'full_name') ?> data-slug-source>
        <?= err_msg($errors, 'full_name') ?>
      </div>
      <div class="field">
        <label for="designation">Designation <b class="req">*</b></label>
        <input id="designation" name="designation" type="text" maxlength="80" required placeholder="e.g. Founder"
          value="<?= e(val($card, 'designation')) ?>" class="<?= err_class($errors, 'designation') ?>" <?= aria_err($errors, 'designation') ?>>
        <?= err_msg($errors, 'designation') ?>
      </div>
    </div>
    <?php partial('partials/upload_box', ['name' => 'photo', 'label' => 'Profile photo', 'hint' => 'JPG, PNG (max 2 MB)', 'current' => $card['photo'] ?? null, 'keep' => $keepPhoto, 'removable' => (bool)$existingId, 'errors' => $errors]); ?>
  </div>
</fieldset>

<fieldset class="form-section">
  <legend><?= icon('store') ?><span>Business</span></legend>
  <div class="form-grid with-aside">
    <div class="form-grid cols-2">
      <div class="field">
        <label for="business_name">Business Name <b class="req">*</b></label>
        <input id="business_name" name="business_name" type="text" maxlength="80" required placeholder="Enter your business name"
          value="<?= e(val($card, 'business_name')) ?>" class="<?= err_class($errors, 'business_name') ?>" <?= aria_err($errors, 'business_name') ?>>
        <?= err_msg($errors, 'business_name') ?>
      </div>
      <div class="field">
        <label for="category_id">Category <b class="req">*</b></label>
        <select id="category_id" name="category_id" required class="<?= err_class($errors, 'category_id') ?>" <?= aria_err($errors, 'category_id') ?>>
          <option value="">Select Category</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= (int)$cat['id'] ?>" <?= selected(val($card, 'category_id'), $cat['id']) ?>><?= e($cat['name']) ?></option>
          <?php endforeach; ?>
        </select>
        <?= err_msg($errors, 'category_id') ?>
      </div>
      <div class="field span-2">
        <label for="about">About Business <small class="muted" data-counter-for="about">0/300</small></label>
        <textarea id="about" name="about" rows="3" maxlength="300" placeholder="Tell us about your business"
          class="<?= err_class($errors, 'about') ?>" <?= aria_err($errors, 'about') ?>><?= e(val($card, 'about')) ?></textarea>
        <?= err_msg($errors, 'about') ?>
      </div>
      <div class="field span-2">
        <label for="services">Services / Products <small class="muted">up to 10, comma separated</small></label>
        <input id="services" name="services" type="text" placeholder="e.g. Business strategy, Financial planning"
          value="<?= e(val($card, 'services')) ?>" class="<?= err_class($errors, 'services') ?>" <?= aria_err($errors, 'services') ?>>
        <?= err_msg($errors, 'services') ?>
      </div>
    </div>
    <?php partial('partials/upload_box', ['name' => 'logo', 'label' => 'Logo', 'hint' => 'JPG, PNG (max 2 MB)', 'current' => $card['logo'] ?? null, 'keep' => $keepLogo, 'removable' => (bool)$existingId, 'errors' => $errors]); ?>
  </div>
</fieldset>

<fieldset class="form-section">
  <legend><?= icon('phone') ?><span>Contact</span></legend>
  <div class="form-grid cols-2">
    <div class="field">
      <label for="mobile">Mobile <b class="req">*</b></label>
      <div class="input-prefix"><span>+91</span>
        <input id="mobile" name="mobile" type="tel" inputmode="numeric" maxlength="14" required autocomplete="tel-national" placeholder="10-digit mobile number"
          value="<?= e(val($card, 'mobile')) ?>" class="<?= err_class($errors, 'mobile') ?>" <?= aria_err($errors, 'mobile') ?>>
      </div>
      <?= err_msg($errors, 'mobile') ?>
    </div>
    <div class="field">
      <label for="whatsapp">WhatsApp</label>
      <div class="input-with-check">
        <div class="input-prefix"><span>+91</span>
          <input id="whatsapp" name="whatsapp" type="tel" inputmode="numeric" maxlength="14" placeholder="WhatsApp number"
            value="<?= e(val($card, 'whatsapp')) ?>" class="<?= err_class($errors, 'whatsapp') ?>" <?= aria_err($errors, 'whatsapp') ?>>
        </div>
        <label class="check"><input type="checkbox" name="whatsapp_same" value="1" id="whatsapp_same" <?= checked($card['whatsapp_same'] ?? (!empty($card['mobile']) && ($card['mobile'] ?? '') === ($card['whatsapp'] ?? null))) ?>> Same as mobile</label>
      </div>
      <?= err_msg($errors, 'whatsapp') ?>
    </div>
    <div class="field">
      <label for="email">Email <b class="req">*</b></label>
      <input id="email" name="email" type="email" maxlength="150" required autocomplete="email" placeholder="Enter email address"
        value="<?= e(val($card, 'email')) ?>" class="<?= err_class($errors, 'email') ?>" <?= aria_err($errors, 'email') ?>>
      <?= err_msg($errors, 'email') ?>
    </div>
    <div class="field">
      <label for="website">Website</label>
      <input id="website" name="website" type="text" inputmode="url" maxlength="255" placeholder="e.g. https://www.example.com"
        value="<?= e(val($card, 'website')) ?>" class="<?= err_class($errors, 'website') ?>" <?= aria_err($errors, 'website') ?>>
      <?= err_msg($errors, 'website') ?>
    </div>
  </div>
</fieldset>

<fieldset class="form-section">
  <legend><?= icon('pin') ?><span>Address</span></legend>
  <div class="form-grid cols-3">
    <div class="field span-3">
      <label for="address">Address line <b class="req">*</b></label>
      <input id="address" name="address" type="text" maxlength="255" required autocomplete="street-address" placeholder="e.g. Office No., Building, Street"
        value="<?= e(val($card, 'address')) ?>" class="<?= err_class($errors, 'address') ?>" <?= aria_err($errors, 'address') ?>>
      <?= err_msg($errors, 'address') ?>
    </div>
    <div class="field">
      <label for="city">City <b class="req">*</b></label>
      <input id="city" name="city" type="text" maxlength="80" required autocomplete="address-level2" placeholder="Enter city"
        value="<?= e(val($card, 'city')) ?>" class="<?= err_class($errors, 'city') ?>" <?= aria_err($errors, 'city') ?>>
      <?= err_msg($errors, 'city') ?>
    </div>
    <div class="field">
      <label for="state">State <b class="req">*</b></label>
      <select id="state" name="state" required class="<?= err_class($errors, 'state') ?>" <?= aria_err($errors, 'state') ?>>
        <option value="">Select state</option>
        <?php foreach (indian_states() as $st): ?><option<?= selected(val($card, 'state'), $st) ?>><?= e($st) ?></option><?php endforeach; ?>
      </select>
      <?= err_msg($errors, 'state') ?>
    </div>
    <div class="field">
      <label for="pincode">Pincode <b class="req">*</b></label>
      <input id="pincode" name="pincode" type="text" inputmode="numeric" maxlength="6" pattern="[1-9][0-9]{5}" required autocomplete="postal-code" placeholder="6-digit pincode"
        value="<?= e(val($card, 'pincode')) ?>" class="<?= err_class($errors, 'pincode') ?>" <?= aria_err($errors, 'pincode') ?>>
      <?= err_msg($errors, 'pincode') ?>
    </div>
    <?php if (!$hideMaps): ?>
      <div class="field span-3">
        <label for="maps_link">Google Maps link <small class="muted">powers the Directions button</small></label>
        <input id="maps_link" name="maps_link" type="text" inputmode="url" maxlength="500" placeholder="Paste Google Maps link (e.g. https://maps.google.com/...)"
          value="<?= e(val($card, 'maps_link')) ?>" class="<?= err_class($errors, 'maps_link') ?>" <?= aria_err($errors, 'maps_link') ?>>
        <?= err_msg($errors, 'maps_link') ?>
      </div>
    <?php endif; ?>
  </div>
</fieldset>

<fieldset class="form-section">
  <legend><?= icon('share') ?><span>Social links <small>(optional)</small></span></legend>
  <div class="form-grid cols-3">
    <?php foreach (social_fields() as $k => [$label, $ic]): ?>
      <div class="field">
        <label for="<?= $k ?>"><?= e($label) ?></label>
        <div class="input-icon"><?= icon($ic) ?>
          <input id="<?= $k ?>" name="<?= $k ?>" type="text" inputmode="url" maxlength="255" placeholder="https://<?= $k === 'x_url' ? 'x' : $k ?>.com/..."
            value="<?= e(val($card, $k)) ?>" class="<?= err_class($errors, $k) ?>" <?= aria_err($errors, $k) ?>>
        </div>
        <?= err_msg($errors, $k) ?>
      </div>
    <?php endforeach; ?>
  </div>
</fieldset>

<?php if (!$hideSlug): ?>
  <fieldset class="form-section">
    <legend><?= icon('link') ?><span>Card link</span></legend>
    <div class="field">
      <label for="slug" class="sr-only">Card link</label>
      <div class="slug-input<?= err_class($errors, 'slug') ?>">
        <span><?= e(display_url('card/')) ?></span>
        <input id="slug" name="slug" type="text" maxlength="60" required autocapitalize="none" spellcheck="false" placeholder="your-name"
          value="<?= e(val($card, 'slug')) ?>" <?= aria_err($errors, 'slug') ?> data-slug<?= $existingId ? ' data-except="' . (int)$existingId . '"' : '' ?>
          <?= !empty($card['slug']) ? 'data-touched="1"' : '' ?>>
      </div>
      <p class="field-hint" data-slug-status>Filled from your name. You can change it; it must be unique.</p>
      <?= err_msg($errors, 'slug') ?>
    </div>
  </fieldset>
<?php endif; ?>