<div class="dash-header"></div>
<div class="card card-body" style="max-width:500px">
<form method="POST">
  <?= csrf() ?>
  <div class="form-group"><label class="form-label">Coupon Code <span style="color:#e53935">*</span></label><input type="text" name="code" class="form-control" required placeholder="e.g. FRESH20" style="text-transform:uppercase"></div>
  <div class="form-group"><label class="form-label">Description</label><input type="text" name="description" class="form-control" placeholder="e.g. 20% off on all vegetables"></div>
  <div class="form-row">
    <div class="form-group"><label class="form-label">Type</label><select name="type" class="form-control"><option value="percentage">Percentage (%)</option><option value="fixed">Fixed Amount (₱)</option></select></div>
    <div class="form-group"><label class="form-label">Value</label><input type="number" name="value" class="form-control" step="0.01" min="0" required placeholder="e.g. 20"></div>
  </div>
  <div class="form-row">
    <div class="form-group"><label class="form-label">Min Order Amount</label><input type="number" name="min_order" class="form-control" step="0.01" min="0" value="0"></div>
    <div class="form-group"><label class="form-label">Max Uses</label><input type="number" name="max_uses" class="form-control" min="1" value="100"></div>
  </div>
  <div class="form-group"><label class="form-label">Expires At <small style="color:var(--text-light)">(optional)</small></label><input type="date" name="expires_at" class="form-control"></div>
  <div style="display:flex;gap:10px">
    <button class="btn btn-primary"><i class="fas fa-save"></i> Create Coupon</button>
    <a href="<?= url('admin/promotions') ?>" class="btn btn-secondary">Cancel</a>
  </div>
</form>
</div>