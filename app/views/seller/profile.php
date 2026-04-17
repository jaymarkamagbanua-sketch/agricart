<div class="dash-header"></div>
<?php if(isset($success) && $success): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= e($success) ?></div><?php endif; ?>
<div class="card card-body" style="max-width:600px">
<form method="POST" enctype="multipart/form-data">
  <?= csrf() ?>
  <div class="text-center mb-3">
    <img src="<?= $user['avatar'] !== 'default.png' ? uploadUrl($user['avatar'],'avatars') : 'https://ui-avatars.com/api/?name='.urlencode($user['name']).'&background=2d8a4e&color=fff' ?>" class="img-avatar-lg" style="display:block;margin:0 auto 10px">
    <label class="btn btn-outline btn-sm"><i class="fas fa-camera"></i> Change Photo<input type="file" name="avatar" accept="image/*" style="display:none"></label>
  </div>
  <div class="form-group"><label class="form-label">Full Name</label><input type="text" name="name" class="form-control" value="<?= e($user['name']) ?>" required></div>
  <div class="form-group"><label class="form-label">Email</label><input type="email" class="form-control" value="<?= e($user['email']) ?>" readonly style="background:#f9f9f9"></div>
  <div class="form-group"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="<?= e($user['phone'] ?? '') ?>"></div>
  <div class="form-group"><label class="form-label">Store Address / Location</label><textarea name="address" class="form-control"><?= e($user['address'] ?? '') ?></textarea></div>
  <button class="btn btn-primary btn-block"><i class="fas fa-save"></i> Save Changes</button>
</form>
</div>