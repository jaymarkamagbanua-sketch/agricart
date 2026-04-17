<div class="dash-header">
  <div style="display:flex;gap:8px">
    <a href="?" class="btn btn-<?= !$status?'primary':'secondary' ?> btn-sm">All</a>
    <a href="?status=pending" class="btn btn-<?= $status==='pending'?'warning':'secondary' ?> btn-sm">Pending</a>
    <a href="?status=active" class="btn btn-<?= $status==='active'?'primary':'secondary' ?> btn-sm">Active</a>
  </div>
</div>
<div class="table-wrap">
<table>
<thead><tr><th>Image</th><th>Name</th><th>Seller</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th>Actions</th></tr></thead>
<tbody>
<?php foreach($products as $p): ?>
<tr>
  <td><img src="<?= $p['image'] !== 'no-image.png' ? uploadUrl($p['image'],'products') : url('assets/images/no-image.png') ?>" style="width:48px;height:48px;object-fit:cover;border-radius:6px"></td>
  <td><strong><?= e($p['name']) ?></strong></td>
  <td><?= e($p['seller_name']) ?></td>
  <td><?= e($p['category_name']) ?></td>
  <td><?= money($p['sale_price'] ?? $p['price']) ?></td>
  <td><?= $p['stock'] ?></td>
  <td><?= statusBadge($p['status']) ?></td>
  <td>
    <div style="display:flex;gap:4px;flex-wrap:wrap">
      <?php if($p['status']==='pending'): ?>
      <form method="POST" action="<?= url('admin/products/approve') ?>">
        <?= csrf() ?><input type="hidden" name="product_id" value="<?= $p['id'] ?>"><input type="hidden" name="status" value="active">
        <button class="btn btn-primary btn-sm" title="Approve"><i class="fas fa-check"></i></button>
      </form>
      <form method="POST" action="<?= url('admin/products/approve') ?>">
        <?= csrf() ?><input type="hidden" name="product_id" value="<?= $p['id'] ?>"><input type="hidden" name="status" value="inactive">
        <button class="btn btn-secondary btn-sm" title="Reject"><i class="fas fa-times"></i></button>
      </form>
      <?php endif; ?>
      <form method="POST" action="<?= url('admin/products/delete') ?>" onsubmit="return confirm('Delete product?')">
        <?= csrf() ?><input type="hidden" name="product_id" value="<?= $p['id'] ?>">
        <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
      </form>
    </div>
  </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>