<?php
/**
 * Image upload box with preview.
 * @var string $name     input name (e.g. "photo")
 * @var string $label
 * @var string $hint
 * @var ?string $current current file path (uploads/...) to preview
 * @var bool $keep       add a hidden *_keep field (re-show a file uploaded in a failed submit)
 * @var bool $removable  show a "remove" tick when there is a current file
 * @var array $errors
 */
$current = $current ?? null;
$keep = $keep ?? false;
$removable = $removable ?? false;
?>
<div class="upload<?= err_class($errors, $name) ?>" data-upload>
  <span class="upload-label"><?= e($label) ?></span>
  <label class="upload-box">
    <input type="file" name="<?= e($name) ?>" accept="image/jpeg,image/png" data-max="<?= (int)config('upload.image_max') ?>"<?= aria_err($errors, $name) ?>>
    <img class="upload-preview" src="<?= $current ? e(url($current)) : '' ?>" alt="" <?= $current ? '' : 'hidden' ?>>
    <span class="upload-empty" <?= $current ? 'hidden' : '' ?>>
      <?= icon('image') ?>
      <strong>Upload <?= e(mb_strtolower($label)) ?></strong>
      <small><?= e($hint) ?></small>
    </span>
  </label>
  <?php if ($keep && $current): ?><input type="hidden" name="<?= e($name) ?>_keep" value="<?= e($current) ?>"><?php endif; ?>
  <?php if ($removable && $current): ?>
    <label class="check check-sm"><input type="checkbox" name="<?= e($name) ?>_remove" value="1"> Remove</label>
  <?php endif; ?>
  <?= err_msg($errors, $name) ?>
</div>
