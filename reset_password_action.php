<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
ob_start();
require __DIR__ . '/db_connection.php';
ob_clean();

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = filter_var(trim($_POST["email"] ?? ''), FILTER_SANITIZE_EMAIL);
    $otp_input = trim($_POST['otp'] ?? '');
    $new_password = (string)($_POST['new_password'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["status" => "error", "message" => "Invalid email address."]);
        exit;
    }
    
    if (!isset($_SESSION['otp']) || !isset($_SESSION['otp_email'])) {
        echo json_encode(['status' => 'error', 'message' => 'OTP expired or not requested.']);
        exit;
    }
    
    if ($_SESSION['otp_email'] !== $email) {
        echo json_encode(['status' => 'error', 'message' => 'Email does not match OTP request.']);
        exit;
    }

    if ((string)$otp_input !== (string)$_SESSION['otp']) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid OTP.']);
        exit;
    }
    
    if (strlen($new_password) < 6) {
        echo json_encode(['status' => 'error', 'message' => 'Password must be at least 6 characters.']);
        exit;
    }

    try {
        $password_hash = password_hash($new_password, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("UPDATE users SET password_hash = ? WHERE email = ?");
        $stmt->bind_param("ss", $password_hash, $email);
        
        if ($stmt->execute()) {
            unset($_SESSION['otp'], $_SESSION['otp_email'], $_SESSION['otp_time']);
            echo json_encode(["status" => "success", "message" => "Password reset successfully! Please sign in."]);
        } else {
            echo json_encode(["status" => "error", "message" => "Database error."]);
        }
        $stmt->close();
    } catch (mysqli_sql_exception $e) {
        echo json_encode(["status" => "error", "message" => "Database error: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request."]);
}