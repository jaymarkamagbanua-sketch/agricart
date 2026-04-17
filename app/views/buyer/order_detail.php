<div style="display:grid;grid-template-columns:1fr 320px;gap:24px;align-items:start">
<div>
  <div class="card mb-2"><div class="card-body">
    <h3 class="mb-2">Order Items</h3>
    <?php if(empty($order['items'])): ?>
    <div style="text-align:center;padding:20px;color:var(--txt-l)">
      <i class="fas fa-box-open" style="font-size:2rem;margin-bottom:10px;display:block"></i>
      <p>No items found for this order</p>
    </div>
    <?php else: ?>
    <?php foreach($order['items'] as $item): ?>
    <div class="cart-item">
      <?php if(!empty($item['pimage'])&&$item['pimage']!=='no-image.png'): ?>
      <img src="<?= uploadUrl($item['pimage']) ?>" alt="">
      <?php else: ?><div style="width:72px;height:72px;background:var(--g-pale);border-radius:var(--r);display:flex;align-items:center;justify-content:center"><i class="fas fa-image" style="color:var(--txt-l)"></i></div><?php endif; ?>
      <div class="cart-item-info">
        <div style="font-weight:700"><?= e($item['pname']) ?></div>
        <div style="font-size:.82rem;color:var(--txt-l)">Qty: <?= $item['quantity'] ?> &times; <?= money($item['price']) ?></div>
      </div>
      <div style="font-weight:800"><?= money($item['subtotal']) ?></div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
  </div></div>
  <?php if($order['tracking_number']): ?>
  <div class="alert alert-info"><i class="fas fa-truck"></i> Tracking: <strong><?= e($order['tracking_number']) ?></strong></div>
  <?php endif; ?>
</div>
<div>
  <div class="card mb-2"><div class="card-body">
    <h3 class="mb-2">Order Summary</h3>
    <div class="total-row"><span>Order #</span><strong><?= e($order['order_number']) ?></strong></div>
    <div class="total-row"><span>Date</span><span><?= date('M j, Y',strtotime($order['created_at'])) ?></span></div>
    <div class="total-row"><span>Status</span><?= statusBadge($order['status']) ?></div>
    <div class="total-row"><span>Payment</span><?= statusBadge($order['payment_status']) ?></div>
    <div class="total-row"><span>Method</span><?= ucfirst($order['payment_method']) ?></div>
    <div class="total-row"><span>Subtotal</span><?= money($order['total_amount']-$order['shipping_fee']+$order['discount_amount']) ?></div>
    <div class="total-row"><span>Shipping</span><?= money($order['shipping_fee']) ?></div>
    <?php if($order['discount_amount']>0): ?><div class="total-row" style="color:var(--g)"><span>Discount</span>-<?= money($order['discount_amount']) ?></div><?php endif; ?>
    <div class="total-row grand"><span>Total</span><strong><?= money($order['total_amount']) ?></strong></div>
  </div></div>
  <div class="card"><div class="card-body"><h4 class="mb-1">Shipping Address</h4><p style="font-size:.88rem"><?= nl2br(e($order['shipping_address'])) ?></p></div></div>
</div>
</div>
<style>@media(max-width:768px){div[style*="grid-template-columns:1fr 320px"]{grid-template-columns:1fr!important}}</style>
