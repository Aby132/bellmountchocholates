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
    $password = (string)($_POST["password"] ?? '');

    if (empty($email) || empty($password)) {
        echo json_encode(["status" => "error", "message" => "Please enter both email and password."]);
        exit;
    }

    try {
        $stmt = $conn->prepare("SELECT id, full_name, password_hash, role, is_active FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($id, $full_name, $password_hash, $role, $is_active);
            $stmt->fetch();

            if ((int)$is_active === 0) {
                echo json_encode(["status" => "error", "message" => "This account has been deactivated. Please contact support."]);
                exit;
            }

            if (password_verify($password, (string)$password_hash)) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $id;
                $_SESSION['user_name'] = $full_name;
                $_SESSION['role'] = $role;
                
                if ($role === 'admin') {
                    echo json_encode(["status" => "success", "message" => "Admin Login successful!", "redirect" => "admin/dashboard.php"]);
                } else {
                    $redirect = !empty($_POST['redirect']) ? $_POST['redirect'] : "index.php";
                    echo json_encode(["status" => "success", "message" => "Login successful!", "redirect" => $redirect]);
                }
            } else {
                echo json_encode(["status" => "error", "message" => "Invalid password."]);
            }
        } else {
            echo json_encode(["status" => "error", "message" => "No account found with this email."]);
        }

        $stmt->close();
        $conn->close();
    } catch (mysqli_sql_exception $e) {
        echo json_encode(["status" => "error", "message" => "Database error occurred."]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method."]);
}