<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load Composer's autoloader
require 'vendor/autoload.php';
require_once 'env_loader.php';

header('Content-Type: application/json');

// --- Helper function to send response and close connection immediately ---
function sendEarlyResponseAndContinue($response) {
    // Clear output buffer
    if (ob_get_level()) ob_end_clean();
    
    // Encode JSON
    $json = json_encode($response);
    
    // Ignore user aborts and allow script to run after connection closes
    ignore_user_abort(true);
    set_time_limit(0);
    
    // Start buffering
    ob_start();
    echo $json;
    $size = ob_get_length();
    
    // Send headers to tell browser we are done
    header("Connection: close");
    header("Content-Encoding: none");
    header("Content-Length: {$size}");
    
    // Flush content
    ob_end_flush();
    @ob_flush();
    flush();
    
    // Close session if open
    if (session_id()) session_write_close();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = strip_tags(trim($_POST["name"]));
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $subject = strip_tags(trim($_POST["subject"]));
    $message = trim($_POST["message"]);

    if (empty($name) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["status" => "error", "message" => "Please fill in all fields correctly."]);
        exit;
    }

    // 1. FAST RESPONSE: Tell the user "Success" immediately!
    sendEarlyResponseAndContinue(["status" => "success", "message" => "Message sent successfully! We will contact you soon."]);

    // 2. SLOW TASK: Send emails in the background
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();                                            
        $mail->Host       = 'smtp.gmail.com';                     
        $mail->SMTPAuth   = true;                                   
        $mail->Username   = getenv('MAIL_USERNAME');                     
        $mail->Password   = getenv('MAIL_PASSWORD');                               
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            
        $mail->Port       = 465;                                    

        // --- Email 1: To Admin ---
        $mail->setFrom(getenv('MAIL_USERNAME'), 'Bell Mount Website');
        $mail->addAddress(getenv('MAIL_USERNAME'));     

        $mail->isHTML(true);                                  
        $mail->Subject = "New Contact: $subject";
        $mail->Body    = "<h3>New Message from Website</h3>
                          <p><b>Name:</b> $name</p>
                          <p><b>Email:</b> $email</p>
                          <p><b>Subject:</b> $subject</p>
                          <p><b>Message:</b><br>$message</p>";
        
        $mail->send();

        // --- Email 2: Auto-reply to User ---
        // Reuse same connection for speed
        $mail->clearAddresses(); 
        $mail->addAddress($email);
        $mail->Subject = "Thank you for contacting Bell Mount Chocolates";
        $mail->Body    = "<h3>Hello $name,</h3>
                          <p>Thank you for reaching out to Bell Mount Chocolates. We have received your message and will get back to you shortly.</p>
                          <p>Best Regards,<br><b>Bell Mount Chocolates Team</b></p>";
        
        $mail->send();

    } catch (Exception $e) {
        // Logging error silently since user already got success message
        error_log("Mail Error: " . $mail->ErrorInfo);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method."]);
}
?>
