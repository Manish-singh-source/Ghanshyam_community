<?php

/**
 * List Business form fields — shared by the public form and the admin editor.
 * @var array $biz @var array $errors @var array $categories @var array $subs
 * @var array $photos  saved photos (logo/cover/gallery/proof rows)
 * @var array $media   files accepted in a failed submit (kept so the user need not re-upload)
 * @var bool $isAdmin  the public form leaves out Year started, Map pin, Timing details, Gallery and Business proof
 */
$isAdmin = $isAdmin ?? false;
$media = $media ?? [];
$savedLogo = $photos['logo']['file_path'] ?? null;
$savedCover = $photos['cover']['file_path'] ?? null;
$logo = array_key_exists('logo', $media) ? $media['logo'] : $savedLogo;
$cover = array_key_exists('cover', $media) ? $media['cover'] : $savedCover;
$savedGallery = array_column($photos['gallery'] ?? [], 'file_path');
$newGallery = array_values(array_diff($media['gallery'] ?? [], $savedGallery));
$removed = array_map('intval', (array)($biz['gallery_remove'] ?? []));
$hours = is_array($biz['hours'] ?? null) && $biz['hours'] ? $biz['hours'] : null;
if ($hours === null) {
  $hours = [];
  foreach (week_days() as $d => $l) $hours[$d] = $d === 'sun' ? null : ['open' => '10:00', 'close' => '19:00'];
}
$savedProof = $photos['proof']['file_path'] ?? null;
$keptProof = !empty($media['proof']) && $media['proof'] !== $savedProof ? $media['proof'] : null;
?>
<fieldset class="form-section">
  <legend><?= icon('store') ?><span>Basic details</span></legend>
  <div class="form-grid cols-2">
    <div class="field">
      <label for="business_name">Business Name <b class="req">*</b></label>
      <input id="business_name" name="business_name" type="text" maxlength="80" required placeholder="Enter business name"
        value="<?= e(val($biz, 'business_name')) ?>" class="<?= err_class($errors, 'business_name') ?>" <?= aria_err($errors, 'business_name') ?>>
      <?= err_msg($errors, 'business_name') ?>
    </div>
    <div class="field">
      <label for="owner_name">Owner Name <b class="req">*</b></label>
      <input id="owner_name" name="owner_name" type="text" maxlength="60" required autocomplete="name" placeholder="Enter owner name"
        value="<?= e(val($biz, 'owner_name')) ?>" class="<?= err_class($errors, 'owner_name') ?>" <?= aria_err($errors, 'owner_name') ?>>
      <?= err_msg($errors, 'owner_name') ?>
    </div>
    <div class="field">
      <label for="category_id">Category <b class="req">*</b></label>
      <select id="category_id" name="category_id" required class="<?= err_class($errors, 'category_id') ?>" <?= aria_err($errors, 'category_id') ?> data-category>
        <option value="">Select Category</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?= (int)$cat['id'] ?>" <?= selected(val($biz, 'category_id'), $cat['id']) ?>><?= e($cat['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <?= err_msg($errors, 'category_id') ?>
    </div>
    <div class="field">
      <label for="subcategory_id">Sub-Category</label>
      <select id="subcategory_id" name="subcategory_id" class="<?= err_class($errors, 'subcategory_id') ?>" <?= aria_err($errors, 'subcategory_id') ?> data-subcategory>
        <option value="">Select sub-category</option>
        <?php foreach ($subs as $pid => $list): foreach ($list as $sc): ?>
            <option value="<?= (int)$sc['id'] ?>" data-parent="<?= (int)$pid ?>" <?= selected(val($biz, 'subcategory_id'), $sc['id']) ?>><?= e($sc['name']) ?></option>
        <?php endforeach;
        endforeach; ?>
      </select>
      <?= err_msg($errors, 'subcategory_id') ?>
    </div>
    <?php if ($isAdmin): ?>
      <div class="field">
        <label for="year_started">Year started</label>
        <input id="year_started" name="year_started" type="text" inputmode="numeric" maxlength="4" placeholder="e.g. 2020"
          value="<?= e(val($biz, 'year_started')) ?>" class="<?= err_class($errors, 'year_started') ?>" <?= aria_err($errors, 'year_started') ?>>
        <?= err_msg($errors, 'year_started') ?>
      </div>
    <?php endif; ?>
    <div class="field">
      <label for="services">Services / Products</label>
      <input id="services" name="services" type="text" placeholder="Comma separated, e.g. Interiors, 3D design"
        value="<?= e(val($biz, 'services')) ?>" class="<?= err_class($errors, 'services') ?>" <?= aria_err($errors, 'services') ?>>
      <?= err_msg($errors, 'services') ?>
    </div>
    <div class="field span-2">
      <label for="about">About the Business <b class="req">*</b> <small class="muted" data-counter-for="about">0/2000</small></label>
      <textarea id="about" name="about" rows="4" maxlength="2000" required placeholder="Tell us about your business"
        class="<?= err_class($errors, 'about') ?>" <?= aria_err($errors, 'about') ?>><?= e(val($biz, 'about')) ?></textarea>
      <?= err_msg($errors, 'about') ?>
    </div>
  </div>
