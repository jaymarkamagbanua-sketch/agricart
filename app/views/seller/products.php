<div class="dash-header"><a href="<?= url('seller/products/add') ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add Product</a></div>
<?php if($products): ?>
<div class="table-wrap">
<table>
<thead><tr><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th>Actions</th></tr></thead>
<tbody>
<?php foreach($products as $p): ?>
<tr>
  <td><img src="<?= $p['image'] !== 'no-image.png' ? uploadUrl($p['image'],'products') : url('assets/images/no-image.png') ?>" style="width:50px;height:50px;object-fit:cover;border-radius:8px"></td>
  <td><strong><?= e($p['name']) ?></strong></td>
  <td><?= e($p['category_name']) ?></td>
  <td><?= money($p['sale_price'] ?? $p['price']) ?>/<?= e($p['unit']) ?></td>
  <td><span style="color:<?= $p['stock']>0?'var(--green)':'#e53935' ?>;font-weight:700"><?= $p['stock'] ?></span></td>
  <td><?= statusBadge($p['status']) ?></td>
  <td style="display:flex;gap:6px;flex-wrap:wrap">
    <a href="<?= url('products/'.$p['slug']) ?>" class="btn btn-secondary btn-sm" target="_blank"><i class="fas fa-eye"></i></a>
    <a href="<?= url('seller/products/edit/'.$p['id']) ?>" class="btn btn-outline btn-sm"><i class="fas fa-edit"></i></a>
    <form method="POST" action="<?= url('seller/products/delete') ?>" onsubmit="return confirm('Delete this product?')">
      <?= csrf() ?><input type="hidden" name="product_id" value="<?= $p['id'] ?>">
      <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
    </form>
  </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php else: ?>
<div class="empty-state"><i class="fas fa-box-open"></i><h4>No products yet</h4><a href="<?= url('seller/products/add') ?>" class="btn btn-primary mt-2"><i class="fas fa-plus"></i> Add Your First Product</a></div>
<?php endif; ?>