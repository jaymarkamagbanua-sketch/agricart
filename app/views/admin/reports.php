<div class="dash-header" style="display:flex;justify-content:space-between;align-items:center"><a href="<?= url('admin/reports/pdf') ?>" class="btn btn-outline btn-sm"><i class="fas fa-file-pdf"></i> Export PDF</a></div>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
  <div class="card card-body">
    <h3 style="font-size:1rem;margin-bottom:14px">Monthly Revenue</h3>
    <canvas id="revenueChart" height="200"></canvas>
    <script>
    window.chartQueue = window.chartQueue || [];
    window.chartQueue.push({
      id: 'revenueChart',
      config: {
        type: 'bar',
        data: {
          labels: <?= json_encode(array_column(array_reverse($monthly ?? []),'month')) ?>,
          datasets: [{
            label: 'Revenue',
            data: <?= json_encode(array_map('floatval',array_column(array_reverse($monthly ?? []),'revenue'))) ?>,
            backgroundColor: 'rgba(45,138,78,.75)',
            borderRadius: 6
          }]
        },
        options: {
          plugins: { legend: { display: false } },
          scales: { y: { beginAtZero: true, ticks: { callback: function(v){ return '₱'+v.toLocaleString(); } } } }
        }
      }
    });
    </script>
  </div>
  <div class="card card-body">
    <h3 style="font-size:1rem;margin-bottom:14px">Top Products</h3>
    <?php if($topProducts): ?>
    <table style="width:100%;border-collapse:collapse">
      <thead><tr><th style="background:transparent;color:var(--text-light);font-size:.75rem;padding:4px 0;border-bottom:1px solid var(--border)">Product</th><th style="background:transparent;color:var(--text-light);font-size:.75rem">Sold</th></tr></thead>
      <tbody>
        <?php foreach($topProducts as $p): ?>
        <tr><td style="padding:7px 0;border-bottom:1px solid var(--border);font-size:.85rem"><?= e($p['name']) ?></td><td style="padding:7px 0;border-bottom:1px solid var(--border);font-weight:700"><?= $p['sold'] ?></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php else: ?><div class="empty-state" style="padding:20px"><p>No sales data yet</p></div><?php endif; ?>
  </div>
</div>