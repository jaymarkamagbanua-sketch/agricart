<div class="dash-header"><a href="<?= url('admin/promotions/add') ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add Coupon</a></div>
<?php if($promotions): ?>
<div class="table-wrap">
<table>
<thead><tr><th>Code</th><th>Type</th><th>Value</th><th>Min Order</th><th>Uses</th><th>Expires</th><th>Status</th><th>Actions</th></tr></thead>
<tbody>
<?php foreach($promotions as $p): ?>
<tr>
  <td><strong style="font-family:monospace"><?= e($p['code']) ?></strong></td>
  <td><?= ucfirst($p['type']) ?></td>
  <td><?= $p['type']==='percentage' ? $p['value'].'%' : money($p['value']) ?></td>
  <td><?= money($p['min_order']) ?></td>
  <td><?= $p['used_count'] ?>/<?= $p['max_uses'] ?></td>
  <td><?= $p['expires_at'] ?? '—' ?></td>
  <td><?= statusBadge($p['status']) ?></td>
  <td>
    <form method="POST" action="<?= url('admin/promotions/delete') ?>" onsubmit="return confirm('Delete?')">
      <?= csrf() ?><input type="hidden" name="promotion_id" value="<?= $p['id'] ?>">
      <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
    </form>
  </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php else: ?><div class="empty-state"><i class="fas fa-percent"></i><h4>No promotions yet</h4></div><?php endif; ?>