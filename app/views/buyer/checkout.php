<div style="display:grid;grid-template-columns:1fr 300px;gap:22px;align-items:start">
<div class="card"><div class="card-body">
  <h3 class="mb-3">Delivery Details</h3>
  <form method="POST" id="checkoutForm">
  <?= csrf() ?>
  <div class="form-group"><label class="form-label">Shipping Address *</label>
    <textarea name="shipping_address" class="form-control" rows="3" required><?= e($user['address']??'') ?></textarea></div>
  <div class="form-group"><label class="form-label">Payment Method *</label>
    <select name="payment_method" class="form-control">
      <option value="cod">Cash on Delivery (COD)</option>
      <option value="gcash">GCash</option>
      <option value="bank_transfer">Bank Transfer</option>
      <option value="paypal">PayPal</option>
    </select></div>
  <div class="form-group"><label class="form-label">Order Notes (optional)</label>
    <textarea name="notes" class="form-control" rows="2" placeholder="Any special instructions..."></textarea></div>
  <div class="form-group"><label class="form-label">Coupon Code (optional)</label>
    <div class="input-group">
      <input type="text" id="couponCode" class="form-control" placeholder="Enter coupon code">
      <button type="button" class="btn btn-accent" id="applyCoupon">Apply</button>
    </div>
    <input type="hidden" name="coupon_code" id="couponCodeHidden">
  </div>
  <button type="submit" class="btn btn-primary btn-block btn-lg"><i class="fas fa-check-circle"></i> Place Order</button>
  </form>
</div></div>
<div class="cart-total-box">
  <h3 class="mb-2">Order Review</h3>
  <?php foreach($items as $it): $p=$it['sale_price']??$it['price']; ?>
  <div class="total-row"><span><?= e($it['name']) ?> &times;<?= $it['quantity'] ?></span><span><?= money($p*$it['quantity']) ?></span></div>
  <?php endforeach; ?>
  <div class="divider"></div>
  <div class="total-row"><span>Subtotal</span><span data-subtotal><?= money($sub) ?></span></div>
  <div class="total-row"><span>Shipping</span><span data-shipping data-value="<?= $ship ?>"><?= $ship==0?'<span style="color:var(--g)">FREE</span>':money($ship) ?></span></div>
  <div class="total-row" id="discountRow" style="display:none;color:var(--g)"><span>Discount</span><span id="discountAmt">-&#8369;0.00</span></div>
  <div class="total-row grand"><span>Total</span><strong id="grandTotal"><?= money($sub+$ship) ?></strong></div>
</div>
</div>
<style>@media(max-width:768px){div[style*="grid-template-columns:1fr 300px"]{grid-template-columns:1fr!important}}</style>
