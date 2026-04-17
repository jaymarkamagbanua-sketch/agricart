<?php if(!$items): ?>
<div class="empty"><i class="fas fa-shopping-cart"></i><h4>Your cart is empty</h4><p><a href="<?= url('products') ?>" class="btn btn-primary mt-2"><i class="fas fa-shopping-bag"></i> Start Shopping</a></p></div>
<?php else: ?>
<div style="display:grid;grid-template-columns:1fr 300px;gap:22px;align-items:start">
<div class="card"><div class="card-body">
  <h3 class="mb-2">Cart Items (<?= count($items) ?>)</h3>
  <?php foreach($items as $item): $price=$item['sale_price']??$item['price']; ?>
  <div class="cart-item">
    <?php if($item['image']!=='no-image.png'): ?><img src="<?= uploadUrl($item['image']) ?>" alt=""><?php else: ?><div style="width:72px;height:72px;background:var(--g-pale);border-radius:var(--r)"></div><?php endif; ?>
    <div class="cart-item-info">
      <div style="font-weight:700"><?= e($item['name']) ?></div>
      <div style="font-size:.8rem;color:var(--txt-l)"><?= e($item['seller_name']) ?> &bull; <?= money($price) ?>/<?= e($item['unit']) ?></div>
      <form method="POST" action="<?= url('cart/update') ?>" class="qty-row mt-1" style="display:inline-flex">
        <?= csrf() ?>
        <input type="hidden" name="product_id" value="<?= $item['product_id'] ?>">
        <button type="button" class="qty-btn" data-action="dec">-</button>
        <input type="number" name="quantity" class="qty-in" value="<?= $item['quantity'] ?>" min="1" max="<?= $item['stock'] ?>">
        <button type="button" class="qty-btn" data-action="inc">+</button>
        <button type="submit" class="btn btn-secondary btn-sm" style="margin-left:6px">Update</button>
      </form>
    </div>
    <div style="text-align:right">
      <div style="font-weight:800;color:var(--g-dark)"><?= money($price * $item['quantity']) ?></div>
      <form method="POST" action="<?= url('cart/remove') ?>" style="margin-top:6px"><?= csrf() ?><input type="hidden" name="product_id" value="<?= $item['product_id'] ?>"><button class="btn btn-danger btn-sm" data-confirm="Remove this item?"><i class="fas fa-trash"></i></button></form>
    </div>
  </div>
  <?php endforeach; ?>
</div></div>
<div>
  <div class="cart-total-box mb-2">
    <h3 class="mb-2">Order Summary</h3>
    <div class="total-row"><span>Subtotal</span><span><?= money($sub) ?></span></div>
    <div class="total-row"><span>Shipping</span><span><?= $ship==0?'<span style="color:var(--g)">FREE</span>':money($ship) ?></span></div>
    <?php if($fmin>0&&$sub<$fmin): ?><div style="font-size:.78rem;color:var(--g);margin:4px 0">Add <?= money($fmin-$sub) ?> more for free shipping!</div><?php endif; ?>
    <div class="total-row grand"><span>Total</span><strong><?= money($sub+$ship) ?></strong></div>
    <a href="<?= url('cart/checkout') ?>" class="btn btn-primary btn-block btn-lg mt-2"><i class="fas fa-lock"></i> Proceed to Checkout</a>
  </div>
  <div class="card"><div class="card-body">
    <h4 class="mb-2">Have a coupon?</h4>
    <div class="input-group">
      <input type="text" id="couponCode" class="form-control" placeholder="Enter coupon code">
      <button class="btn btn-accent" id="applyCoupon">Apply</button>
    </div>
  </div></div>
</div>
</div>
<style>@media(max-width:768px){div[style*="grid-template-columns:1fr 300px"]{grid-template-columns:1fr!important}}</style>
<?php endif; ?>
