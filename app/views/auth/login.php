<?php if($err??null): ?><div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= e($err) ?></div><?php endif; ?>
<form method="POST" class="loading-form">
<?= csrf() ?>
<div class="form-group"><label class="form-label">Email Address</label>
  <input type="email" name="email" class="form-control" required placeholder="your@email.com" value="<?= e($_POST['email']??'') ?>"></div>
<div class="form-group"><label class="form-label">Password</label>
  <input type="password" name="password" class="form-control" required placeholder="Your password"></div>
<button type="submit" class="btn btn-primary btn-block btn-lg">Sign In</button>
</form>
<p class="text-center mt-2" style="font-size:.88rem">No account? <a href="<?= url('auth/register') ?>"><strong>Register here</strong></a></p>
<p class="text-center" style="font-size:.78rem;color:var(--txt-l);margin-top:12px">Demo — Admin: admin@agricart.com | Seller: seller@agricart.com | Buyer: buyer@agricart.com <br>Password: <strong>password</strong></p>
