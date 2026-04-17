<div class="dash-header">
  <div><h2 style="font-size:1.2rem">Order: <?= e($order['order_number']) ?></h2></div>
  <?= statusBadge($order['status']) ?>
</div>
<div style="display:grid;grid-template-columns:1fr 300px;gap:20px">
  <div>
    <div class="card card-body mb-3">
      <h3 style="font-size:1rem;margin-bottom:14px">Items</h3>
      <?php foreach(($order['items'] ?? []) as $item): ?>
      <div style="display:flex;gap:12px;padding:10px 0;border-bottom:1px solid var(--border)">
        <img src="<?= !empty($item['product_image']) && $item['product_image'] !== 'no-image.png' ? uploadUrl($item['product_image'],'products') : url('assets/images/no-image.png') ?>" style="width:52px;height:52px;object-fit:cover;border-radius:8px">
        <div style="flex:1"><div style="font-weight:700"><?= e($item['product_name'] ?? $item['pname'] ?? 'Product') ?></div><div style="font-size:.82rem;color:var(--text-light)"><?= money($item['price']) ?> × <?= $item['quantity'] ?></div></div>
        <div style="font-weight:700"><?= money($item['subtotal']) ?></div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="card card-body">
      <h3 style="font-size:1rem;margin-bottom:14px">Update Order Status</h3>
      <form method="POST">
        <?= csrf() ?>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
              <?php foreach(['pending','confirmed','processing','shipped','delivered','cancelled','refunded'] as $s): ?>
              <option value="<?= $s ?>" <?= $order['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Tracking Number</label>
            <input type="text" name="tracking_number" class="form-control" value="<?= e($order['tracking_number'] ?? '') ?>" placeholder="Optional">
          </div>
        </div>
        <button class="btn btn-primary"><i class="fas fa-save"></i> Update Status</button>
      </form>
    </div>
  </div>
  <div>
    <div class="cart-total-box mb-3">
      <h3 style="font-size:1rem;margin-bottom:12px">Summary</h3>
      <div class="cart-total-row"><span>Subtotal</span><span><?= money($order['total_amount'] - $order['shipping_fee'] + $order['discount_amount']) ?></span></div>
      <div class="cart-total-row"><span>Shipping</span><span><?= money($order['shipping_fee']) ?></span></div>
      <?php if($order['discount_amount']>0): ?><div class="cart-total-row"><span>Discount</span><span>-<?= money($order['discount_amount']) ?></span></div><?php endif; ?>
      <div class="cart-total-row"><span>Total</span><span><?= money($order['total_amount']) ?></span></div>
    </div>
    <div class="card card-body">
      <h4 style="font-size:.9rem;margin-bottom:8px">Buyer Info</h4>
      <p style="font-size:.86rem"><strong><?= e($order['buyer_name']) ?></strong></p>
      <p style="font-size:.84rem;color:var(--text-gray)"><?= e($order['buyer_email']) ?></p>
      <p style="font-size:.84rem;color:var(--text-gray)"><?= e($order['buyer_phone'] ?? '') ?></p>
      <hr class="divider">
      <h4 style="font-size:.9rem;margin-bottom:6px">Shipping Address</h4>
      <p style="font-size:.84rem"><?= nl2br(e($order['shipping_address'])) ?></p>
      <p style="font-size:.84rem;margin-top:6px"><strong>Payment:</strong> <?= ucfirst(str_replace('_',' ',$order['payment_method'])) ?></p>
    </div>
  </div>
</div>