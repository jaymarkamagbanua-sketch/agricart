<div class="dash-header">
  <div><h2 style="font-size:1.2rem"><?= e($title) ?></h2><span class="breadcrumb"><a href="<?= url('seller/products') ?>">Products</a> &rsaquo; <?= e($title) ?></span></div>
</div>
<div class="card card-body" style="max-width:700px">
<form method="POST" enctype="multipart/form-data">
  <?= csrf() ?>
  <div class="form-row">
    <div class="form-group">
      <label class="form-label">Product Name <span style="color:#e53935">*</span></label>
      <input type="text" name="name" class="form-control" value="<?= e($product['name'] ?? '') ?>" required>
    </div>
    <div class="form-group">
      <label class="form-label">Category <span style="color:#e53935">*</span></label>
      <select name="category_id" class="form-control" required>
        <option value="">Select category...</option>
        <?php foreach($categories as $cat): ?>
        <option value="<?= $cat['id'] ?>" <?= ($product['category_id'] ?? '')==$cat['id']?'selected':'' ?>><?= e($cat['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>
  <div class="form-group">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control" rows="4" placeholder="Describe your product..."><?= e($product['description'] ?? '') ?></textarea>
  </div>
  <div class="form-row">
    <div class="form-group">
      <label class="form-label">Price (₱) <span style="color:#e53935">*</span></label>
      <input type="number" name="price" class="form-control" step="0.01" min="0" value="<?= $product['price'] ?? '' ?>" required>
    </div>
    <div class="form-group">
      <label class="form-label">Sale Price (₱) <small style="color:var(--text-light)">(optional)</small></label>
      <input type="number" name="sale_price" class="form-control" step="0.01" min="0" value="<?= $product['sale_price'] ?? '' ?>">
    </div>
  </div>
  <div class="form-row">
    <div class="form-group">
      <label class="form-label">Stock Quantity <span style="color:#e53935">*</span></label>
      <input type="number" name="stock" class="form-control" min="0" value="<?= $product['stock'] ?? 0 ?>" required>
    </div>
    <div class="form-group">
      <label class="form-label">Unit</label>
      <select name="unit" class="form-control">
        <?php foreach(['kg','g','lb','bundle','piece','dozen','liter','box','sack'] as $u): ?>
        <option value="<?= $u ?>" <?= ($product['unit']??'kg')===$u?'selected':'' ?>><?= ucfirst($u) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>
  <div class="form-group">
    <label class="form-label">Product Image</label>
    <?php if(!empty($product['image']) && $product['image'] !== 'no-image.png'): ?>
    <div class="mb-1"><img src="<?= uploadUrl($product['image'],'products') ?>" style="width:100px;height:100px;object-fit:cover;border-radius:8px"></div>
    <?php endif; ?>
    <input type="file" name="image" class="form-control" accept="image/*">
    <small style="color:var(--text-light)">JPG, PNG, WEBP. Max 2MB.</small>
  </div>
  <div style="display:flex;gap:10px">
    <button class="btn btn-primary"><i class="fas fa-save"></i> Save Product</button>
    <a href="<?= url('seller/products') ?>" class="btn btn-secondary">Cancel</a>
  </div>
  <p style="font-size:.78rem;color:var(--text-light);margin-top:10px"><i class="fas fa-info-circle"></i> New products require admin approval before going live.</p>
</form>
</div>