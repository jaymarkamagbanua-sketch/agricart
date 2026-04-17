<?php
define('BASE_URL', 'https://agricart-test.infinityfreeapp.com');  // Change for production
// define('BASE_PATH', dirname(__DIR__));
define('DB_HOST', 'sql100.infinityfree.com');
define('DB_USER', 'if0_41688817');
define('DB_PASS', 'jtkGyowxsqler');       // Set your password
define('DB_NAME', 'if0_41688817_agricart_test');
define('DB_CHARSET', 'utf8mb4');
define('APP_NAME', 'AgriCart');
define('APP_ENV', 'production'); // change to 'production' on live
define('SESSION_NAME', 'agricart_sess');
define('SESSION_LIFETIME', 7200);
define('MAX_FILE_SIZE', 2 * 1024 * 1024);
define('ALLOWED_IMAGE_TYPES', ['image/jpeg','image/png','image/webp','image/gif']);
define('UPLOAD_PATH', BASE_PATH . '/public/uploads/');
define('ITEMS_PER_PAGE', 12);
if (APP_ENV === 'development') { error_reporting(E_ALL); ini_set('display_errors',1); }
else { error_reporting(0); ini_set('display_errors',0); }
