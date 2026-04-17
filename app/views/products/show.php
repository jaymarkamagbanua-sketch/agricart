<div class="section" style="padding-top:32px">
<div class="container">
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:36px;align-items:start" class="prod-detail-grid">
    <div>
      <?php if($product['image']!=='no-image.png'): ?>
      <img src="<?= uploadUrl($product['image']) ?>" alt="<?= e($product['name']) ?>" class="product-detail-img">
      <?php else: ?>
      <div style="height:380px;background:var(--g-pale);border-radius:var(--r-lg);display:flex;align-items:center;justify-content:center;color:var(--txt-l)"><i class="fas fa-image fa-5x"></i></div>
      <?php endif; ?>
    </div>
    <div>
      <div class="chip mb-2"><i class="fas fa-tag"></i> <?= e($product['category_name']) ?></div>
      <h1 style="font-size:1.8rem;margin-bottom:8px"><?= e($product['name']) ?></h1>
      <div class="d-flex align-c gap-2 mb-2">
        <span style="font-size:1.5rem;font-weight:800;color:var(--g-dark)"><?= money($product['sale_price']??$product['price']) ?>/<?= e($product['unit']) ?></span>
        <?php if($product['sale_price']): ?><span style="text-decoration:line-through;color:var(--txt-l)"><?= money($product['price']) ?></span><?php endif; ?>
      </div>
      <p style="margin-bottom:18px"><?= nl2br(e($product['description']??'')) ?></p>
      <div style="background:var(--g-pale);border-radius:var(--r);padding:14px;margin-bottom:18px;font-size:.88rem">
        <div class="d-flex just-b mb-1"><span><i class="fas fa-store"></i> Seller:</span><strong><?= e($product['seller_name']) ?></strong></div>
        <div class="d-flex just-b mb-1"><span><i class="fas fa-boxes"></i> Stock:</span><strong><?= $product['stock'] ?> <?= e($product['unit']) ?> available</strong></div>
        <div class="d-flex just-b"><span><i class="fas fa-eye"></i> Views:</span><strong><?= number_format($product['views']) ?></strong></div>
      </div>
      <?php if(isLoggedIn()&&hasRole('buyer')): ?>
      <form method="POST" action="<?= url('cart/add') ?>" style="display:flex;gap:10px;align-items:center;margin-bottom:14px">
        <?= csrf() ?>
        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
        <div class="qty-row">
          <button type="button" class="qty-btn" data-action="dec">-</button>
          <input type="number" name="quantity" class="qty-in" value="1" min="1" max="<?= $product['stock'] ?>">
          <button type="button" class="qty-btn" data-action="inc">+</button>
        </div>
        <button type="submit" class="btn btn-primary btn-lg" <?= $product['stock']<1?'disabled':'' ?>>
          <i class="fas fa-cart-plus"></i> <?= $product['stock']<1?'Out of Stock':'Add to Cart' ?>
        </button>
      </form>
      <button class="btn btn-outline btn-sm prod-wish <?= $inWish?'on':'' ?>" data-id="<?= $product['id'] ?>">
        <i class="<?= $inWish?'fas':'far' ?> fa-heart"></i> <?= $inWish?'Remove from Wishlist':'Add to Wishlist' ?>
      </button>
      <?php elseif(!isLoggedIn()): ?>
      <a href="<?= url('auth/login') ?>" class="btn btn-primary btn-lg"><i class="fas fa-sign-in-alt"></i> Login to Buy</a>
      <?php endif; ?>
    </div>
  </div>

  <?php if($related): ?>
  <div class="mt-4">
    <div class="sec-title text-left" style="text-align:left;margin-bottom:20px"><h2 style="font-size:1.4rem">Related Products</h2></div>
    <div class="prod-grid">
      <?php foreach($related as $p): $price=$p['sale_price']??$p['price']; ?>
      <div class="card prod-card">
        <div class="prod-img">
          <?php if(!empty($p['image']) && $p['image']!=='no-image.png'): ?><img src="<?= uploadUrl($p['image']) ?>" alt="<?= e($p['name']) ?>" loading="lazy"><?php else: ?><img src="<?= url('assets/images/no-image.png') ?>" alt="No image" loading="lazy"><?php endif; ?>
        </div>
        <div class="prod-info">
          <div class="prod-name"><a href="<?= url('products/'.$p['slug']) ?>" style="color:inherit"><?= e($p['name']) ?></a></div>
          <div><span class="prod-price"><?= money($price) ?>/<?= e($p['unit']) ?></span></div>
          <div class="prod-actions"><a href="<?= url('products/'.$p['slug']) ?>" class="btn btn-outline btn-sm w-100">View</a></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>
</div></div>
<style>@media(max-width:768px){.prod-detail-grid{grid-template-columns:1fr!important}}</style>
