<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load Composer's autoloader (or require the files manually if you downloaded the ZIP)
require 'vendor/autoload.php';

$mail = new PHPMailer(true);

try {
    // Server settings
    $mail->isSMTP();                                      // Send using SMTP
    $mail->Host       = 'smtp.gmail.com';               // Set the SMTP server to send through (e.g., smtp.gmail.com)
    $mail->SMTPAuth   = true;                             // Enable SMTP authentication
    $mail->Username   = 'arevalochristian857@gmail.com';         // SMTP username
    $mail->Password   = 'tiytqzkjftswwddv';                  // SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;   // Enable TLS encryption
    $mail->Port       = 587;                              // TCP port to connect to

    // Recipients
    $mail->setFrom('from@example.com', 'Your Name');
    $mail->addAddress('recipient@example.com', 'Recipient Name'); 

    // Content
    $mail->isHTML(true);                                  // Set email format to HTML (You can throw your Tailwind UI in here!)
    $mail->Subject = 'Test Email Subject';
    $mail->Body    = 'This is the HTML message body <b>in bold!</b>';
    $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

    $mail->send();
    echo 'Message has been sent successfully!';
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}