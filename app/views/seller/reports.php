<div class="dash-header"></div>
<div class="stats-grid mb-3">
  <div class="stat-card"><div class="stat-icon green"><i class="fas fa-peso-sign"></i></div><div><div class="stat-label">Total Revenue</div><div class="stat-value" style="font-size:1.2rem"><?= money($revenue) ?></div></div></div>
</div>
<div class="card card-body">
  <h3 style="font-size:1rem;margin-bottom:14px">Monthly Revenue</h3>
  <canvas id="reportChart" height="120"></canvas>
  <script>
  window.chartQueue = window.chartQueue || [];
  window.chartQueue.push({
    id: 'reportChart',
    config: {
      type: 'line',
      data: {
        labels: <?= json_encode(array_column(array_reverse($monthly ?? []),'month')) ?>,
        datasets: [{
          label: 'Revenue (₱)',
          data: <?= json_encode(array_map('floatval',array_column(array_reverse($monthly ?? []),'total'))) ?>,
          borderColor: 'var(--green)',
          backgroundColor: 'rgba(45,138,78,.1)',
          tension: .4,
          fill: true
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
<?php if($monthly): ?>
<div class="table-wrap mt-3">
<table><thead><tr><th>Month</th><th>Revenue</th></tr></thead>
<tbody>
<?php foreach($monthly as $row): ?>
<tr><td><?= e($row['month']) ?></td><td><?= money($row['total']) ?></td></tr>
<?php endforeach; ?>
</tbody></table>
</div>
<?php endif; ?>