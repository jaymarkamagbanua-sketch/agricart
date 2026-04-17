<div class="dash-header"></div>
<div class="table-wrap">
<table>
<thead><tr><th>Order #</th><th>Buyer</th><th>Date</th><th>Total</th><th>Payment</th><th>Status</th><th>Action</th></tr></thead>
<tbody>
<?php foreach($orders as $o): ?>
<tr>
  <td><strong><?= e($o['order_number']) ?></strong></td>
  <td><?= e($o['buyer_name'] ?? '—') ?></td>
  <td><?= date('M j, Y', strtotime($o['created_at'])) ?></td>
  <td><?= money($o['total_amount']) ?></td>
  <td><?= statusBadge($o['payment_status']) ?></td>
  <td><?= statusBadge($o['status']) ?></td>
  <td><a href="<?= url('admin/orders/'.$o['id']) ?>" class="btn btn-outline btn-sm"><i class="fas fa-eye"></i> Manage</a></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>