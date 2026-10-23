<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
ob_start();
require __DIR__ . '/db_connection.php';
ob_clean();

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Not logged in']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $user_id = (int)$_SESSION['user_id'];
    $otp_input = trim($_POST['otp'] ?? '');
    
    if (!isset($_SESSION['otp']) || !isset($_SESSION['otp_email'])) {
        echo json_encode(['status' => 'error', 'message' => 'OTP expired or not requested.']);
        exit;
    }
    
    if ((string)$otp_input !== (string)$_SESSION['otp']) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid OTP.']);
        exit;
    }
    
    try {
        if ($action === 'change_password') {
            $new_password = (string)($_POST['new_password'] ?? '');
            if (strlen($new_password) < 6) {
                 echo json_encode(['status' => 'error', 'message' => 'Password must be at least 6 characters']);
                 exit;
            }
            
            $password_hash = password_hash($new_password, PASSWORD_BCRYPT);
            
            $stmt = $conn->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
            $stmt->bind_param("si", $password_hash, $user_id);
            
            if ($stmt->execute()) {
                 unset($_SESSION['otp'], $_SESSION['otp_email'], $_SESSION['otp_time']);
                 echo json_encode(['status' => 'success', 'message' => 'Password updated successfully!']);
            } else {
                 echo json_encode(['status' => 'error', 'message' => 'Database error']);
            }
            $stmt->close();
            
        } elseif ($action === 'deactivate_account') { 
            $stmt = $conn->prepare("UPDATE users SET is_active = 0 WHERE id = ?");
            $stmt->bind_param("i", $user_id);
            
            if ($stmt->execute()) {
                 session_unset();
                 session_destroy();
                 echo json_encode(['status' => 'success', 'message' => 'Account deactivated. You have been logged out.', 'redirect' => 'index.php']);
            } else {
                 echo json_encode(['status' => 'error', 'message' => 'Database error']);
            }
            $stmt->close();
            
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
        }
    } catch (mysqli_sql_exception $e) {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
    }

} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
}