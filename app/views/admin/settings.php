<div class="dash-header"></div>
<?php if(isset($success) && $success): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= e($success) ?></div><?php endif; ?>
<div class="card card-body" style="max-width:600px">
<form method="POST">
  <?= csrf() ?>
  <h3 style="font-size:1rem;margin-bottom:14px;padding-bottom:8px;border-bottom:1px solid var(--border)">General</h3>
  <div class="form-row">
    <div class="form-group"><label class="form-label">Site Name</label><input type="text" name="site_name" class="form-control" value="<?= e($settings['site_name'] ?? '') ?>" required></div>
    <div class="form-group"><label class="form-label">Tagline</label><input type="text" name="site_tagline" class="form-control" value="<?= e($settings['site_tagline'] ?? '') ?>"></div>
  </div>
  <div class="form-row">
    <div class="form-group"><label class="form-label">Currency Symbol</label><input type="text" name="currency_symbol" class="form-control" value="<?= e($settings['currency_symbol'] ?? '₱') ?>"></div>
    <div class="form-group"><label class="form-label">Shipping Fee (₱)</label><input type="number" name="shipping_fee" class="form-control" step="0.01" value="<?= e($settings['shipping_fee'] ?? '50') ?>"></div>
  </div>
  <div class="form-group"><label class="form-label">Free Shipping Minimum (₱)</label><input type="number" name="free_shipping_min" class="form-control" step="0.01" value="<?= e($settings['free_shipping_min'] ?? '500') ?>"></div>
  <h3 style="font-size:1rem;margin:20px 0 14px;padding-bottom:8px;border-bottom:1px solid var(--border)">Contact Info</h3>
  <div class="form-group"><label class="form-label">Contact Email</label><input type="email" name="contact_email" class="form-control" value="<?= e($settings['contact_email'] ?? '') ?>"></div>
  <div class="form-group"><label class="form-label">Contact Phone</label><input type="text" name="contact_phone" class="form-control" value="<?= e($settings['contact_phone'] ?? '') ?>"></div>
  <div class="form-group"><label class="form-label">Address</label><textarea name="address" class="form-control"><?= e($settings['address'] ?? '') ?></textarea></div>
  <button class="btn btn-primary btn-block"><i class="fas fa-save"></i> Save Settings</button>
</form>
</div>