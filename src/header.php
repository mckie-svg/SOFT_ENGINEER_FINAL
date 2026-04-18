<?php
session_start();
if (!isset($_SESSION['user_email'])) {
    header("Location: login.php");
    exit;
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "black_paprika";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$user_email = $_SESSION['user_email'];
$stmt = $conn->prepare("SELECT full_name, user_type, profile_image FROM users WHERE email=?");
$stmt->bind_param("s", $user_email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();
$conn->close();

$default_avatar = 'https://www.shutterstock.com/image-vector/user-profile-icon-vector-avatar-600nw-2220431045.jpg';
$profile_src = $user['profile_image'] ?: $default_avatar;
?>

<!-- Sidebar -->
<aside class="fixed left-0 top-0 w-64 h-screen bg-gray-900 text-white flex flex-col z-40 md:z-10 transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out" id="sidebar">
    <!-- Mobile toggle overlay -->
    <div class="md:hidden fixed inset-0 bg-black bg-opacity-50 z-30" id="sidebar-overlay"></div>
    
    <!-- Logo -->
    <div class="p-4 border-b border-gray-800 flex items-center justify-between">
        <img src="uploads/logo.jpg" alt="Logo" class="h-8 w-auto">
        <span class="text-xl font-bold">Black Paprika</span>
    </div>

    <!-- Search -->
    <div class="p-4">
        <div class="relative">
            <input type="text" placeholder="Search..." class="w-full bg-gray-800 text-white rounded-md pl-10 pr-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                </svg>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="mt-5 px-2 flex-1 overflow-y-auto">
        <div class="space-y-1">
            <a href="dashboard.php" class="flex items-center px-3 py-2 text-sm font-medium rounded-lg bg-gray-800 text-white group hover:bg-gray-700">
                <svg class="h-5 w-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Dashboard
            </a>
            <a href="reports.php" class="flex items-center px-3 py-2 text-sm font-medium rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white group">
                <svg class="h-5 w-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Reports
            </a>
            <a href="inventory.php" class="flex items-center px-3 py-2 text-sm font-medium rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white group">
                <svg class="h-5 w-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2M4 13h2m8-5v2m-4-2v2" />
                </svg>
                Inventory
            </a>
            <a href="preparation.php" class="flex items-center px-3 py-2 text-sm font-medium rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white group">
                <svg class="h-5 w-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4" />
                </svg>
                Preparation
            </a>
            <a href="profile_settings.php" class="flex items-center px-3 py-2 text-sm font-medium rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white group">
                <svg class="h-5 w-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                Profile
            </a>
        </div>
    </nav>

    <!-- Profile + Logout - Always Visible -->
    <div class="mt-auto p-4 border-t border-gray-800">
        <div class="flex items-center p-2 rounded-lg hover:bg-gray-800 cursor-pointer" onclick="window.location.href='profile_settings.php'">
            <img class="h-10 w-10 rounded-full ring-2 ring-gray-700 object-cover" src="<?= $profile_src ?>" alt="Profile" loading="lazy">
            <div class="ml-3 min-w-0 flex-1">
                <p class="text-sm font-medium text-white truncate"><?= htmlspecialchars($user['full_name']) ?></p>
                <p class="text-xs text-gray-400 truncate"><?= ucfirst($user['user_type']) ?></p>
            </div>
        </div>
        <button onclick="openLogoutModal()" class="w-full mt-3 bg-red-500 hover:bg-red-600 text-white py-2 px-4 rounded-lg text-sm font-medium transition-colors duration-200">
            Logout
        </button>
    </div>
</aside>

<!-- Mobile Sidebar Toggle Button -->
<button class="fixed top-4 left-4 z-50 md:hidden p-2 rounded-lg bg-gray-800 text-white hover:bg-gray-700" id="mobile-toggle">
    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
    </svg>
</button>

<script>
// Mobile sidebar toggle
const sidebar = document.getElementById('sidebar');
const mobileToggle = document.getElementById('mobile-toggle');
const sidebarOverlay = document.getElementById('sidebar-overlay');

mobileToggle.addEventListener('click', () => {
    sidebar.classList.toggle('-translate-x-full');
    sidebar.classList.toggle('translate-x-0');
});

sidebarOverlay.addEventListener('click', () => {
    sidebar.classList.add('-translate-x-full');
    sidebar.classList.remove('translate-x-0');
});

// Close sidebar on route change (for SPA-like behavior)
window.addEventListener('popstate', () => {
    sidebar.classList.add('-translate-x-full');
});
</script>

<style>
@media (max-width: 768px) {
    main {
        margin-left: 0 !important;
    }
}
</style>

