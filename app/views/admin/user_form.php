<div class="dash-header"></div>
<?php if($error): ?><div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= e($error) ?></div><?php endif; ?>
<div class="card card-body" style="max-width:500px">
<form method="POST">
  <?= csrf() ?>
  <div class="form-group"><label class="form-label">Full Name</label><input type="text" name="name" class="form-control" value="<?= e($user['name'] ?? '') ?>" required></div>
  <div class="form-group"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= e($user['email'] ?? '') ?>" <?= !empty($user) ? 'readonly style="background:#f9f9f9"' : 'required' ?>></div>
  <div class="form-group"><label class="form-label">Password <?= !empty($user) ? '<small style="color:var(--text-light)">(leave blank to keep)</small>' : '<span style="color:#e53935">*</span>' ?></label><input type="password" name="password" class="form-control" <?= empty($user) ? 'required' : '' ?> placeholder="Min 6 characters"></div>
  <div class="form-row">
    <div class="form-group"><label class="form-label">Role</label>
      <select name="role" class="form-control">
        <option value="buyer" <?= ($user['role']??'buyer')==='buyer'?'selected':'' ?>>Buyer</option>
        <option value="seller" <?= ($user['role']??'')==='seller'?'selected':'' ?>>Seller</option>
        <option value="admin" <?= ($user['role']??'')==='admin'?'selected':'' ?>>Admin</option>
      </select>
    </div>
    <div class="form-group"><label class="form-label">Status</label>
      <select name="status" class="form-control">
        <option value="active" <?= ($user['status']??'active')==='active'?'selected':'' ?>>Active</option>
        <option value="inactive" <?= ($user['status']??'')==='inactive'?'selected':'' ?>>Inactive</option>
        <option value="banned" <?= ($user['status']??'')==='banned'?'selected':'' ?>>Banned</option>
      </select>
    </div>
  </div>
  <div class="form-group"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="<?= e($user['phone'] ?? '') ?>"></div>
  <div style="display:flex;gap:10px">
    <button class="btn btn-primary"><i class="fas fa-save"></i> Save</button>
    <a href="<?= url('admin/users') ?>" class="btn btn-secondary">Cancel</a>
  </div>
</form>
</div>