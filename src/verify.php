<?php
session_start();
$conn = new mysqli("localhost", "root", "", "black_paprika");
if ($conn->connect_error) die("Connection failed");

$error = '';
$success = '';

if (!isset($_SESSION['verify_email'])) {
    header("Location: create.php");
    exit;
}

$email = $_SESSION['verify_email'];

/* =========================
   VERIFY CODE SUBMISSION
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['verify'])) {

    $code = trim($_POST['code']);

    $stmt = $conn->prepare(
        "SELECT id, otp_attempts 
         FROM users 
         WHERE email=? 
         AND verification_code=? 
         AND code_expires_at > NOW()"
    );
    $stmt->bind_param("ss", $email, $code);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {

        // ✅ SUCCESS
        $update = $conn->prepare(
            "UPDATE users SET 
             is_verified=1,
             otp_attempts=0,
             verification_code=NULL,
             code_expires_at=NULL
             WHERE email=?"
        );
        $update->bind_param("s", $email);
        $update->execute();

        unset($_SESSION['verify_email']);
        $success = "Email verified successfully! Redirecting...";
        header("refresh:2;url=index.php");

    } else {

        // ❌ FAILED ATTEMPT
        $conn->query(
            "UPDATE users SET otp_attempts = otp_attempts + 1 WHERE email='$email'"
        );

        $check = $conn->query(
            "SELECT otp_attempts FROM users WHERE email='$email'"
        )->fetch_assoc();

        if ($check['otp_attempts'] >= 5) {
            $error = "Too many attempts. Please resend a new code.";
        } else {
            $error = "Invalid or expired verification code.";
        }
    }
}

/* =========================
   RESEND CODE
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['resend'])) {

    $stmt = $conn->prepare(
        "SELECT last_otp_sent FROM users WHERE email=?"
    );
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if ($row && strtotime($row['last_otp_sent']) > strtotime("-60 seconds")) {
        $error = "Please wait before requesting another code.";
    } else {

        $new_code = random_int(100000, 999999);
        $expires_at = date("Y-m-d H:i:s", strtotime("+10 minutes"));

        $update = $conn->prepare(
            "UPDATE users SET 
             verification_code=?,
             code_expires_at=?,
             last_otp_sent=NOW(),
             otp_attempts=0
             WHERE email=?"
        );
        $update->bind_param("sss", $new_code, $expires_at, $email);
        $update->execute();

        /* ===== EMAIL OTP ===== */
        mail(
            $email,
            "Black Paprika - Verification Code",
            "Your verification code is:\n\n$new_code\n\nExpires in 10 minutes.",
            "From: Black Paprika <no-reply@blackpaprika.com>"
        );

        /* ===== SMS OTP (OPTIONAL) =====
        // Twilio / Semaphore / Vonage here
        */

        $success = "A new verification code has been sent.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Email Verification</title>
<link href="./output.css" rel="stylesheet">
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<div class="bg-white p-8 rounded-xl shadow-xl max-w-md w-full text-center">

    <h1 class="text-2xl font-bold text-red-600 mb-4">
        Verify Your Email
    </h1>

    <?php if ($error): ?>
        <p class="text-red-500 mb-4"><?= $error ?></p>
    <?php endif; ?>

    <?php if ($success): ?>
        <p class="text-green-500 mb-4"><?= $success ?></p>
    <?php endif; ?>

    <?php if (!$success): ?>
    <form method="POST" class="space-y-4">
        <input
            type="text"
            name="code"
            maxlength="6"
            placeholder="Enter 6-digit code"
            class="w-full px-4 py-3 border border-red-300 rounded-lg text-center text-lg tracking-widest"
            required
        >

        <button
            name="verify"
            class="w-full py-3 bg-red-500 text-white rounded-md hover:bg-red-600"
        >
            Verify Email
        </button>
    </form>

    <!-- COUNTDOWN + RESEND -->
    <p class="text-sm text-gray-500 mt-4">
        Resend code in <span id="timer">60</span>s
    </p>

    <form method="POST" class="mt-2">
        <button
            id="resendBtn"
            name="resend"
            class="text-red-500 underline disabled:opacity-50"
            disabled
        >
            Resend Code
        </button>
    </form>
    <?php endif; ?>

</div>

<script>
let timeLeft = 60;
const timer = document.getElementById("timer");
const resendBtn = document.getElementById("resendBtn");

const countdown = setInterval(() => {
    timeLeft--;
    timer.textContent = timeLeft;

    if (timeLeft <= 0) {
        clearInterval(countdown);
        resendBtn.disabled = false;
        timer.textContent = "0";
    }
}, 1000);
</script>

</body>
</html>
