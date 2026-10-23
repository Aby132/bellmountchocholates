<?php
// Load Environment Variables
require_once __DIR__ . '/env_loader.php';

// Google Console Credentials
define('GOOGLE_CLIENT_ID', (string)(getenv('GOOGLE_CLIENT_ID') ?: '')); 
define('GOOGLE_CLIENT_SECRET', (string)(getenv('GOOGLE_CLIENT_SECRET') ?: '')); 

// Dynamic Redirect URI based on Host
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https" : "http";
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';

if ($host === 'bellmountchocolates.in' || $host === 'www.bellmountchocolates.in') {
    define('GOOGLE_REDIRECT_URI', $protocol . '://' . $host . '/google_callback.php');
} else {
    define('GOOGLE_REDIRECT_URI', (string)(getenv('GOOGLE_REDIRECT_URI') ?: 'http://localhost/bellmount/google_callback.php')); 
} 

// Google OAuth URL
function getGoogleLoginUrl(): string {
    $params = [
        'response_type' => 'code',
        'client_id' => GOOGLE_CLIENT_ID,
        'redirect_uri' => GOOGLE_REDIRECT_URI,
        'scope' => 'https://www.googleapis.com/auth/userinfo.email https://www.googleapis.com/auth/userinfo.profile',
        'access_type' => 'online',
        'prompt' => 'select_account'
    ];
    return 'https://accounts.google.com/o/oauth2/auth?' . http_build_query($params);
}