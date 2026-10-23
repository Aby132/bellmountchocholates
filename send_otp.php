<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/env_loader.php'; // Required to load MAIL_USERNAME & MAIL_PASSWORD
ob_start();
require __DIR__ . '/db_connection.php';
ob_clean();

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = filter_var(trim($_POST["email"] ?? ''), FILTER_SANITIZE_EMAIL);
    $type = $_POST['type'] ?? 'signup';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["status" => "error", "message" => "Invalid email address."]);
        exit;
    }

    try {
        $check_stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check_stmt->bind_param("s", $email);
        $check_stmt->execute();
        $check_stmt->store_result();
        $email_exists = $check_stmt->num_rows > 0;
        $check_stmt->close();

        if ($type === 'signup') {
            if ($email_exists) {
                echo json_encode(["status" => "error", "message" => "Email already registered. Please Sign In."]);
                exit;
            }
        } else if ($type === 'verify') {
            if (!isset($_SESSION['user_id'])) {
                echo json_encode(["status" => "error", "message" => "Please login first."]);
                exit;
            }
            
            $u_stmt = $conn->prepare("SELECT email FROM users WHERE id = ?");
            $u_stmt->bind_param("i", $_SESSION['user_id']);
            $u_stmt->execute();
            $res = $u_stmt->get_result();
            $row = $res->fetch_assoc();
            $u_stmt->close();
            
            if (!$row || $email !== ($row['email'] ?? '')) {
                echo json_encode(["status" => "error", "message" => "Email does not match your account."]);
                exit;
            }
        } else if ($type === 'forgot') {
            if (!$email_exists) {
                echo json_encode(["status" => "error", "message" => "No account found with this email."]);
                exit;
            }
        }

        if (isset($_SESSION['otp_time']) && (time() - $_SESSION['otp_time'] < 60)) {
            $remaining = 60 - (time() - $_SESSION['otp_time']);
            echo json_encode(["status" => "error", "message" => "Please wait $remaining seconds before resending OTP."]);
            exit;
        }

        $otp = random_int(100000, 999999);
        $_SESSION['otp'] = $otp;
        $_SESSION['otp_email'] = $email;
        $_SESSION['otp_time'] = time();

        $mail = new PHPMailer(true);

        try {
            $mailUsername = (string)(getenv('MAIL_USERNAME') ?: '');
            $mailPassword = (string)(getenv('MAIL_PASSWORD') ?: '');

            if (empty($mailUsername)) {
                echo json_encode(["status" => "error", "message" => "Mail configuration missing. Check MAIL_USERNAME in .env."]);
                exit;
            }

            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = $mailUsername;
            $mail->Password   = $mailPassword;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = 465;

            $mail->setFrom($mailUsername, 'Bell Mount Chocolates');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $subject = ($type === 'verify') ? "Security Verification Code" : "Your Verification Code";
            $mail->Subject = "$subject - Bell Mount Chocolates";
            $mail->Body    = "<div style='font-family: Arial, sans-serif; padding: 20px; background-color: #f4f4f4;'>
                                <div style='max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 20px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);'>
                                    <h2 style='color: #D4AF37; text-align: center;'>Bell Mount Chocolates</h2>
                                    <p>Hello,</p>
                                    <p>Use the code below to verify your action.</p>
                                    <h1 style='text-align: center; color: #333; letter-spacing: 5px; background: #eee; padding: 10px; border-radius: 5px;'>$otp</h1>
                                    <p>This code is valid for 10 minutes.</p>
                                    <p>If you did not request this code, please ignore this email.</p>
                                </div>
                              </div>";

            $mail->send();
            echo json_encode(["status" => "success", "message" => "OTP sent to your email."]);

        } catch (Exception $e) {
            echo json_encode(["status" => "error", "message" => "Failed to send OTP. Mailer Error: {$mail->ErrorInfo}"]);
        }
    } catch (mysqli_sql_exception $e) {
        echo json_encode(["status" => "error", "message" => "Database error occurred."]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request."]);
}