<?php
// Load Environment Variables
require_once 'env_loader.php';

// Google Console Credentials
define('GOOGLE_CLIENT_ID', getenv('GOOGLE_CLIENT_ID')); 
define('GOOGLE_CLIENT_SECRET', getenv('GOOGLE_CLIENT_SECRET')); 

// Dynamic Redirect URI based on Host
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];

if ($host === 'bellmountchocolates.in' || $host === 'www.bellmountchocolates.in') {
    define('GOOGLE_REDIRECT_URI', $protocol . '://' . $host . '/google_callback.php');
} else {
    // Localhost or other environments
    define('GOOGLE_REDIRECT_URI', getenv('GOOGLE_REDIRECT_URI')); 
} 

// Google OAuth URL
function getGoogleLoginUrl() {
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
?>