</fieldset>

<fieldset class="form-section">
  <legend><?= icon('phone') ?><span>Contact details</span></legend>
  <div class="form-grid cols-2">
    <div class="field">
      <label for="mobile">Mobile <b class="req">*</b></label>
      <div class="input-prefix"><span>+91</span>
        <input id="mobile" name="mobile" type="tel" inputmode="numeric" maxlength="14" required placeholder="10-digit mobile number"
          value="<?= e(val($biz, 'mobile')) ?>" class="<?= err_class($errors, 'mobile') ?>" <?= aria_err($errors, 'mobile') ?>>
      </div>
      <?= err_msg($errors, 'mobile') ?>
    </div>
    <div class="field">
      <label for="whatsapp">WhatsApp</label>
      <div class="input-prefix"><span>+91</span>
        <input id="whatsapp" name="whatsapp" type="tel" inputmode="numeric" maxlength="14" placeholder="WhatsApp number"
          value="<?= e(val($biz, 'whatsapp')) ?>" class="<?= err_class($errors, 'whatsapp') ?>" <?= aria_err($errors, 'whatsapp') ?>>
      </div>
      <?= err_msg($errors, 'whatsapp') ?>
    </div>
    <div class="field">
      <label for="email">Email <b class="req">*</b></label>
      <input id="email" name="email" type="email" maxlength="150" required placeholder="Enter email address"
        value="<?= e(val($biz, 'email')) ?>" class="<?= err_class($errors, 'email') ?>" <?= aria_err($errors, 'email') ?>>
      <?= err_msg($errors, 'email') ?>
    </div>
    <div class="field">
      <label for="website">Website</label>
      <input id="website" name="website" type="text" inputmode="url" maxlength="255" placeholder="e.g. www.example.com"
        value="<?= e(val($biz, 'website')) ?>" class="<?= err_class($errors, 'website') ?>" <?= aria_err($errors, 'website') ?>>
      <?= err_msg($errors, 'website') ?>
    </div>
  </div>
</fieldset>

