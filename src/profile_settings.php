<?php
session_start(); // Start session
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "black_paprika";
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check session
if (!isset($_SESSION['user_email'])) {
    header("Location: login.php");
    exit;
}

$user_email = $_SESSION['user_email']; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_type = $_POST['user_type'];

    // Handle image upload
    $profile_image = null;
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === 0) {
        $ext = pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION);
        $filename = 'uploads/' . uniqid() . '.' . $ext;
        if (!is_dir('uploads')) mkdir('uploads', 0777, true);

        // Delete old image if exists
        $old_image = $conn->query("SELECT profile_image FROM users WHERE email='$user_email'")->fetch_assoc()['profile_image'];
        if ($old_image && file_exists($old_image)) {
            unlink($old_image);
        }

        if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $filename)) {
            $profile_image = $filename;
        }
    }

    // Update user data
    $stmt = $conn->prepare("UPDATE users SET user_type=?, profile_image=COALESCE(?, profile_image) WHERE email=?");
    $stmt->bind_param("sss", $user_type, $profile_image, $user_email);
    $stmt->execute();

    // Redirect back to dashboard after update
    header("Location: index.php");
    exit;
}

$user = $conn->query("SELECT * FROM users WHERE email='$user_email'")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Profile</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen px-4">

<div class="bg-white p-8 sm:p-12 rounded-xl shadow-2xl max-w-lg w-full text-center animate-fade-in-scale relative">
    <!-- Back button -->
    <a href="index.php" class="absolute top-4 left-4 text-red-500 hover:underline">&larr; Back</a>

    

    <form method="POST" enctype="multipart/form-data" class="space-y-4 text-left">
        <div>
            <label class="block text-gray-700 mb-1">Name</label>
            <input type="text" value="<?= htmlspecialchars($user['full_name']) ?>" disabled class="w-full p-2 border rounded bg-gray-100 cursor-not-allowed">
        </div>

        <div>
            <label class="block text-gray-700 mb-1">Email</label>
            <input type="email" value="<?= htmlspecialchars($user['email']) ?>" disabled class="w-full p-2 border rounded bg-gray-100 cursor-not-allowed">
        </div>

        <div>
            <label class="block text-gray-700 mb-1">User Type</label>
            <select name="user_type" class="w-full p-2 border rounded">
                <option value="Owner" <?= $user['user_type']=='Owner'?'selected':'' ?>>Owner</option>
                <option value="Manager" <?= $user['user_type']=='Manager'?'selected':'' ?>>Manager</option>
                <option value="Staff" <?= $user['user_type']=='Staff'?'selected':'' ?>>Staff</option>
            </select>
        </div>

   <div>
    <label class="block text-gray-700 mb-1">Profile Image</label>
    <div class="flex flex-col items-center">
        <?php if ($user['profile_image']): ?>
            <img id="profilePreview" src="<?= $user['profile_image'] ?>" class="h-24 w-24 rounded-full object-cover mb-2" alt="Profile">
        <?php else: ?>
            <img id="profilePreview" src="https://www.shutterstock.com/image-vector/user-profile-icon-vector-avatar-600nw-2220431045.jpg" class="h-24 w-24 rounded-full object-cover mb-2" alt="Profile">
        <?php endif; ?>
        <label class="cursor-pointer bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded text-gray-700 text-sm">
            Select Photo
            <input type="file" name="profile_image" id="profileImage" class="hidden" accept="image/*">
        </label>
    </div>
</div>

<!-- Update button hidden by default -->
<button type="submit" id="updateButton" class="w-full bg-red-500 hover:bg-red-600 text-white p-2 rounded mt-4 hidden">
    Update Profile
</button>

<script>
    const profileImageInput = document.getElementById('profileImage');
    const profilePreview = document.getElementById('profilePreview');
    const updateButton = document.getElementById('updateButton');

    profileImageInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                profilePreview.src = e.target.result;
            }
            reader.readAsDataURL(file);

            // Show the update button once a photo is selected
            updateButton.classList.remove('hidden');
        }
    });
</script>


</body>
</html>
