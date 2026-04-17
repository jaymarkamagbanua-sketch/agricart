<div class="section" style="padding-top:32px">
<div class="container">
  <!-- Filters -->
  <div class="d-flex align-c just-b flex-wrap gap-2 mb-3" style="background:#fff;padding:16px;border-radius:var(--r-lg);box-shadow:var(--sh)">
    <div>
      <h2 style="font-size:1.35rem;margin:0"><?= isset($currentCat)?e($currentCat['name']):'All Products' ?></h2>
      <p style="font-size:.82rem;margin:0"><?= $total ?> products found</p>
    </div>
    <form method="GET" class="d-flex gap-1 flex-wrap">
      <input type="text" name="q" class="form-control" style="width:220px" placeholder="Search products..." value="<?= e($q??'') ?>">
      <select name="cat" class="form-control" style="width:160px" onchange="this.form.submit()">
        <option value="">All Categories</option>
        <?php foreach($categories as $c): ?>
        <option value="<?= $c['id'] ?>" <?= ($cid??0)==$c['id']?'selected':'' ?>><?= e($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <button class="btn btn-primary"><i class="fas fa-search"></i></button>
    </form>
  </div>

  <?php if(!$products): ?>
  <div class="empty"><i class="fas fa-box-open"></i><h4>No products found</h4><p>Try a different search or category.</p></div>
  <?php else: ?>
  <div class="prod-grid">
    <?php foreach($products as $p): $price=$p['sale_price']??$p['price']; ?>
    <div class="card prod-card">
      <div class="prod-img">
        <?php if(!empty($p['image']) && $p['image']!=='no-image.png'): ?><img src="<?= uploadUrl($p['image']) ?>" alt="<?= e($p['name']) ?>" loading="lazy"><?php else: ?><img src="<?= url('assets/images/no-image.png') ?>" alt="No image" loading="lazy"><?php endif; ?>
        <?php if($p['sale_price']): ?><span class="prod-badge">SALE</span><?php endif; ?>
        <?php if(isLoggedIn()&&hasRole('buyer')): ?><button class="prod-wish" data-id="<?= $p['id'] ?>"><i class="far fa-heart"></i></button><?php endif; ?>
      </div>
      <div class="prod-info">
        <div class="prod-name"><a href="<?= url('products/'.$p['slug']) ?>" style="color:inherit"><?= e($p['name']) ?></a></div>
        <div class="prod-seller"><i class="fas fa-store" style="font-size:.7rem"></i> <?= e($p['seller_name']) ?></div>
        <div><span class="prod-price"><?= money($price) ?>/<?= e($p['unit']) ?></span><?php if($p['sale_price']): ?><span class="prod-old"><?= money($p['price']) ?></span><?php endif; ?></div>
        <div class="prod-actions">
          <a href="<?= url('products/'.$p['slug']) ?>" class="btn btn-outline btn-sm w-100"><i class="fas fa-eye"></i> View</a>
          <?php if(isLoggedIn()&&hasRole('buyer')): ?><button class="btn btn-primary btn-sm btn-add-cart" data-id="<?= $p['id'] ?>"><i class="fas fa-cart-plus"></i></button><?php endif; ?>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php if(!empty($pg)): echo paginationHtml($total,$pg['page'],$pg['perPage'],url('products')); endif; ?>
  <?php endif; ?>
</div></div>
