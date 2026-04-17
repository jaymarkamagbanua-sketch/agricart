<div class="dash-header"></div>
<?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<div class="card card-body" style="max-width:500px">
<form method="POST">
  <?= csrf() ?>
  <div class="form-group"><label class="form-label">Name</label><input type="text" name="name" class="form-control" value="<?= e($category['name'] ?? '') ?>" required></div>
  <div class="form-group"><label class="form-label">Font Awesome Icon Class <small style="color:var(--text-light)">(e.g. fa-carrot)</small></label><input type="text" name="icon" class="form-control" value="<?= e($category['icon'] ?? 'fa-leaf') ?>"><div style="margin-top:6px"><i class="fas <?= e($category['icon'] ?? 'fa-leaf') ?>" id="iconPreview" style="color:var(--green);font-size:1.5rem"></i></div></div>
  <div class="form-group"><label class="form-label">Description</label><textarea name="description" class="form-control"><?= e($category['description'] ?? '') ?></textarea></div>
  <?php if(!empty($category)): ?>
  <div class="form-group"><label class="form-label">Status</label><select name="status" class="form-control"><option value="active" <?= $category['status']==='active'?'selected':'' ?>>Active</option><option value="inactive" <?= $category['status']==='inactive'?'selected':'' ?>>Inactive</option></select></div>
  <?php endif; ?>
  <div style="display:flex;gap:10px">
    <button class="btn btn-primary"><i class="fas fa-save"></i> Save</button>
    <a href="<?= url('admin/categories') ?>" class="btn btn-secondary">Cancel</a>
  </div>
</form>
</div>