<?php
session_start();

// Redirect if already logged in
if (isset($_SESSION['user_email'])) {
    header("Location: index.php");
    exit();
}

// Database connection
$conn = new mysqli("localhost", "root", "", "black_paprika");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$error_message = '';
$reset_message = '';
$reset_message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'reset_password') {
        // Handle Password Reset
        $reset_email = trim($_POST['reset_email']);
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];

        if ($new_password !== $confirm_password) {
            $reset_message = 'Passwords do not match.';
            $reset_message_type = 'error';
        } elseif (strlen($new_password) < 6) {
            $reset_message = 'Password must be at least 6 characters.';
            $reset_message_type = 'error';
        } else {
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->bind_param("s", $reset_email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $update_stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
                $update_stmt->bind_param("ss", $hashed_password, $reset_email);
                
    if ($update_stmt->execute()) {
                    $reset_message = 'Password updated successfully! You can now log in with new password.';
                    $reset_message_type = 'success';
                } else {
                    $reset_message = 'Failed to update password. Try again.';
                    $reset_message_type = 'error';
                }
                $update_stmt->close();
            } else {
                $reset_message = 'Email not found.';
                $reset_message_type = 'error';
            }
            $stmt->close();
        }
    } else {
        // Handle Login Submission
        $email = trim($_POST['username']);
        $password = $_POST['password'];

        $stmt = $conn->prepare(
            "SELECT id, email, password, full_name, user_type
             FROM users WHERE email=?"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {

                // ✅ ALLOW LOGIN DIRECTLY
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['user_type'] = $user['user_type'];

                header("Location: index.php");
                exit();

            } else {
                $error_message = "Invalid email or password.";
            }
        } else {
            $error_message = "User not found. Please create an account.";
        }

        $stmt->close();
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Black Paprika</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-[url('uploads/bg.jpg')] bg-cover bg-center bg-no-repeat bg-fixed min-h-screen flex items-center justify-center relative">
    
    <div class="absolute inset-0 bg-black/50 backdrop-blur-sm z-0"></div>

    <div class="relative z-10 w-full max-w-md mx-auto bg-white/95 backdrop-blur-md shadow-2xl rounded-2xl p-8 sm:p-10">
        
        <header id="loginHeader" class="flex flex-col items-center mb-8 text-center">
            <img class="w-24 h-24 rounded-full shadow-md border-4 border-white mb-4 object-cover" 
                 src="uploads/logo.jpg" 
                 alt="Brand Logo" />
            <h1 class="text-2xl font-extrabold text-gray-600">Welcome Back</h1>
            <p class="text-gray-500 mt-2 text-sm">Please enter your details to sign in.</p>
        </header>

        <?php if($error_message): ?>
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-r-md mb-6 shadow-sm flex items-center">
                <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                </svg>
                <span class="text-sm font-medium"><?php echo $error_message; ?></span>
            </div>
        <?php endif; ?>

        <?php if($reset_message): ?>
            <div class="border-l-4 <?php echo $reset_message_type === 'success' ? 'border-green-500 bg-green-50 text-green-700' : 'border-red-500 bg-red-50 text-red-700'; ?> p-4 rounded-r-md mb-6 shadow-sm flex items-center">
                <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <?php if($reset_message_type === 'success'): ?>
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    <?php else: ?>
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                    <?php endif; ?>
                </svg>
                <span class="text-sm font-medium"><?php echo $reset_message; ?></span>
            </div>
        <?php endif; ?>

        <form id="loginForm" action="login.php" method="POST" class="space-y-5">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1" for="username">Email Address</label>
                <input type="email" id="username" name="username" placeholder="name@example.com" required 
                       class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-gray-50 text-gray-900 focus:bg-white focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none transition-all duration-200 shadow-sm">
            </div>
            
            <div>
                <div class="flex justify-between items-center mb-1">
                    <label class="block text-sm font-semibold text-gray-700" for="password">Password</label>
                    
                </div>
                
                <div class="relative">
                    <input type="password" id="password" name="password" placeholder="••••••••" required 
                           class="w-full px-4 py-3 pr-12 rounded-lg border border-gray-300 bg-gray-50 text-gray-900 focus:bg-white focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none transition-all duration-200 shadow-sm">
                    <button type="button" id="toggleReset" class="text-sm text-red-600 font-medium hover:text-red-800 hover:underline transition-colors duration-200 focus:outline-none">
                        Change Password?
                    </button>
                    <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-500 hover:text-red-500 transition-colors focus:outline-none">
                        <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <svg id="eyeSlashIcon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 hidden">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" 
                    class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-4 rounded-lg focus:ring-4 focus:ring-red-500/50 transition-all duration-200 shadow-lg hover:shadow-xl mt-4 cursor-pointer">
                Sign In
            </button>
        </form>

        <!-- Inline Password Reset Form -->
        <form id="resetForm" action="login.php" method="POST" class="space-y-4 mt-4 p-4 border border-gray-200 rounded-lg bg-gray-50 hidden">
            <input type="hidden" name="action" value="reset_password">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1" for="reset_email">Email Address</label>
                <input type="email" id="reset_email" name="reset_email" placeholder="your@email.com" required 
                       class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-white text-gray-900 focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none transition-all duration-200 shadow-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1" for="new_password">New Password</label>
                <input type="password" id="new_password" name="new_password" placeholder="New password" required minlength="6"
                       class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-white text-gray-900 focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none transition-all duration-200 shadow-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1" for="confirm_password">Confirm New Password</label>
                <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm new password" required 
                       class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-white text-gray-900 focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none transition-all duration-200 shadow-sm">
            </div>
            <button type="submit" 
                    class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-4 rounded-lg focus:ring-4 focus:ring-red-500/50 transition-all duration-200 shadow-lg hover:shadow-xl cursor-pointer">
                Update Password
            </button>
            <button type="button" id="cancelReset" class="w-full text-red-600 font-semibold hover:text-red-800 transition-colors">
                Cancel
            </button>
        </form>

    </div>

        <script>
        // IDs
        const loginForm = document.getElementById('loginForm');
        const loginHeader = document.getElementById('loginHeader');
        // Password toggle
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');
        const eyeSlashIcon = document.getElementById('eyeSlashIcon');

        togglePassword.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            eyeIcon.classList.toggle('hidden');
            eyeSlashIcon.classList.toggle('hidden');
        });

        // Reset form toggle
        const toggleReset = document.getElementById('toggleReset');
        const resetForm = document.getElementById('resetForm');
        const cancelReset = document.getElementById('cancelReset');

        toggleReset.addEventListener('click', function() {
            resetForm.classList.toggle('hidden');
            loginForm.classList.toggle('hidden');
            header.classList.toggle('hidden');
        });

        cancelReset.addEventListener('click', function() {
            resetForm.classList.add('hidden');
            loginForm.classList.remove('hidden');
            header.classList.remove('hidden');
            document.getElementById('reset_email').value = '';
            document.getElementById('new_password').value = '';
            document.getElementById('confirm_password').value = '';
        });

        // Client-side confirm match
        const newPass = document.getElementById('new_password');
        const confirmPass = document.getElementById('confirm_password');
        confirmPass.addEventListener('input', function() {
            if (newPass.value && confirmPass.value && newPass.value !== confirmPass.value) {
                confirmPass.setCustomValidity('Passwords do not match');
            } else {
                confirmPass.setCustomValidity('');
            }
        });
    </script>
</body>
</html>