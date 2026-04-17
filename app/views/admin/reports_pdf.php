<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= e($title) ?> - <?= e(APP_NAME) ?></title>
<style>
  body{font-family:Arial,Helvetica,sans-serif;color:#1a2b18;margin:24px;}
  h1,h2{margin:0 0 12px;}
  h1{font-size:1.8rem;}
  .meta{margin-bottom:24px;font-size:.95rem;color:#4a5a40;}
  table{width:100%;border-collapse:collapse;margin-bottom:28px;}
  th,td{padding:10px 12px;border:1px solid #dce5db;text-align:left;}
  th{background:#f5faf2;color:#29512c;font-weight:700;}
  .summary{display:flex;gap:18px;flex-wrap:wrap;margin-bottom:24px;}
  .card{flex:1 1 220px;background:#f5faf2;padding:16px;border-radius:14px;box-shadow:0 4px 20px rgba(0,0,0,.05);}
  .card strong{display:block;font-size:1.5rem;margin-top:6px;color:#1d3e21;}
  @media print{body{margin:12px;} .no-print{display:none!important;}}
</style>
</head>
<body>
  <div class="no-print" style="margin-bottom:18px;"><button onclick="window.print()" style="padding:10px 16px;background:#2d8a4e;color:#fff;border:none;border-radius:8px;cursor:pointer">Print / Save PDF</button></div>
  <h1>Admin Reports</h1>
  <div class="meta">Generated on <?= date('F j, Y, g:i A') ?></div>
  <div class="summary">
    <div class="card"><div>Total Revenue</div><strong><?= money(array_sum(array_column($monthly,'revenue'))) ?></strong></div>
    <div class="card"><div>Months Included</div><strong><?= count($monthly) ?></strong></div>
  </div>
  <h2>Monthly Revenue</h2>
  <table>
    <thead><tr><th>Month</th><th>Orders</th><th>Revenue</th></tr></thead>
    <tbody>
      <?php foreach($monthly as $row): ?>
      <tr><td><?= e($row['month']) ?></td><td><?= (int)$row['orders'] ?></td><td><?= money((float)$row['revenue']) ?></td></tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <h2>Top Products</h2>
  <table>
    <thead><tr><th>Product</th><th>Sold</th></tr></thead>
    <tbody>
      <?php foreach($topProducts as $p): ?>
      <tr><td><?= e($p['name']) ?></td><td><?= (int)$p['sold'] ?></td></tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <script>window.onload=function(){window.print();};</script>
</body>
</html>
