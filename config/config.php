<?php
// Application Settings
define('APP_NAME',    'Hanscube IMS');
define('APP_VERSION', '1.0.0');

// Change this to match your XAMPP setup folder name
// e.g. if folder is at htdocs/hanscube_ims → APP_URL = http://localhost/hanscube_ims/public
define('APP_URL',  'http://localhost/hanscube_ims/public');
define('APP_ROOT', dirname(__DIR__));          // one level up from /config

//AES-256 Encryption Key
// 32 bytes (256-bit) key used for AES-256-CBC encryption of sensitive DB fields
// IMPORTANT: In production, move this to an environment variable, never commit to git
define('ENCRYPTION_KEY', 'HanscubeIMS_AES256_SecretKey@2026');   // exactly 32 chars
define('ENCRYPTION_CIPHER', 'AES-256-CBC');

// Session hardening
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0);          // set to 1 when on HTTPS / AWS
ini_set('session.gc_maxlifetime', 3600);       // 1 hour

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

//Error reporting (disable on production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

//Timezone
date_default_timezone_set('Africa/Dar_es_Salaam');
