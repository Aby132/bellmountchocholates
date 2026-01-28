<?php
session_start();
ob_start();
require 'db_connection.php';
ob_clean();

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $otp_input = isset($_POST['otp']) ? trim($_POST['otp']) : '';
    $new_password = isset($_POST['new_password']) ? $_POST['new_password'] : '';

    // Validate Input
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["status" => "error", "message" => "Invalid email address."]);
        exit;
    }
    
    // Check OTP
    if (!isset($_SESSION['otp']) || !isset($_SESSION['otp_email'])) {
        echo json_encode(['status' => 'error', 'message' => 'OTP expired or not requested.']);
        exit;
    }
    
    if ($_SESSION['otp_email'] !== $email) {
         echo json_encode(['status' => 'error', 'message' => 'Email does not match OTP request.']);
         exit;
    }

    if ($otp_input != $_SESSION['otp']) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid OTP.']);
        exit;
    }
    
    // Validate Password
    if (strlen($new_password) < 6) {
         echo json_encode(['status' => 'error', 'message' => 'Password must be at least 6 characters.']);
         exit;
    }

    // Update Password
    $password_hash = password_hash($new_password, PASSWORD_BCRYPT);
    
    $stmt = $conn->prepare("UPDATE users SET password_hash = ? WHERE email = ?");
    $stmt->bind_param("ss", $password_hash, $email);
    
    if ($stmt->execute()) {
        // Clear OTP
        unset($_SESSION['otp']);
        unset($_SESSION['otp_email']);
        unset($_SESSION['otp_time']);
        
        echo json_encode(["status" => "success", "message" => "Password reset successfully! Please sign in."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Database error."]);
    }
    $stmt->close();

} else {
    echo json_encode(["status" => "error", "message" => "Invalid request."]);
}
?>
