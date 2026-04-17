<div class="dash-header"><a href="<?= url('seller/products/add') ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add Product</a></div>
<div class="stats-grid">
  <div class="stat-card"><div class="stat-icon green"><i class="fas fa-box-open"></i></div><div><div class="stat-label">Products</div><div class="stat-value"><?= $total_products ?></div></div></div>
  <div class="stat-card"><div class="stat-icon blue"><i class="fas fa-shopping-bag"></i></div><div><div class="stat-label">Total Orders</div><div class="stat-value"><?= $total_orders ?></div></div></div>
  <div class="stat-card"><div class="stat-icon green"><i class="fas fa-peso-sign"></i></div><div><div class="stat-label">Revenue</div><div class="stat-value" style="font-size:1.2rem"><?= money($revenue) ?></div></div></div>
  <div class="stat-card"><div class="stat-icon orange"><i class="fas fa-clock"></i></div><div><div class="stat-label">Pending Orders</div><div class="stat-value"><?= $pending_orders ?></div></div></div>
</div>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
  <div class="card card-body">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px">
      <h3 style="font-size:1rem;margin:0">Recent Orders</h3>
      <a href="<?= url('seller/orders') ?>" class="btn btn-outline btn-sm">View All</a>
    </div>
    <?php if($recent_orders): ?>
    <table style="width:100%;border-collapse:collapse">
      <thead><tr><th style="background:transparent;color:var(--text-light);font-size:.75rem;padding:4px 0;border-bottom:1px solid var(--border)">Order #</th><th style="background:transparent;color:var(--text-light);font-size:.75rem">Total</th><th style="background:transparent;color:var(--text-light);font-size:.75rem">Status</th></tr></thead>
      <tbody>
        <?php foreach($recent_orders as $o): ?>
        <tr>
          <td style="padding:7px 0;border-bottom:1px solid var(--border);font-size:.85rem"><a href="<?= url('seller/orders/'.$o['id']) ?>"><?= e($o['order_number']) ?></a></td>
          <td style="padding:7px 0;border-bottom:1px solid var(--border);font-size:.85rem"><?= money($o['total_amount']) ?></td>
          <td style="padding:7px 0;border-bottom:1px solid var(--border)"><?= statusBadge($o['status']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php else: ?>
    <div class="empty-state" style="padding:20px"><i class="fas fa-shopping-bag" style="font-size:2rem"></i><p>No orders yet</p></div>
    <?php endif; ?>
  </div>
  <div class="card card-body">
    <h3 style="font-size:1rem;margin-bottom:14px">Monthly Sales</h3>
    <canvas id="salesChart" height="200"></canvas>
    <script>
    window.chartQueue = window.chartQueue || [];
    window.chartQueue.push({
      id: 'salesChart',
      config: {
        type: 'bar',
        data: {
          labels: <?= json_encode(array_column(array_reverse($monthly_sales ?? []),'month')) ?>,
          datasets: [{
            label: 'Revenue',
            data: <?= json_encode(array_map('floatval',array_column(array_reverse($monthly_sales ?? []),'total'))) ?>,
            backgroundColor: 'rgba(45,138,78,.7)',
            borderRadius: 6
          }]
        },
        options: {
          plugins: { legend: { display: false } },
          scales: { y: { beginAtZero: true } }
        }
      }
    });
    </script>
  </div>
</div>