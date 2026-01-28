<?php
session_start();
ob_start();
require 'db_connection.php';
ob_clean();

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = strip_tags(trim($_POST["fullname"]));
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];
    $otp = trim($_POST["otp"]);

    // 1. Validate Inputs
    if (empty($fullname) || empty($email) || empty($password) || empty($otp)) {
        echo json_encode(["status" => "error", "message" => "All fields are required."]);
        exit;
    }

    if ($password !== $confirm_password) {
        echo json_encode(["status" => "error", "message" => "Passwords do not match."]);
        exit;
    }

    // 2. Validate OTP
    if (!isset($_SESSION['otp']) || !isset($_SESSION['otp_email'])) {
         echo json_encode(["status" => "error", "message" => "OTP session expired. Please request a new one."]);
         exit;
    }

    if ($email !== $_SESSION['otp_email']) {
         echo json_encode(["status" => "error", "message" => "Email mismatch. Please request OTP again."]);
         exit;
    }

    if ($otp != $_SESSION['otp']) {
        echo json_encode(["status" => "error", "message" => "Invalid OTP code."]);
        exit;
    }

    // 3. Check for Existing User
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo json_encode(["status" => "error", "message" => "Email already registered."]);
        exit;
    }
    $stmt->close();

    // 4. Create User
    $password_hash = password_hash($password, PASSWORD_BCRYPT);
    $insert_stmt = $conn->prepare("INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)");
    $insert_stmt->bind_param("sss", $fullname, $email, $password_hash);

    if ($insert_stmt->execute()) {
        // Clear OTP
        unset($_SESSION['otp']);
        unset($_SESSION['otp_email']);
        
        echo json_encode(["status" => "success", "message" => "Account created successfully! Redirecting..."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Registration failed: " . $conn->error]);
    }

    $insert_stmt->close();
    $conn->close();

} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method."]);
}
?>
