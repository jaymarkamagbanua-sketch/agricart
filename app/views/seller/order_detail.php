<div class="dash-header">
  <h2 style="font-size:1.2rem">Order #<?= e($order['order_number']) ?></h2>
</div>
<div style="display:grid;grid-template-columns:1fr 280px;gap:20px">
  <div class="card card-body">
    <h3 style="font-size:1rem;margin-bottom:14px">Items</h3>
    <?php foreach(($order['items'] ?? []) as $item): ?>
    <div style="display:flex;gap:12px;padding:10px 0;border-bottom:1px solid var(--border)">
      <img src="<?= !empty($item['product_image']) && $item['product_image'] !== 'no-image.png' ? uploadUrl($item['product_image'],'products') : url('assets/images/no-image.png') ?>" style="width:52px;height:52px;object-fit:cover;border-radius:8px">
      <div style="flex:1"><div style="font-weight:700"><?= e($item['product_name'] ?? $item['pname'] ?? 'Product') ?></div><div style="font-size:.82rem;color:var(--text-light)"><?= money($item['price']) ?> × <?= $item['quantity'] ?></div></div>
      <div style="font-weight:700"><?= money($item['subtotal']) ?></div>
    </div>
    <?php endforeach; ?>
    <div class="mt-2"><strong>Total: <?= money($order['total_amount']) ?></strong></div>
  </div>
  <div class="card card-body">
    <h3 style="font-size:1rem;margin-bottom:12px">Details</h3>
    <p style="font-size:.88rem"><strong>Status:</strong> <?= statusBadge($order['status']) ?></p>
    <p style="font-size:.88rem;margin-top:8px"><strong>Buyer:</strong> <?= e($order['buyer_name']) ?></p>
    <p style="font-size:.88rem;margin-top:8px"><strong>Payment:</strong> <?= ucfirst(str_replace('_',' ',$order['payment_method'])) ?></p>
    <p style="font-size:.88rem;margin-top:8px"><strong>Shipping Address:</strong><br><?= nl2br(e($order['shipping_address'])) ?></p>
    <?php if($order['tracking_number']): ?><p style="font-size:.88rem;margin-top:8px"><strong>Tracking:</strong> <?= e($order['tracking_number']) ?></p><?php endif; ?>
  </div>
</div>