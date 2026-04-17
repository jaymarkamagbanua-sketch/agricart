<div class="dash-header"><span class="breadcrumb"><?= date('l, F j, Y') ?></span></div>
<div class="stats-grid">
  <div class="stat-card"><div class="stat-icon blue"><i class="fas fa-users"></i></div><div><div class="stat-label">Total Users</div><div class="stat-value"><?= $total_users ?></div></div></div>
  <div class="stat-card"><div class="stat-icon green"><i class="fas fa-store"></i></div><div><div class="stat-label">Sellers</div><div class="stat-value"><?= $total_sellers ?></div></div></div>
  <div class="stat-card"><div class="stat-icon orange"><i class="fas fa-user-tag"></i></div><div><div class="stat-label">Buyers</div><div class="stat-value"><?= $total_buyers ?></div></div></div>
  <div class="stat-card"><div class="stat-icon green"><i class="fas fa-box-open"></i></div><div><div class="stat-label">Products</div><div class="stat-value"><?= $total_products ?></div></div></div>
  <div class="stat-card"><div class="stat-icon orange"><i class="fas fa-clock"></i></div><div><div class="stat-label">Pending Products</div><div class="stat-value"><?= $pending_products ?></div></div></div>
  <div class="stat-card"><div class="stat-icon blue"><i class="fas fa-shopping-bag"></i></div><div><div class="stat-label">Total Orders</div><div class="stat-value"><?= $total_orders ?></div></div></div>
</div>
<div class="card card-body">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px">
    <h3 style="font-size:1rem;margin:0">Recent Orders</h3>
    <a href="<?= url('admin/orders') ?>" class="btn btn-outline btn-sm">View All</a>
  </div>
  <?php if($recent_orders): ?>
  <div class="table-wrap" style="box-shadow:none">
  <table>
  <thead><tr><th>Order #</th><th>Buyer</th><th>Date</th><th>Total</th><th>Payment</th><th>Status</th><th>Action</th></tr></thead>
  <tbody>
  <?php foreach($recent_orders as $o): ?>
  <tr>
    <td><strong><?= e($o['order_number']) ?></strong></td>
    <td><?= e($o['buyer_name'] ?? '—') ?></td>
    <td><?= date('M j Y', strtotime($o['created_at'])) ?></td>
    <td><?= money($o['total_amount']) ?></td>
    <td><?= statusBadge($o['payment_status']) ?></td>
    <td><?= statusBadge($o['status']) ?></td>
    <td><a href="<?= url('admin/orders/'.$o['id']) ?>" class="btn btn-outline btn-sm"><i class="fas fa-eye"></i></a></td>
  </tr>
  <?php endforeach; ?>
  </tbody>
  </table>
  </div>
  <?php else: ?><div class="empty-state" style="padding:24px"><i class="fas fa-shopping-bag" style="font-size:2rem"></i><p>No orders yet</p></div><?php endif; ?>
</div>