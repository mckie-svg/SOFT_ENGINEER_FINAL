<?php
session_start();

if (isset($_SESSION['user_email'])) {
    header("Location: index.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "black_paprika");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-indigo-200 flex h-screen items-center justify-center">
<div class="w-full max-w-xs m-auto bg-indigo-100 rounded p-5">
   <header class="flex items-center space-x-4 mb-5 ">
    <img class="w-20 h-20" src="https://scontent.fceb6-1.fna.fbcdn.net/v/t39.30808-6/536171721_2086561188498628_7779693121717112883_n.jpg?_nc_cat=105&ccb=1-7&_nc_sid=1d70fc&_nc_eui2=AeEFrWFZtRC7n1zaQMVH6zX1dN62u08xIzh03ra7TzEjOGFxMRwvolw1sEVtZkWNsT2deM1kQClfpIqa1dFpb9fO&_nc_ohc=cXvZ6JAY12MQ7kNvwGVZ5OR&_nc_oc=AdpSRsSKC0GHOD27dqZK57oP1VIZVkMqd7RCTKo4AEtXOnmUrptTRGdfLxPzPJB_z8Y&_nc_zt=23&_nc_ht=scontent.fceb6-1.fna&_nc_gid=L80OmqHxif3WTOVkmjS4ow&_nc_ss=7a3a8&oh=00_AfwQtwhF-DFZ4ejtAh0rwJRdKZoeYd-tfzSvM8nd681FHw&oe=69CB9933" alt="Logo" />
    <span class="text-2xl font-bold text-red-600">Welcome back!</span>
</header>


    <!-- Error message -->
    <?php if($error_message): ?>
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4"><?php echo $error_message; ?></div>-
    <?php endif; ?>

    <form action="login.php" method="POST">

        <input type="text" name="username" placeholder="Email" required class="w-full p-2 mb-4 border-b-2 border-red-500 outline-none">
        <input type="password" name="password" placeholder="Password" required class="w-full p-2 mb-5 border-b-2 border-red-500 outline-none">
        <input type="submit" value="Login" class="w-full bg-red-500 text-white py-2 rounded hover:bg-red-600 cursor-pointer">
    </form>

    <p class="text-sm mt-4 text-center">
        Don't have an account? <a href="create.php" class="text-red-500 hover:underline">Create Account</a>
    </p>
</div>
</body>
</html>
