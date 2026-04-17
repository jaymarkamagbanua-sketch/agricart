<div class="tbl-wrap"><table>
<tr><th>Order #</th><th>Date</th><th>Items</th><th>Total</th><th>Payment</th><th>Status</th><th></th></tr>
<?php if($orders): foreach($orders as $o): ?>
<tr><td><strong><?= e($o['order_number']) ?></strong></td>
<td><?= date('M j, Y',strtotime($o['created_at'])) ?></td>
<td><?= $o['item_count'] ?></td>
<td><?= money($o['total_amount']) ?></td>
<td><?= statusBadge($o['payment_status']) ?></td>
<td><?= statusBadge($o['status']) ?></td>
<td><a href="<?= url('buyer/orders/'.$o['id']) ?>" class="btn btn-sm btn-outline">Details</a></td></tr>
<?php endforeach; else: ?>
<tr><td colspan="7"><div class="empty"><i class="fas fa-box-open"></i><h4>No orders yet</h4></div></td></tr>
<?php endif; ?>
</table></div>
