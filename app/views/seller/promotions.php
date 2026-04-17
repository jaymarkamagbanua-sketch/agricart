<div class="dash-header"></div>
<?php if($promotions): ?>
<div class="table-wrap">
<table>
<thead><tr><th>Code</th><th>Type</th><th>Value</th><th>Min Order</th><th>Uses</th><th>Expires</th><th>Status</th></tr></thead>
<tbody>
<?php foreach($promotions as $p): ?>
<tr>
  <td><strong style="font-family:monospace;font-size:.95rem"><?= e($p['code']) ?></strong></td>
  <td><?= ucfirst($p['type']) ?></td>
  <td><?= $p['type']==='percentage' ? $p['value'].'%' : money($p['value']) ?></td>
  <td><?= money($p['min_order']) ?></td>
  <td><?= $p['used_count'] ?>/<?= $p['max_uses'] ?></td>
  <td><?= $p['expires_at'] ?? 'No expiry' ?></td>
  <td><?= statusBadge($p['status']) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php else: ?>
<div class="empty-state"><i class="fas fa-percent"></i><h4>No promotions available</h4><p>Contact admin to create promotions for your store.</p></div>
<?php endif; ?>