<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/env_loader.php';

header('Content-Type: application/json');

function sendEarlyResponseAndContinue(array $response): void {
    if (ob_get_level()) ob_end_clean();
    $json = json_encode($response, JSON_THROW_ON_ERROR);
    ignore_user_abort(true);
    set_time_limit(0);
    ob_start();
    echo $json;
    $size = ob_get_length();
    header("Connection: close");
    header("Content-Encoding: none");
    header("Content-Length: {$size}");
    ob_end_flush();
    @ob_flush();
    flush();
    if (session_id()) session_write_close();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = strip_tags(trim($_POST["name"] ?? ''));
    $email = filter_var(trim($_POST["email"] ?? ''), FILTER_SANITIZE_EMAIL);
    $subject = strip_tags(trim($_POST["subject"] ?? ''));
    $message = trim($_POST["message"] ?? '');

    if (empty($name) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["status" => "error", "message" => "Please fill in all fields correctly."]);
        exit;
    }

    sendEarlyResponseAndContinue(["status" => "success", "message" => "Message sent successfully! We will contact you soon."]);

    $mail = new PHPMailer(true);

    try {
        $mailUsername = (string)(getenv('MAIL_USERNAME') ?: '');
        $mailPassword = (string)(getenv('MAIL_PASSWORD') ?: '');

        $mail->isSMTP();                                            
        $mail->Host       = 'smtp.gmail.com';                     
        $mail->SMTPAuth   = true;                                   
        $mail->Username   = $mailUsername;                     
        $mail->Password   = $mailPassword;                               
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            
        $mail->Port       = 465;                                    

        $mail->setFrom($mailUsername, 'Bell Mount Website');
        $mail->addAddress($mailUsername);     

        $mail->isHTML(true);                                  
        $mail->Subject = "New Contact: " . htmlspecialchars($subject, ENT_QUOTES, 'UTF-8');
        $safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
        $safeEmail = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
        $safeSubject = htmlspecialchars($subject, ENT_QUOTES, 'UTF-8');
        $safeMessage = nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8'));
        
        $mail->Body    = "<h3>New Message from Website</h3>
                          <p><b>Name:</b> {$safeName}</p>
                          <p><b>Email:</b> {$safeEmail}</p>
                          <p><b>Subject:</b> {$safeSubject}</p>
                          <p><b>Message:</b><br>{$safeMessage}</p>";
        
        $mail->send();

        $mail->clearAddresses(); 
        $mail->addAddress($email);
        $mail->Subject = "Thank you for contacting Bell Mount Chocolates";
        $mail->Body    = "<h3>Hello {$safeName},</h3>
                          <p>Thank you for reaching out to Bell Mount Chocolates. We have received your message and will get back to you shortly.</p>
                          <p>Best Regards,<br><b>Bell Mount Chocolates Team</b></p>";
        
        $mail->send();

    } catch (Exception $e) {
        error_log("Mail Error: " . $mail->ErrorInfo);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method."]);
}