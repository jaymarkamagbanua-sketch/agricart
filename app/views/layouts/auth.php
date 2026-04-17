<?php
$sm = new SettingModel(); $siteName = $sm->get('site_name','AgriCart');
?><!DOCTYPE html>
<html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($title??'Auth') ?> &mdash; <?= e($siteName) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <script>var BASE_URL = "<?= BASE_URL ?>";</script>
</head><body>
<div class="auth-wrap">
  <div class="auth-card">
    <div class="auth-logo"><i class="fas fa-leaf"></i><h2><?= e($siteName) ?></h2><p><?= e($sm->get('site_tagline','')) ?></p></div>
    <?= $content ?>
    <p class="text-center mt-3" style="font-size:.84rem"><a href="<?= url() ?>"><i class="fas fa-arrow-left"></i> Back to Home</a></p>
  </div>
</div>
<script src="<?= BASE_URL ?>/assets/js/app.js"></script>
</body></html>
