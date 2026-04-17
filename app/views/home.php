<!-- Hero -->
<section class="hero">
  <div class="container hero-cnt">
    <div class="hero-badge"><i class="fas fa-certificate"></i> 100% Organic &amp; Farm Fresh</div>
    <h1>Fresh <span>And Organic</span><br>Products For You</h1>
    <p>From Our Farm To Your Home Without Any Intermediaries</p>
    <div class="hero-btns">
      <a href="<?= url('products') ?>" class="btn btn-white btn-lg"><i class="fas fa-shopping-bag"></i> Shop Now</a>
      <a href="<?= url('auth/register') ?>" class="btn btn-accent btn-lg"><i class="fas fa-user-plus"></i> Join Free</a>
    </div>
  </div>
</section>

<!-- Categories -->
<section class="section section-bg">
  <div class="container">
    <div class="sec-title"><h2>Shop by Category</h2></div>
    <div class="cat-grid">
      <?php foreach($categories as $c): ?>
      <a href="<?= url('category/'.$c['slug']) ?>" class="card cat-card">
        <i class="fas <?= e($c['icon']) ?>"></i>
        <h4><?= e($c['name']) ?></h4>
        <div class="cat-count"><?= $c['product_count'] ?> products</div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Featured Products -->
<section class="section">
  <div class="container">
    <div class="sec-title"><h2>Featured Products</h2><p>Hand-picked fresh from our partner farms</p></div>
    <div class="prod-grid">
      <?php foreach($featured as $p): $price=$p['sale_price']??$p['price']; ?>
      <div class="card prod-card">
        <div class="prod-img">
          <?php if(!empty($p['image']) && $p['image']!=='no-image.png'): ?><img src="<?= uploadUrl($p['image']) ?>" alt="<?= e($p['name']) ?>" loading="lazy"><?php else: ?><img src="<?= url('assets/images/no-image.png') ?>" alt="No image" loading="lazy"><?php endif; ?>
          <?php if($p['sale_price']): ?><span class="prod-badge">SALE</span><?php endif; ?>
          <?php if(isLoggedIn() && hasRole('buyer')): ?>
          <button class="prod-wish" data-id="<?= $p['id'] ?>"><i class="far fa-heart"></i></button>
          <?php endif; ?>
        </div>
        <div class="prod-info">
          <div class="prod-name"><a href="<?= url('products/'.$p['slug']) ?>" style="color:inherit"><?= e($p['name']) ?></a></div>
          <div class="prod-seller"><i class="fas fa-store" style="font-size:.7rem"></i> <?= e($p['seller_name']) ?></div>
          <div>
            <span class="prod-price"><?= money($price) ?>/<?= e($p['unit']) ?></span>
            <?php if($p['sale_price']): ?><span class="prod-old"><?= money($p['price']) ?></span><?php endif; ?>
          </div>
          <div class="prod-actions">
            <a href="<?= url('products/'.$p['slug']) ?>" class="btn btn-outline btn-sm w-100"><i class="fas fa-eye"></i> View</a>
            <?php if(isLoggedIn() && hasRole('buyer')): ?>
            <button class="btn btn-primary btn-sm btn-add-cart" data-id="<?= $p['id'] ?>"><i class="fas fa-cart-plus"></i></button>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-3"><a href="<?= url('products') ?>" class="btn btn-primary btn-lg"><i class="fas fa-arrow-right"></i> View All Products</a></div>
  </div>
</section>

<!-- Features -->
<section class="section section-bg">
  <div class="container">
    <div class="sec-title"><h2>Our Features</h2></div>
    <div class="feat-grid">
      <div class="card feat-card"><div class="feat-icon"><i class="fas fa-seedling"></i></div><h3>Farm Fresh</h3><p>Directly sourced from verified local farmers for maximum freshness.</p></div>
      <div class="card feat-card"><div class="feat-icon"><i class="fas fa-truck"></i></div><h3>Fast Delivery</h3><p>Same-day and next-day delivery options available in select areas.</p></div>
      <div class="card feat-card"><div class="feat-icon"><i class="fas fa-shield-alt"></i></div><h3>Secure Payment</h3><p>Multiple secure payment options including COD, GCash, and more.</p></div>
      <div class="card feat-card"><div class="feat-icon"><i class="fas fa-headset"></i></div><h3>24/7 Support</h3><p>Our dedicated team is always here to help with any concerns.</p></div>
    </div>
  </div>
</section>

<!-- CTA Banner -->
<section class="section" style="background:linear-gradient(135deg,var(--g-dark),var(--g));color:#fff">
  <div class="container text-center">
    <h2 style="color:#fff;margin-bottom:12px">Are You a Farmer or Seller?</h2>
    <p style="color:rgba(255,255,255,.8);margin-bottom:24px;font-size:1.05rem">Join AgriCart and reach thousands of buyers. Zero setup fee.</p>
    <a href="<?= url('auth/register') ?>" class="btn btn-white btn-lg"><i class="fas fa-store"></i> Start Selling Today</a>
  </div>
</section>
