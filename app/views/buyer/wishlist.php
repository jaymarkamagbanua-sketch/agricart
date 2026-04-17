<?php if(!$items): ?><div class="empty"><i class="fas fa-heart"></i><h4>Your wishlist is empty</h4><a href="<?= url('products') ?>" class="btn btn-primary mt-2">Browse Products</a></div>
<?php else: ?><div class="prod-grid">
<?php foreach($items as $p): $price=$p['sale_price']??$p['price']; ?>
<div class="card prod-card">
  <div class="prod-img">
    <?php if(!empty($p['image']) && $p['image']!=='no-image.png'): ?><img src="<?= uploadUrl($p['image']) ?>" alt="<?= e($p['name']) ?>"><?php else: ?><img src="<?= url('assets/images/no-image.png') ?>" alt="No image"><?php endif; ?>
    <button class="prod-wish on" data-id="<?= $p['product_id'] ?>"><i class="fas fa-heart"></i></button>
  </div>
  <div class="prod-info">
    <div class="prod-name"><a href="<?= url('products/'.$p['slug']) ?>" style="color:inherit"><?= e($p['name']) ?></a></div>
    <div><span class="prod-price"><?= money($price) ?></span></div>
    <div class="prod-actions"><a href="<?= url('products/'.$p['slug']) ?>" class="btn btn-primary btn-sm w-100">View Product</a></div>
  </div>
</div>
<?php endforeach; ?></div><?php endif; ?>
