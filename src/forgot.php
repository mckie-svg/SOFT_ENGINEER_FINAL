<?php
session_start();

// Load PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Point these to the PHPMailer folder you downloaded
require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

// Database connection
$conn = new mysqli("localhost", "root", "", "black_paprika");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$message = '';
$messageType = ''; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);

    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $token = bin2hex(random_bytes(32));
        $expires_at = date("Y-m-d H:i:s", time() + 1800); 

        $conn->query("DELETE FROM password_resets WHERE email = '$email'");

        $insert_stmt = $conn->prepare("INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?)");
        $insert_stmt->bind_param("sss", $email, $token, $expires_at);
        
        if ($insert_stmt->execute()) {
            
            // The link they will click (Change localhost to your real domain later)
            $reset_link = "http://localhost/reset_password.php?token=" . $token;
            
            // --- PHPMailer SETUP ---
            $mail = new PHPMailer(true);

            try {
                // Server settings
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';       // Google's SMTP server
                $mail->SMTPAuth   = true;
                $mail->Username   = 'YOUR_EMAIL@gmail.com'; // Put your Gmail address here
                $mail->Password   = 'YOUR_16_LETTER_APP_PASSWORD'; // Put your Google App Password here (no spaces)
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;

                // Recipients
                $mail->setFrom('YOUR_EMAIL@gmail.com', 'Black Paprika Support');
                $mail->addAddress($email); // Send to the user's email

                // Content
                $mail->isHTML(true); // Set email format to HTML
                $mail->Subject = 'Password Reset Request - Black Paprika';
                
                // HTML Email Body
                $mail->Body    = "
                    <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e0e0e0; border-radius: 10px;'>
                        <h2 style='color: #dc2626; text-align: center;'>Black Paprika</h2>
                        <p style='color: #333; font-size: 16px;'>Hello,</p>
                        <p style='color: #333; font-size: 16px;'>We received a request to reset your password. Click the button below to create a new one. This link will expire in 30 minutes.</p>
                        <div style='text-align: center; margin: 30px 0;'>
                            <a href='{$reset_link}' style='background-color: #dc2626; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold; font-size: 16px;'>Reset My Password</a>
                        </div>
                        <p style='color: #777; font-size: 14px; text-align: center;'>If you did not request this, please ignore this email.</p>
                    </div>
                ";
                
                // Plain text fallback for older email clients
                $mail->AltBody = "Hello,\n\nWe received a request to reset your password. Please copy and paste this link into your browser:\n\n{$reset_link}\n\nIf you did not request this, please ignore this email.";

                $mail->send();
                $message = "Success! A password reset link has been sent to your email address.";
                $messageType = 'success';
                
            } catch (Exception $e) {
                // If it fails, it will tell you exactly why in the error message
                $message = "Email could not be sent. Mailer Error: {$mail->ErrorInfo}";
                $messageType = 'error';
            }
            // -----------------------

        } else {
            $message = "Something went wrong saving the token. Please try again.";
            $messageType = 'error';
        }
        $insert_stmt->close();
    } else {
        $message = "If an account with that email exists, a password reset link has been generated.";
        $messageType = 'success';
    }
    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | Black Paprika</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[url('uploads/bg.jpg')] bg-cover bg-center bg-no-repeat bg-fixed min-h-screen flex items-center justify-center relative">
    
    <div class="absolute inset-0 bg-black/50 backdrop-blur-sm z-0"></div>

    <div class="relative z-10 w-full max-w-md mx-auto bg-white/95 backdrop-blur-md shadow-2xl rounded-2xl p-8 sm:p-10">
        
        <header class="flex flex-col items-center mb-8 text-center">
            <h1 class="text-3xl font-extrabold text-gray-800">Reset Password</h1>
            <p class="text-gray-500 mt-2 text-sm">Enter your email and we'll send you a reset link.</p>
        </header>

        <?php if($message): ?>
            <div class="<?php echo $messageType === 'success' ? 'bg-green-50 border-green-500 text-green-700' : 'bg-red-50 border-red-500 text-red-700'; ?> border-l-4 p-4 rounded-r-md mb-6 shadow-sm flex items-center">
                <span class="text-sm font-medium break-all"><?php echo $message; ?></span>
            </div>
        <?php endif; ?>

        <form action="forgot.php" method="POST" class="space-y-5">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1" for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="name@example.com" required 
                       class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-gray-50 text-gray-900 focus:bg-white focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none transition-all duration-200 shadow-sm">
            </div>

            <button type="submit" 
                    class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-4 rounded-lg focus:ring-4 focus:ring-red-500/50 transition-all duration-200 shadow-lg hover:shadow-xl mt-4 cursor-pointer">
                Send Reset Link
            </button>
        </form>

        <p class="text-sm mt-8 text-center text-gray-600">
            Remember your password? 
            <a href="login.php" class="text-red-600 font-semibold hover:text-red-800 hover:underline transition-colors duration-200">
                Back to Login
            </a>
        </p>
    </div>
</body>
</html>