<fieldset class="form-section">
  <legend><?= icon('pin') ?><span>Location details</span></legend>
  <div class="form-grid cols-2">
    <div class="field span-2">
      <label for="address">Address <b class="req">*</b></label>
      <input id="address" name="address" type="text" maxlength="255" required placeholder="Enter complete address"
        value="<?= e(val($biz, 'address')) ?>" class="<?= err_class($errors, 'address') ?>" <?= aria_err($errors, 'address') ?>>
      <?= err_msg($errors, 'address') ?>
    </div>
    <div class="field">
      <label for="city">City <b class="req">*</b></label>
      <input id="city" name="city" type="text" maxlength="80" required placeholder="Enter city"
        value="<?= e(val($biz, 'city')) ?>" class="<?= err_class($errors, 'city') ?>" <?= aria_err($errors, 'city') ?>>
      <?= err_msg($errors, 'city') ?>
    </div>
    <div class="field">
      <label for="state">State <b class="req">*</b></label>
      <select id="state" name="state" required class="<?= err_class($errors, 'state') ?>" <?= aria_err($errors, 'state') ?>>
        <option value="">Select state</option>
        <?php foreach (indian_states() as $st): ?><option<?= selected(val($biz, 'state'), $st) ?>><?= e($st) ?></option><?php endforeach; ?>
      </select>
      <?= err_msg($errors, 'state') ?>
    </div>
    <div class="field">
      <label for="pincode">Pincode <b class="req">*</b></label>
      <input id="pincode" name="pincode" type="text" inputmode="numeric" maxlength="6" required placeholder="Enter pincode"
        value="<?= e(val($biz, 'pincode')) ?>" class="<?= err_class($errors, 'pincode') ?>" <?= aria_err($errors, 'pincode') ?>>
      <?= err_msg($errors, 'pincode') ?>
    </div>
    <?php if ($isAdmin): ?>
      <div class="field">
        <label for="maps_link">Map pin (Google Maps link)</label>
        <div class="input-with-btn">
          <input id="maps_link" name="maps_link" type="text" inputmode="url" maxlength="500" placeholder="Paste a Google Maps link"
            value="<?= e(val($biz, 'maps_link')) ?>" class="<?= err_class($errors, 'maps_link') ?>" <?= aria_err($errors, 'maps_link') ?>>
          <a class="btn btn-primary btn-sm" href="https://www.google.com/maps" target="_blank" rel="noopener" data-maps-open><?= icon('pin') ?> Set map pin</a>
        </div>
        <p class="field-hint">Open Google Maps, drop a pin on your shop, tap Share → Copy link, and paste it here.</p>
        <?= err_msg($errors, 'maps_link') ?>
      </div>
    <?php endif; ?>
  </div>
</fieldset>

<?php if ($isAdmin): ?>
  <fieldset class="form-section">
    <legend><?= icon('clock') ?><span>Timing details</span></legend>
    <p class="field-hint">Working days and hours. Tick “Closed” for days you are not open.</p>
    <div class="hours-grid<?= err_class($errors, 'hours') ?>" data-hours>
      <?php foreach (week_days() as $d => $label): $h = $hours[$d] ?? null; ?>
        <div class="hours-row" data-day="<?= $d ?>">
          <strong><?= e($label) ?></strong>
          <input type="time" name="hours[<?= $d ?>][open]" value="<?= e($h['open'] ?? '') ?>" aria-label="<?= e($label) ?> opening time" <?= $h ? '' : ' disabled' ?>>
          <span>to</span>
          <input type="time" name="hours[<?= $d ?>][close]" value="<?= e($h['close'] ?? '') ?>" aria-label="<?= e($label) ?> closing time" <?= $h ? '' : ' disabled' ?>>
          <label class="check check-sm"><input type="checkbox" name="hours[<?= $d ?>][closed]" value="1" <?= $h ? '' : ' checked' ?> data-closed> Closed</label>
        </div>
      <?php endforeach; ?>
      <button type="button" class="btn btn-link btn-sm" data-hours-copy>Copy Monday’s hours to all open days</button>
    </div>
    <?= err_msg($errors, 'hours') ?>
  </fieldset>
<?php endif; ?>

