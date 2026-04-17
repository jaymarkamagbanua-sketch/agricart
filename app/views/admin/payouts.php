<div class="dash-header"></div>
<?php if($payouts): ?>
<div class="table-wrap">
<table>
<thead><tr><th>Seller</th><th>Amount</th><th>Method</th><th>Account</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
<tbody>
<?php foreach($payouts as $p): ?>
<tr>
  <td><strong><?= e($p['seller_name']) ?></strong><br><small style="color:var(--text-light)"><?= e($p['seller_email']) ?></small></td>
  <td><?= money($p['amount']) ?></td>
  <td><?= ucfirst(str_replace('_',' ',$p['method'])) ?></td>
  <td style="font-size:.82rem"><?= e($p['account_details']) ?></td>
  <td><?= date('M j, Y', strtotime($p['created_at'])) ?></td>
  <td><?= statusBadge($p['status']) ?></td>
  <td>
    <?php if($p['status']==='pending'): ?>
    <div style="display:flex;gap:4px">
      <form method="POST" action="<?= url('admin/payouts/process') ?>">
        <?= csrf() ?><input type="hidden" name="payout_id" value="<?= $p['id'] ?>"><input type="hidden" name="status" value="completed">
        <button class="btn btn-primary btn-sm" title="Approve"><i class="fas fa-check"></i></button>
      </form>
      <form method="POST" action="<?= url('admin/payouts/process') ?>">
        <?= csrf() ?><input type="hidden" name="payout_id" value="<?= $p['id'] ?>"><input type="hidden" name="status" value="rejected">
        <button class="btn btn-danger btn-sm" title="Reject"><i class="fas fa-times"></i></button>
      </form>
    </div>
    <?php else: ?><span style="font-size:.8rem;color:var(--text-light)">Processed</span><?php endif; ?>
  </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php else: ?><div class="empty-state"><i class="fas fa-money-bill-wave"></i><h4>No payout requests</h4></div><?php endif; ?>