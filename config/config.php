<?php
// Load environment variables if .env file exists
if (file_exists(__DIR__ . '/../.env')) {
    $env = parse_ini_file(__DIR__ . '/../.env');
    foreach ($env as $key => $value) {
        putenv("$key=$value");
    }
}

// Use environment variables with fallbacks for development
define('BASE_URL', getenv('BASE_URL') ?: 'http://localhost');
define('BASE_PATH', dirname(__DIR__));
define('DB_HOST', getenv('DB_HOST') ?: 'sql12.freesqldatabase.com');
define('DB_USER', getenv('DB_USER') ?: 'sql12823554');
define('DB_PASS', getenv('DB_PASS') ?: 'zMFRdJlG1R');
define('DB_NAME', getenv('DB_NAME') ?: 'sql12823554');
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