<fieldset class="form-section">
  <legend><?= icon('image') ?><span>Photos</span></legend>
  <div class="form-grid <?= $isAdmin ? 'cols-3' : 'cols-2' ?>">
    <?php partial('partials/upload_box', ['name' => 'logo', 'label' => 'Logo', 'hint' => 'JPG, PNG (max 2 MB)', 'current' => $logo, 'keep' => $logo && $logo !== $savedLogo, 'removable' => (bool)$savedLogo, 'errors' => $errors]); ?>
    <?php partial('partials/upload_box', ['name' => 'cover', 'label' => 'Cover photo', 'hint' => 'JPG, PNG (max 2 MB)', 'current' => $cover, 'keep' => $cover && $cover !== $savedCover, 'removable' => (bool)$savedCover, 'errors' => $errors]); ?>
    <?php if ($isAdmin): ?>
      <div class="upload<?= err_class($errors, 'gallery') ?>">
        <span class="upload-label">Gallery</span>
        <label class="upload-box">
          <input type="file" name="gallery[]" accept="image/jpeg,image/png" multiple data-max="<?= (int)config('upload.image_max') ?>" data-gallery-input<?= aria_err($errors, 'gallery') ?>>
          <span class="upload-empty"><?= icon('image') ?><strong>Gallery upload</strong><small>Up to 6 photos (JPG, PNG, 2 MB each)</small></span>
        </label>
        <?= err_msg($errors, 'gallery') ?>
      </div>
    <?php endif; ?>
  </div>
  <?php if ($isAdmin && ($photos['gallery'] || $newGallery)): ?>
    <div class="thumbs">
      <?php foreach ($photos['gallery'] as $g): ?>
        <figure>
          <img src="<?= e(url($g['file_path'])) ?>" alt="">
          <label class="check check-sm"><input type="checkbox" name="gallery_remove[]" value="<?= (int)$g['id'] ?>" <?= in_array((int)$g['id'], $removed, true) ? ' checked' : '' ?>> Remove</label>
        </figure>
      <?php endforeach; ?>
      <?php foreach ($newGallery as $g): ?>
        <figure>
          <img src="<?= e(url($g)) ?>" alt="">
          <input type="hidden" name="gallery_keep[]" value="<?= e($g) ?>">
          <figcaption>Ready to upload</figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
  <?php if ($isAdmin): ?><div class="thumbs" data-gallery-preview></div><?php endif; ?>
</fieldset>

<fieldset class="form-section">
  <legend><?= icon('shield') ?><span>Verification details</span></legend>
  <div class="form-grid cols-2">
    <div class="field">
      <label for="gst_number">GST number <small class="muted">(optional)</small></label>
      <input id="gst_number" name="gst_number" type="text" maxlength="15" autocapitalize="characters" placeholder="e.g. 27ABCDE1234F1Z5"
        value="<?= e(val($biz, 'gst_number')) ?>" class="<?= err_class($errors, 'gst_number') ?>" <?= aria_err($errors, 'gst_number') ?>>
      <?= err_msg($errors, 'gst_number') ?>
    </div>
    <?php if ($isAdmin): ?>
    <div class="field">
      <label for="proof">Business proof upload <small class="muted">PDF, JPG, PNG — max 5 MB</small></label>
      <label class="file-line<?= err_class($errors, 'proof') ?>">
        <input id="proof" name="proof" type="file" accept="application/pdf,image/jpeg,image/png" data-max="<?= (int)config('upload.proof_max') ?>" <?= aria_err($errors, 'proof') ?>>
        <span class="btn btn-outline btn-sm"><?= icon('upload') ?> Choose file</span>
        <span class="file-name" data-file-name>
          <?php if ($keptProof): ?><?= e($media['proof_original'] ?? 'File ready') ?>
          <?php elseif ($savedProof): ?>Uploaded: <?= e($photos['proof']['original_name'] ?? 'proof') ?>
          <?php else: ?>No file chosen<?php endif; ?>
        </span>
      </label>
      <?php if ($keptProof): ?>
        <input type="hidden" name="proof_keep" value="<?= e($keptProof) ?>">
        <input type="hidden" name="proof_keep_name" value="<?= e($media['proof_original'] ?? '') ?>">
      <?php endif; ?>
      <?php if ($isAdmin && $savedProof): ?>
        <a class="small-link" href="<?= e(url('admin/proof/' . $photos['proof']['id'])) ?>" target="_blank"><?= icon('external') ?> View current proof</a>
      <?php endif; ?>
      <p class="field-hint">Seen only by our admin team. Never shown on public pages.</p>
      <?= err_msg($errors, 'proof') ?>
    </div>
    <?php endif; ?>
  </div>
</fieldset>