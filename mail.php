<?php 
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception; 
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Get form data safely
    $name = strip_tags(trim($_POST["name"] ?? ''));
    $email = filter_var(trim($_POST["email"] ?? ''), FILTER_SANITIZE_EMAIL);
    $subject = strip_tags(trim($_POST["subject"] ?? 'Contact Form Submission'));
    $phone = strip_tags(trim($_POST["phone"] ?? ''));
    $msg = strip_tags(trim($_POST["msg"] ?? ''));

    // Validate required fields
    if (empty($name) || empty($email) || empty($msg) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo "Please complete the form correctly.";
        exit;
    }

    // Initialize PHPMailer
    $mail = new PHPMailer(true);

    try {
        // SMTP setup for Gmail
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'vk9334168@gmail.com'; // ✅ Your Gmail ID
        $mail->Password = 'mzqbpfrerssginye';    // ✅ Your Gmail App Password
        $mail->SMTPSecure = 'tls';                // or 'ssl'
        $mail->Port = 587;                        // 465 for 'ssl'

        // Recipients
        $mail->setFrom('vk9334168@gmail.com', $name);      // From user
        $mail->addAddress('vk9334168@gmail.com', 'Me');    // To yourself (or anyone)

        // Optional
        $mail->addReplyTo($email, $name);

        // Email content
        $mail->isHTML(true); // true if HTML
        $mail->Subject = $subject;
       $mail->Body = "
    <div style='font-family: Arial, sans-serif; padding: 20px; color: #333; background-color: #f9f9f9; border: 1px solid #ddd; border-radius: 8px;'>
        <h2 style='color: #2b7a78;'>📬 New Contact Form Submission</h2>
        <hr style='border: none; border-top: 1px solid #ccc;'>

        <p><strong>👤 Name:</strong> {$name}</p>
        <p><strong>📧 Email:</strong> {$email}</p>
        <p><strong>📱 Phone:</strong> {$phone}</p>
        <p><strong>📝 Subject:</strong> {$subject}</p>
        
        <hr style='border: none; border-top: 1px solid #ccc; margin: 20px 0;'>
        <p><strong>💬 Message:</strong></p>
        <p style='padding: 10px; background: #fff; border: 1px solid #eee; border-radius: 5px;'>{$msg}</p>

        <p style='margin-top: 30px; font-size: 12px; color: #888;'>This message was sent via your website contact form.</p>
    </div>
";

        $mail->send();
        http_response_code(200);
        echo "Message sent successfully!";
    } catch (Exception $e) {
        http_response_code(500);
        echo "Mailer Error: " . $mail->ErrorInfo;
    }
} else {
    http_response_code(403);
    echo "Forbidden request.";
}