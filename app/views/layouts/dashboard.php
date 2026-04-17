<?php
$u = currentUser();
$role = $u['role']??'buyer';
$sm = new SettingModel();
$siteName = $sm->get('site_name','AgriCart');
$notifCount = (new NotificationModel())->countUnread($u['id']);
$flash = (new Controller)->getFlash();
$cartCount = $role==='buyer'?(new CartModel())->itemCount($u['id']):0;
$currentUrl = trim($_GET['url']??'','/');

$menus = [
  'admin'=>[
    ['icon'=>'fa-tachometer-alt','lbl'=>'Dashboard','url'=>'admin/dashboard'],
    'sep:Users',
    ['icon'=>'fa-users','lbl'=>'Manage Users','url'=>'admin/users'],
    'sep:Catalog',
    ['icon'=>'fa-box-open','lbl'=>'Products','url'=>'admin/products'],
    ['icon'=>'fa-tags','lbl'=>'Categories','url'=>'admin/categories'],
    'sep:Commerce',
    ['icon'=>'fa-shopping-bag','lbl'=>'Orders','url'=>'admin/orders'],
    ['icon'=>'fa-percent','lbl'=>'Promotions','url'=>'admin/promotions'],
    ['icon'=>'fa-money-check','lbl'=>'Payouts','url'=>'admin/payouts'],
    'sep:System',
    ['icon'=>'fa-chart-bar','lbl'=>'Reports','url'=>'admin/reports'],
    ['icon'=>'fa-cog','lbl'=>'Settings','url'=>'admin/settings'],
    ['icon'=>'fa-sign-out-alt','lbl'=>'Logout','url'=>'auth/logout'],
  ],
  'seller'=>[
    ['icon'=>'fa-tachometer-alt','lbl'=>'Dashboard','url'=>'seller/dashboard'],
    'sep:Store',
    ['icon'=>'fa-box-open','lbl'=>'My Products','url'=>'seller/products'],
    ['icon'=>'fa-shopping-bag','lbl'=>'Orders','url'=>'seller/orders'],
    'sep:Finance',
    ['icon'=>'fa-chart-line','lbl'=>'Reports','url'=>'seller/reports'],
    ['icon'=>'fa-money-check-alt','lbl'=>'Payouts','url'=>'seller/payouts'],
    'sep:Connect',
    ['icon'=>'fa-comment','lbl'=>'Messages','url'=>'seller/messages'],
    ['icon'=>'fa-bell','lbl'=>'Notifications','url'=>'seller/notifications'],
    ['icon'=>'fa-user-edit','lbl'=>'Profile','url'=>'seller/profile'],
    ['icon'=>'fa-sign-out-alt','lbl'=>'Logout','url'=>'auth/logout'],
  ],
  'buyer'=>[
    ['icon'=>'fa-tachometer-alt','lbl'=>'Dashboard','url'=>'buyer/dashboard'],
    'sep:Shopping',
    ['icon'=>'fa-shopping-cart','lbl'=>'My Cart','url'=>'cart'],
    ['icon'=>'fa-shopping-bag','lbl'=>'My Orders','url'=>'buyer/orders'],
    ['icon'=>'fa-heart','lbl'=>'Wishlist','url'=>'buyer/wishlist'],
    'sep:Connect',
    ['icon'=>'fa-comment','lbl'=>'Messages','url'=>'buyer/messages'],
    ['icon'=>'fa-bell','lbl'=>'Notifications','url'=>'buyer/notifications'],
    ['icon'=>'fa-life-ring','lbl'=>'Support','url'=>'buyer/support'],
    ['icon'=>'fa-user-edit','lbl'=>'Profile','url'=>'buyer/profile'],
    ['icon'=>'fa-sign-out-alt','lbl'=>'Logout','url'=>'auth/logout'],
  ],
];
$menu = $menus[$role]??$menus['buyer'];
?><!DOCTYPE html>
<html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($title??'Dashboard') ?> &mdash; <?= e($siteName) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <script>var BASE_URL = "<?= BASE_URL ?>";</script>
</head><body>
<div class="dash-layout">
<aside class="sidebar" id="sidebar">
  <div class="sb-brand">
    <div class="sb-avatar"><?php if(!empty($u['avatar'])&&$u['avatar']!=='default.png'): ?><img src="<?= uploadUrl($u['avatar'],'avatars') ?>"><?php else: ?><i class="fas fa-user"></i><?php endif; ?></div>
    <h3><?= e($u['name']) ?></h3><p><?= ucfirst($role) ?> Account</p>
  </div>
  <ul class="sb-menu">
    <?php foreach($menu as $item):
      if(is_string($item)):
        echo '<li class="sep">'.substr($item,4).'</li>';
      else:
        $act = str_starts_with($currentUrl,$item['url'])?' active':'';
        echo '<li><a href="'.url($item['url']).'" class="'.$act.'"><i class="fas '.$item['icon'].'"></i> '.$item['lbl'].'</a></li>';
      endif;
    endforeach; ?>
  </ul>
</aside>
<main class="dash-main">
  <div class="d-header">
    <div class="d-flex align-c gap-1">
      <button class="mob-toggle" id="mobToggle"><i class="fas fa-bars"></i></button>
      <div><h2><?= e($title??'Dashboard') ?></h2>
        <div style="font-size:.76rem;color:var(--txt-l)"><a href="<?= url() ?>">Home</a> &rsaquo; <?= e($title??'') ?></div>
      </div>
    </div>
    <div class="d-flex align-c gap-1">
      <?php if($role==='buyer'): ?><a href="<?= url('cart') ?>" class="icon-btn"><i class="fas fa-shopping-cart"></i><span class="cnt"><?= $cartCount ?></span></a><?php endif; ?>
      <a href="<?= url() ?>" class="btn btn-outline btn-sm"><i class="fas fa-store"></i> Shop</a>
    </div>
  </div>
  <?php if($flash): ?><div class="alert alert-<?= $flash['t'] ?>"><i class="fas fa-check-circle"></i> <?= e($flash['m']) ?></div><?php endif; ?>
  <?= $content ?>
</main>
</div>
<div id="overlay" class="overlay"></div>
<div id="loadingScreen"><div class="loader"></div><div class="loader-text">Loading...</div></div>
<script src="<?= BASE_URL ?>/assets/js/app.js"></script>
</body></html>
