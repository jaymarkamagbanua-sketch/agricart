<?php if($suc??null): ?><div class="alert alert-success"><?= e($suc) ?></div><?php endif; ?>
<div class="card" style="max-width:600px"><div class="card-body">
  <h3 class="mb-3">Contact Support</h3>
  <form method="POST">
  <?= csrf() ?>
  <div class="form-group"><label class="form-label">Subject</label>
    <select class="form-control" name="subject">
      <option>Order Issue</option><option>Payment Problem</option>
      <option>Product Quality</option><option>Delivery Problem</option><option>Other</option>
    </select></div>
  <div class="form-group"><label class="form-label">Message</label>
    <textarea name="message" class="form-control" rows="5" placeholder="Describe your issue..." required></textarea></div>
  <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Submit Ticket</button>
  </form>
  <div class="mt-3 p-2" style="background:var(--g-pale);border-radius:var(--r);font-size:.85rem">
    <div><i class="fas fa-envelope" style="color:var(--g)"></i> Email: <?= e((new SettingModel())->get('contact_email','')) ?></div>
    <div class="mt-1"><i class="fas fa-phone" style="color:var(--g)"></i> Phone: <?= e((new SettingModel())->get('contact_phone','')) ?></div>
  </div>
</div></div>
