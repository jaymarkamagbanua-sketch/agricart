<div class="dash-header">
  <div style="display:flex;gap:8px;flex-wrap:wrap">
    <a href="<?= url('admin/users') ?>" class="btn btn-<?= !$role?'primary':'secondary' ?> btn-sm">All</a>
    <a href="<?= url('admin/users?role=buyer') ?>" class="btn btn-<?= $role==='buyer'?'primary':'secondary' ?> btn-sm">Buyers</a>
    <a href="<?= url('admin/users?role=seller') ?>" class="btn btn-<?= $role==='seller'?'primary':'secondary' ?> btn-sm">Sellers</a>
    <a href="<?= url('admin/users/add') ?>" class="btn btn-accent btn-sm"><i class="fas fa-plus"></i> Add User</a>
  </div>
</div>
<div class="table-wrap">
<table>
<thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Joined</th><th>Actions</th></tr></thead>
<tbody>
<?php foreach($users as $u): ?>
<tr>
  <td style="display:flex;align-items:center;gap:10px">
    <img src="<?= $u['avatar'] !== 'default.png' ? uploadUrl($u['avatar'],'avatars') : 'https://ui-avatars.com/api/?name='.urlencode($u['name']).'&background=2d8a4e&color=fff&size=40' ?>" class="img-avatar">
    <strong><?= e($u['name']) ?></strong>
  </td>
  <td><?= e($u['email']) ?></td>
  <td><span class="badge badge-<?= ['admin'=>'primary','seller'=>'info','buyer'=>'secondary'][$u['role']] ?>"><?= ucfirst($u['role']) ?></span></td>
  <td><?= statusBadge($u['status']) ?></td>
  <td><?= date('M j, Y', strtotime($u['created_at'])) ?></td>
  <td style="display:flex;gap:6px">
    <a href="<?= url('admin/users/edit/'.$u['id']) ?>" class="btn btn-outline btn-sm"><i class="fas fa-edit"></i></a>
    <?php if($u['id'] != $_SESSION['user_id']): ?>
    <form method="POST" action="<?= url('admin/users/delete') ?>" onsubmit="return confirm('Delete user?')">
      <?= csrf() ?><input type="hidden" name="user_id" value="<?= $u['id'] ?>">
      <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
    </form>
    <?php endif; ?>
  </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>