<?php
$u = currentUser();
$sm = new SettingModel();
$siteName = $sm->get('site_name','AgriCart');
$cartCount = ($u && $u['role']==='buyer') ? (new CartModel())->itemCount($u['id']) : 0;
$notifCount = $u ? (new NotificationModel())->countUnread($u['id']) : 0;
$flash = (new Controller)->getFlash();
$categories = (new CategoryModel())->getActive();
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($title ?? $siteName) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <script>var BASE_URL = "<?= BASE_URL ?>";</script>
</head>
<body>
<nav class="navbar">
  <div class="nav-inner">
    <a href="<?= url() ?>" class="nav-brand"><i class="fas fa-leaf"></i> <?= e($siteName) ?></a>
    <button class="nav-toggle" id="navToggle"><i class="fas fa-bars"></i></button>
    <ul class="nav-links" id="navLinks">
      <li><a href="<?= url() ?>">Home</a></li>
      <li><a href="<?= url('products') ?>">Products</a></li>
      <?php foreach(array_slice($categories,0,4) as $c): ?>
      <li><a href="<?= url('category/'.$c['slug']) ?>"><?= e($c['name']) ?></a></li>
      <?php endforeach; ?>
    </ul>
    <div class="nav-right">
      <?php if($u): ?>
        <?php if($u['role']==='buyer'): ?>
        <a href="<?= url('cart') ?>" class="icon-btn"><i class="fas fa-shopping-cart"></i><span class="cnt" id="cartCount"><?= $cartCount ?></span></a>
        <a href="<?= url('buyer/notifications') ?>" class="icon-btn"><i class="fas fa-bell"></i><?php if($notifCount>0): ?><span class="cnt"><?= $notifCount ?></span><?php endif; ?></a>
        <?php elseif($u['role']==='seller'): ?>
        <a href="<?= url('seller/notifications') ?>" class="icon-btn"><i class="fas fa-bell"></i><?php if($notifCount>0): ?><span class="cnt"><?= $notifCount ?></span><?php endif; ?></a>
        <?php endif; ?>
        <div class="dropdown">
          <button class="icon-btn"><?php if(!empty($u['avatar'])&&$u['avatar']!=='default.png'): ?><img src="<?= uploadUrl($u['avatar'],'avatars') ?>" class="avatar" style="border-radius:50%"><?php else: ?><i class="fas fa-user"></i><?php endif; ?></button>
          <div class="drop-menu">
            <a href="<?= url(dashboardPath()) ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="<?= url($u['role'].'/profile') ?>"><i class="fas fa-user-edit"></i> Profile</a>
            <?php if($u['role']==='buyer'): ?>
            <a href="<?= url('buyer/orders') ?>"><i class="fas fa-box"></i> My Orders</a>
            <a href="<?= url('buyer/wishlist') ?>"><i class="fas fa-heart"></i> Wishlist</a>
            <?php endif; ?>
            <hr><a href="<?= url('auth/logout') ?>"><i class="fas fa-sign-out-alt"></i> Logout</a>
          </div>
        </div>
      <?php else: ?>
        <a href="<?= url('auth/login') ?>" class="btn btn-outline btn-sm">Sign In</a>
        <a href="<?= url('auth/register') ?>" class="btn btn-primary btn-sm">Register</a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<?php if($flash): ?>
<div style="position:fixed;top:80px;right:20px;z-index:5000;max-width:360px">
  <div class="alert alert-<?= $flash['t'] ?>"><i class="fas fa-check-circle"></i> <?= e($flash['m']) ?></div>
</div>
<?php endif; ?>
<div id="overlay" class="overlay"></div>
<div id="loadingScreen"><div class="loader"></div><div class="loader-text">Loading...</div></div>
<?= $content ?>
<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <div class="footer-brand"><i class="fas fa-leaf"></i><span><?= e($siteName) ?></span></div>
        <p style="font-size:.83rem;color:rgba(255,255,255,.52)"><?= e($sm->get('site_tagline','Fresh From Farm To Your Table')) ?></p>
        <div class="social-links">
          <a href="#"><i class="fab fa-facebook-f"></i></a><a href="#"><i class="fab fa-instagram"></i></a><a href="#"><i class="fab fa-twitter"></i></a>
        </div>
      </div>
      <div><h4>Shop</h4><ul>
        <li><a href="<?= url('products') ?>">All Products</a></li>
        <?php foreach(array_slice($categories,0,4) as $c): ?><li><a href="<?= url('category/'.$c['slug']) ?>"><?= e($c['name']) ?></a></li><?php endforeach; ?>
      </ul></div>
      <div><h4>Account</h4><ul>
        <li><a href="<?= url('auth/login') ?>">Sign In</a></li>
        <li><a href="<?= url('auth/register') ?>">Register</a></li>
        <li><a href="<?= url('buyer/orders') ?>">My Orders</a></li>
        <li><a href="<?= url('buyer/wishlist') ?>">Wishlist</a></li>
      </ul></div>
      <div><h4>Contact</h4><ul>
        <li style="font-size:.84rem;margin-bottom:7px"><i class="fas fa-envelope" style="color:var(--g-light);margin-right:6px"></i><?= e($sm->get('contact_email','')) ?></li>
        <li style="font-size:.84rem;margin-bottom:7px"><i class="fas fa-phone" style="color:var(--g-light);margin-right:6px"></i><?= e($sm->get('contact_phone','')) ?></li>
        <li style="font-size:.84rem"><i class="fas fa-map-marker-alt" style="color:var(--g-light);margin-right:6px"></i><?= e($sm->get('address','')) ?></li>
      </ul></div>
    </div>
    <div class="footer-bot">&copy; <?= date('Y') ?> <?= e($siteName) ?>. All rights reserved.</div>
  </div>
</footer>
<script src="<?= BASE_URL ?>/assets/js/app.js"></script>
</body></html>
