<?php
session_start();
ob_start(); // Start output buffering
require 'db_connection.php';
ob_clean(); // Discard any output from included files

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $password = $_POST["password"];

    if (empty($email) || empty($password)) {
        echo json_encode(["status" => "error", "message" => "Please enter both email and password."]);
        exit;
    }

    $stmt = $conn->prepare("SELECT id, full_name, password_hash, role, is_active FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $full_name, $password_hash, $role, $is_active);
        $stmt->fetch();

        if ($is_active == 0) {
            echo json_encode(["status" => "error", "message" => "This account has been deactivated. Please contact support."]);
            exit;
        }

        if (password_verify($password, $password_hash)) {
            // Password Correct
            session_regenerate_id(true); // Prevent Session Fixation
            $_SESSION['user_id'] = $id;
            $_SESSION['user_name'] = $full_name;
            $_SESSION['role'] = $role; // Store role
            
            if ($role === 'admin') {
               echo json_encode(["status" => "success", "message" => "Admin Login successful!", "redirect" => "admin/dashboard.php"]);
            } else {
               $redirect = isset($_POST['redirect']) && !empty($_POST['redirect']) ? $_POST['redirect'] : "index.php";
               echo json_encode(["status" => "success", "message" => "Login successful!", "redirect" => $redirect]);
            }
        } else {
            // Password Incorrect
            echo json_encode(["status" => "error", "message" => "Invalid password."]);
        }
    } else {
        // User not found
        echo json_encode(["status" => "error", "message" => "No account found with this email."]);
    }

    $stmt->close();
    $conn->close();

} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method."]);
}
?>
