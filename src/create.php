<?php
session_start(); // Must be first

$show_success_screen = false;

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "black_paprika";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $mobile_number = trim($_POST['mobile_number']);
    $user_type = $_POST['user_type'];
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // ✅ Email FORMAT validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Enter a valid email address.";
    }
    // ✅ Email DOMAIN validation
    elseif (!checkdnsrr(substr(strrchr($email, "@"), 1), "MX")) {
        $error_message = "Email domain does not exist.";
    }
    // Password check
    elseif ($password !== $confirm_password) {
        $error_message = "Passwords do not match.";
    } 
    else {
        // Check if email exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error_message = "Email is already registered.";
        } else {
            // Insert user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt_insert = $conn->prepare(
                "INSERT INTO users 
                (full_name, mobile_number, user_type, email, password) 
                VALUES (?, ?, ?, ?, ?)"
            );

            $stmt_insert->bind_param(
                "sssss",
                $full_name,
                $mobile_number,
                $user_type,
                $email,
                $hashed_password
            );

            if ($stmt_insert->execute()) {
                $show_success_screen = true; // show "Account created" message
            } else {
                $error_message = "Error creating account.";
            }
            $stmt_insert->close();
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
<title>Create an Account</title>
<link href="./output.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
<?php if ($show_success_screen): ?>
<body class="bg-gray-100 flex items-center justify-center min-h-screen px-4">
<div class="bg-white p-8 sm:p-12 rounded-xl shadow-2xl max-w-lg w-full text-center animate-fade-in-scale">
    <div class="mx-auto flex items-center justify-center h-20 w-20 sm:h-24 sm:w-24 rounded-full bg-green-100 mb-6">
        <svg class="h-12 w-12 sm:h-16 sm:w-16 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
        </svg>
    </div>

    <h1 class="text-3xl sm:text-4xl font-bold text-gray-800 mb-4">Created Successful!</h1>
    
    <p class="text-gray-600 text-lg mb-6">
       Thank you! Your account has been successfully created. You can now log in and start using our services.
    </p>

    <div class="bg-gray-50 p-4 rounded-md mb-8">
        <p class="text-gray-700">
            You will be automatically redirected to LogIn in 
            <span id="countdown-timer" class="font-semibold text-red-600">5</span> seconds.
        </p>
    </div>

    <a href="index.php" id="manual-redirect-link" class="text-red-600 hover:text-red-700 font-medium transition-colors duration-200 underline">
        Go to LogIn
    </a>
</div>

<script>
    const redirectUrl = "login.php"; 
    const countdownElement = document.getElementById('countdown-timer');
    let countdown = 5;

    const timerId = setInterval(() => {
        countdown--;
        countdownElement.textContent = countdown;

        if (countdown <= 0) {
            clearInterval(timerId);
            window.location.href = redirectUrl;
        }
    }, 1000);
</script>
</body>

<?php else: ?>
<div class="flex items-center justify-center h-screen">
<div class="w-full max-w-md bg-white p-6 rounded-lg shadow-xl/15">
    <div class="text-center">
      <h1 class="text-2xl font-semibold text-red-600 flex items-center justify-center">
       <span> <img class="w-20 mx-auto mb-5" src="https://png.pngtree.com/png-vector/20220804/ourmid/pngtree-red-hot-natural-chili-icon-vector-illustration-kitchen-chili-ingredient-vector-png-image_33071054.png"/></span>
       Black Paprika
      </h1>
      <p class="text-red-500 text-sm mt-1">Where spice meets style.</p>
    </div>

    <div class="my-6 border-t border-red-300 relative">
      <span class="absolute top-1 bg-white left-1/2 transform -translate-x-1/2 px-3 text-red-500">Sign up</span>
    </div>

    <?php if($error_message): ?>
        <p class="text-red-500 text-center mb-4"><?php echo $error_message; ?></p>
    <?php endif; ?>

    <form class="space-y-4" action="create.php" method="POST">
        <div>
            <input type="text" name="full_name" placeholder="Full Name" class="w-full px-4 py-2 border border-red-300 rounded-lg text-gray-700 focus:outline-none focus:ring focus:ring-blue-100" required/>
        </div>
        <div>
            <input type="text" name="mobile_number" placeholder="Mobile Number" class="w-full px-4 py-2 border border-red-300 rounded-lg text-gray-700 focus:outline-none focus:ring focus:ring-blue-100" required/>
        </div>
        <div>
            <select name="user_type" class="w-full rounded-lg border border-red-300 bg-white px-4 py-2.5 text-sm text-gray-700 shadow-sm outline-none focus:outline-none focus:ring-0 transition" required>
              <option value="" disabled selected>Select Type</option>
              <option value="Owner">Owner</option>
              <option value="Manager">Manager</option>
              <option value="Staff">Staff</option>
                
            </select>
        </div>
        <div>
            <input type="email" name="email" placeholder="Email" class="w-full px-4 py-2 border border-red-300 rounded-lg text-gray-700 focus:outline-none focus:ring focus:ring-blue-100" required/>
        </div>
        <div>
            <input type="password" name="password" placeholder="Password" class="w-full px-4 py-2 border border-red-300 rounded-lg text-gray-700 focus:outline-none focus:ring focus:ring-blue-100" required/>
        </div>
        <div>
            <input type="password" name="confirm_password" placeholder="Confirm Password" class="w-full px-4 py-2 border border-red-300 rounded-lg text-gray-700 focus:outline-none focus:ring focus:ring-blue-100" required/>
        </div>
        <button type="submit" class="w-full py-3 text-white bg-red-500 rounded-md hover:bg-red-600 transition">Sign Up</button>
    </form>

    <div class="mt-4 text-center">
      <p class="text-gray-500 text-sm">Have your account? <a href="login.php" class="text-red-500 font-medium hover:underline">Login Now</a></p>
    </div>
</div>
</div>
<?php endif; ?>
</body>
</html>
