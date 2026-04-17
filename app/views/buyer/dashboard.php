<?php $this->view = 'buyer/dashboard'; ?>
<div class="stats-grid">
  <div class="stat-card"><div class="stat-ic ic-b"><i class="fas fa-shopping-bag"></i></div><div><div class="stat-lbl">Total Orders</div><div class="stat-val"><?= $total_orders ?></div></div></div>
  <div class="stat-card"><div class="stat-ic ic-o"><i class="fas fa-clock"></i></div><div><div class="stat-lbl">Pending</div><div class="stat-val"><?= $pending_orders ?></div></div></div>
  <div class="stat-card"><div class="stat-ic ic-g"><i class="fas fa-check-circle"></i></div><div><div class="stat-lbl">Delivered</div><div class="stat-val"><?= $completed ?></div></div></div>
  <div class="stat-card"><div class="stat-ic ic-r"><i class="fas fa-heart"></i></div><div><div class="stat-lbl">Wishlist</div><div class="stat-val"><?= $wishlist_count ?></div></div></div>
</div>
<div class="d-flex gap-2 mb-3 flex-wrap">
  <a href="<?= url('products') ?>" class="btn btn-primary"><i class="fas fa-shopping-bag"></i> Browse Products</a>
  <a href="<?= url('cart') ?>" class="btn btn-outline"><i class="fas fa-shopping-cart"></i> My Cart</a>
</div>
<div class="card"><div class="card-body"><h3 class="mb-2">Recent Orders</h3>
<?php if($recent_orders): ?>
<div class="tbl-wrap"><table><tr><th>Order #</th><th>Date</th><th>Items</th><th>Total</th><th>Status</th><th></th></tr>
<?php foreach($recent_orders as $o): ?>
<tr><td><strong><?= e($o['order_number']) ?></strong></td>
<td><?= date('M j, Y',strtotime($o['created_at'])) ?></td>
<td><?= $o['item_count'] ?> items</td>
<td><?= money($o['total_amount']) ?></td>
<td><?= statusBadge($o['status']) ?></td>
<td><a href="<?= url('buyer/orders/'.$o['id']) ?>" class="btn btn-sm btn-outline">View</a></td></tr>
<?php endforeach; ?>
</table></div>
<?php else: ?><div class="empty"><i class="fas fa-box-open"></i><h4>No orders yet</h4><p><a href="<?= url('products') ?>">Start shopping!</a></p></div><?php endif; ?>
</div></div>
