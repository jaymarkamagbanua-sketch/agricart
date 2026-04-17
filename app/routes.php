<?php
$router->get('',               [HomeController::class, 'index']);
$router->get('products',       [ProductController::class, 'index']);
$router->get('products/{slug}',[ProductController::class, 'show']);
$router->get('category/{slug}',[ProductController::class, 'byCategory']);

$router->any('auth/login',     [AuthController::class, 'login']);
$router->any('auth/register',  [AuthController::class, 'register']);
$router->get('auth/logout',    [AuthController::class, 'logout']);

$router->get('cart',               [CartController::class, 'index']);
$router->post('cart/add',          [CartController::class, 'add']);
$router->post('cart/update',       [CartController::class, 'update']);
$router->post('cart/remove',       [CartController::class, 'remove']);
$router->any('cart/checkout',      [CartController::class, 'checkout']);
$router->post('cart/coupon',       [CartController::class, 'applyCoupon']);

$router->get('buyer/dashboard',         [BuyerController::class, 'dashboard']);
$router->get('buyer/orders',            [BuyerController::class, 'orders']);
$router->get('buyer/orders/{id}',       [BuyerController::class, 'orderDetail']);
$router->get('buyer/wishlist',          [BuyerController::class, 'wishlist']);
$router->post('buyer/wishlist/toggle',  [BuyerController::class, 'toggleWishlist']);
$router->any('buyer/profile',           [BuyerController::class, 'profile']);
$router->get('buyer/notifications',     [BuyerController::class, 'notifications']);
$router->any('buyer/support',           [BuyerController::class, 'support']);
$router->get('buyer/messages',          [BuyerController::class, 'messages']);
$router->post('buyer/messages/send',    [BuyerController::class, 'sendMessage']);

$router->get('seller/dashboard',              [SellerController::class, 'dashboard']);
$router->get('seller/products',               [SellerController::class, 'products']);
$router->any('seller/products/add',           [SellerController::class, 'addProduct']);
$router->any('seller/products/edit/{id}',     [SellerController::class, 'editProduct']);
$router->post('seller/products/delete',       [SellerController::class, 'deleteProduct']);
$router->get('seller/orders',                 [SellerController::class, 'orders']);
$router->any('seller/orders/{id}',            [SellerController::class, 'orderDetail']);
$router->get('seller/reports',                [SellerController::class, 'reports']);
$router->get('seller/promotions',             [SellerController::class, 'promotions']);
$router->any('seller/payouts',                [SellerController::class, 'payouts']);
$router->get('seller/messages',               [SellerController::class, 'messages']);
$router->post('seller/messages/send',         [SellerController::class, 'sendMessage']);
$router->any('seller/profile',                [SellerController::class, 'profile']);
$router->get('seller/notifications',          [SellerController::class, 'notifications']);

$router->get('admin/dashboard',               [AdminController::class, 'dashboard']);
$router->get('admin/users',                   [AdminController::class, 'users']);
$router->any('admin/users/add',               [AdminController::class, 'addUser']);
$router->any('admin/users/edit/{id}',         [AdminController::class, 'editUser']);
$router->post('admin/users/delete',           [AdminController::class, 'deleteUser']);
$router->get('admin/products',                [AdminController::class, 'products']);
$router->post('admin/products/approve',       [AdminController::class, 'approveProduct']);
$router->post('admin/products/delete',        [AdminController::class, 'deleteProduct']);
$router->get('admin/categories',              [AdminController::class, 'categories']);
$router->any('admin/categories/add',          [AdminController::class, 'addCategory']);
$router->any('admin/categories/edit/{id}',    [AdminController::class, 'editCategory']);
$router->post('admin/categories/delete',      [AdminController::class, 'deleteCategory']);
$router->get('admin/orders',                  [AdminController::class, 'orders']);
$router->any('admin/orders/{id}',             [AdminController::class, 'orderDetail']);
$router->get('admin/promotions',              [AdminController::class, 'promotions']);
$router->any('admin/promotions/add',          [AdminController::class, 'addPromotion']);
$router->post('admin/promotions/delete',      [AdminController::class, 'deletePromotion']);
$router->get('admin/payouts',                 [AdminController::class, 'payouts']);
$router->post('admin/payouts/process',        [AdminController::class, 'processPayout']);
$router->any('admin/settings',                [AdminController::class, 'settings']);
$router->get('admin/reports',                 [AdminController::class, 'reports']);
$router->get('admin/reports/pdf',             [AdminController::class, 'reportsPdf']);
