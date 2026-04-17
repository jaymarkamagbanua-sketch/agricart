<div class="dash-header"></div>
<div style="display:grid;grid-template-columns:1fr 320px;gap:20px;align-items:start">
  <div>
    <?php if($payouts): ?>
    <div class="table-wrap">
    <table>
    <thead><tr><th>Date</th><th>Amount</th><th>Method</th><th>Status</th></tr></thead>
    <tbody>
    <?php foreach($payouts as $p): ?>
    <tr>
      <td><?= date('M j, Y', strtotime($p['created_at'])) ?></td>
      <td><?= money($p['amount']) ?></td>
      <td><?= ucfirst(str_replace('_',' ',$p['method'])) ?></td>
      <td><?= statusBadge($p['status']) ?></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
    </table>
    </div>
    <?php else: ?>
    <div class="empty-state"><i class="fas fa-wallet"></i><h4>No payout requests yet</h4></div>
    <?php endif; ?>
  </div>
  <div class="card card-body">
    <h3 style="font-size:1rem;margin-bottom:4px">Request Payout</h3>
    <p style="font-size:.82rem;color:var(--text-light);margin-bottom:14px">Available: <strong><?= money($available) ?></strong></p>
    <form method="POST">
      <?= csrf() ?>
      <div class="form-group"><label class="form-label">Amount (₱)</label><input type="number" name="amount" class="form-control" step="0.01" min="100" required placeholder="Minimum ₱100"></div>
      <div class="form-group"><label class="form-label">Method</label>
        <select name="method" class="form-control">
          <option value="gcash">GCash</option><option value="bank_transfer">Bank Transfer</option><option value="paypal">PayPal</option>
        </select>
      </div>
      <div class="form-group"><label class="form-label">Account Details</label><input type="text" name="account_details" class="form-control" required placeholder="GCash number / Account name & number"></div>
      <button class="btn btn-primary btn-block"><i class="fas fa-paper-plane"></i> Request Payout</button>
    </form>
  </div>
</div>