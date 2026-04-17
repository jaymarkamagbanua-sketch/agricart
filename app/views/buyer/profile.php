<?php if($err??null): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
<?php if($suc??null): ?><div class="alert alert-success"><?= e($suc) ?></div><?php endif; ?>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:22px">
<div class="card"><div class="card-body">
  <h3 class="mb-3">Edit Profile</h3>
  <form method="POST" enctype="multipart/form-data">
  <?= csrf() ?>
  <div class="text-center mb-3">
    <?php if(!empty($user['avatar'])&&$user['avatar']!=='default.png'): ?>
    <img id="avatarPreview" src="<?= uploadUrl($user['avatar'],'avatars') ?>" class="avatar-lg">
    <?php else: ?><div id="avatarPreview" style="width:80px;height:80px;border-radius:50%;background:var(--g-pale);display:flex;align-items:center;justify-content:center;margin:0 auto"><i class="fas fa-user fa-2x" style="color:var(--g)"></i></div><?php endif; ?>
    <div class="mt-1"><label for="avatarInput" class="btn btn-secondary btn-sm" style="cursor:pointer"><i class="fas fa-camera"></i> Change Photo</label>
    <input type="file" name="avatar" id="avatarInput" data-preview="avatarPreview" style="display:none" accept="image/*"></div>
  </div>
  <div class="form-group"><label class="form-label">Full Name</label><input type="text" name="name" class="form-control" value="<?= e($user['name']) ?>" required></div>
  <div class="form-group"><label class="form-label">Email</label><input type="email" class="form-control" value="<?= e($user['email']) ?>" disabled></div>
  <div class="form-group"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="<?= e($user['phone']??'') ?>"></div>
  <div class="form-group"><label class="form-label">Address</label><textarea name="address" class="form-control"><?= e($user['address']??'') ?></textarea></div>
  <button type="submit" class="btn btn-primary btn-block">Save Changes</button>
  </form>
</div></div>
<div class="card"><div class="card-body">
  <h3 class="mb-3">Change Password</h3>
  <form method="POST">
  <?= csrf() ?>
  <div class="form-group"><label class="form-label">Current Password</label><input type="password" name="current_password" class="form-control" placeholder="Current password"></div>
  <div class="form-group"><label class="form-label">New Password</label><input type="password" name="new_password" class="form-control" placeholder="New password (min 6 chars)"></div>
  <button type="submit" class="btn btn-primary btn-block">Update Password</button>
  </form>
</div></div>
</div>
<style>@media(max-width:768px){div[style*="grid-template-columns:1fr 1fr"]{grid-template-columns:1fr!important}}</style>
