<?php
session_start();
require_once 'google_config.php';

// Redirect to Google
header('Location: ' . getGoogleLoginUrl());
exit;
?>
