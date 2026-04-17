<?php if($err??null): ?><div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= e($err) ?></div><?php endif; ?>
<form method="POST" class="loading-form">
<?= csrf() ?>
<div class="form-group"><label class="form-label">Full Name</label>
  <input type="text" name="name" class="form-control" required placeholder="Juan Dela Cruz" value="<?= e($_POST['name']??'') ?>"></div>
<div class="form-group"><label class="form-label">Email Address</label>
  <input type="email" name="email" class="form-control" required placeholder="juan@email.com" value="<?= e($_POST['email']??'') ?>"></div>
<div class="form-row">
  <div class="form-group"><label class="form-label">Password</label>
    <input type="password" name="password" class="form-control" required placeholder="Min 6 chars"></div>
  <div class="form-group"><label class="form-label">Confirm Password</label>
    <input type="password" name="confirm_password" class="form-control" required placeholder="Repeat password"></div>
</div>
<div class="form-group"><label class="form-label">I am a...</label>
  <select name="role" class="form-control">
    <option value="buyer">Buyer - I want to shop</option>
    <option value="seller">Seller - I want to sell</option>
  </select></div>
<button type="submit" class="btn btn-primary btn-block btn-lg">Create Account</button>
</form>
<p class="text-center mt-2" style="font-size:.88rem">Already have an account? <a href="<?= url('auth/login') ?>"><strong>Sign in</strong></a></p>
