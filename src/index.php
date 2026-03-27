<?php
session_start();

if (!isset($_SESSION['user_email'])) {
    header("Location: login.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "black_paprika";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Fetch user data safely
$user_email = $_SESSION['user_email'];
$stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
$stmt->bind_param("s", $user_email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Total Sales
$result = $conn->query("SELECT SUM(total) AS total_sales FROM sales");
$salesTotal = ($result) ? $result->fetch_assoc()['total_sales'] : 0;

// Products in Stock
$result = $conn->query("SELECT SUM(quantity_on_hand) AS total_stock FROM inventory");
$productsStock = ($result) ? $result->fetch_assoc()['total_stock'] : 0;

// Active Users
$result = $conn->query("SELECT COUNT(*) AS total_users FROM users WHERE user_type='customer'");
$activeUsers = ($result) ? $result->fetch_assoc()['total_users'] : 0;

// Fetch sales data for charts
$monthlySalesResult = $conn->query("SELECT MONTH(sale_time) AS month, SUM(total) AS total FROM sales WHERE YEAR(sale_time) = YEAR(CURDATE()) GROUP BY MONTH(sale_time)");
$monthlySales = $monthlySalesResult ? $monthlySalesResult->fetch_all(MYSQLI_ASSOC) : [];

// Fetch daily sales for current month
$dailySalesResult = $conn->query("SELECT DATE(sale_time) AS date, SUM(total) AS total FROM sales WHERE MONTH(sale_time) = MONTH(CURDATE()) AND YEAR(sale_time) = YEAR(CURDATE()) GROUP BY DATE(sale_time)");
$dailySales = $dailySalesResult ? $dailySalesResult->fetch_all(MYSQLI_ASSOC) : [];

// Fetch weekly sales for current year
$weeklySalesResult = $conn->query("SELECT WEEK(sale_time) AS week, SUM(total) AS total FROM sales WHERE YEAR(sale_time) = YEAR(CURDATE()) GROUP BY WEEK(sale_time)");
$weeklySales = $weeklySalesResult ? $weeklySalesResult->fetch_all(MYSQLI_ASSOC) : [];

// Fetch low stock items
$lowStockResult = $conn->query("SELECT name, quantity_on_hand, reorder_level FROM inventory WHERE quantity_on_hand <= reorder_level ORDER BY quantity_on_hand ASC");
$lowStockItems = $lowStockResult ? $lowStockResult->fetch_all(MYSQLI_ASSOC) : [];

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>POS Dashboard</title>
<link href="./output.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>
<body class="bg-gray-100 overflow-hidden">

<script>
function openLogoutModal() {
    document.getElementById('logoutModal').classList.remove('hidden');
    document.getElementById('logoutModal').classList.add('flex');
}
function closeLogoutModal() {
    document.getElementById('logoutModal').classList.add('hidden');
    document.getElementById('logoutModal').classList.remove('flex');
}
function openLowStockModal() {
    document.getElementById('lowStockModal').classList.remove('hidden');
    document.getElementById('lowStockModal').classList.add('flex');
}
function closeLowStockModal() {
    document.getElementById('lowStockModal').classList.add('hidden');
    document.getElementById('lowStockModal').classList.remove('flex');
}
function openMaterialsModal() {
    document.getElementById('materialsModal').classList.remove('hidden');
    document.getElementById('materialsModal').classList.add('flex');
}
function closeMaterialsModal() {
    document.getElementById('materialsModal').classList.add('hidden');
    document.getElementById('materialsModal').classList.remove('flex');
}
</script>

<div class="flex h-screen">
    <!-- Sidebar -->
    <aside class="fixed left-0 top-0 w-64 h-screen bg-gray-900 text-white flex flex-col z-10">
        <!-- Logo -->
        <div class="p-4 border-b border-gray-800 flex items-center justify-between">
            <img src="http://localhost/SOFT_ENGINEER_FINAL/src/uploads/6953ada04e803.jpg" alt="Logo" class="h-8 w-auto">
            <span class="text-xl font-bold">Admin</span>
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
            <div class="space-y-4">
                <!-- Dashboard -->
                <a href="#" id="sidebar-dashboard" class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg bg-gray-800 text-white group hover:bg-gray-700">
                    <svg class="h-5 w-5 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Dashboard
                </a>

                <!-- Reports -->
                <a href="reports.php" class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white group">
                    <svg class="h-5 w-5 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Reports
                </a>

                <!-- Inventory -->
                <a href="inventory.php" class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white group">
                    <svg class="h-5 w-5 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2M4 13h2m8-5v2m-4-2v2" />
                    </svg>
                    Inventory
                </a>

                <!-- Preparation Queue -->
                <a href="preparation.php" class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white group">
                    <svg class="h-5 w-5 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4" />
                    </svg>
                    Preparation Queue
                </a>

                <!-- User Settings / Profile -->
                <a href="profile_settings.php" class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white group">
                    <svg class="h-5 w-5 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    User Settings / Profile
                </a>
            </div>
        </nav>

        <!-- Profile + Logout -->
        <div class="mt-auto p-4 border-t border-gray-800">
            <div class="flex items-center">
                <img class="h-8 w-8 rounded-full" src="<?= $user['profile_image'] ?: 'https://www.shutterstock.com/image-vector/user-profile-icon-vector-avatar-600nw-2220431045.jpg' ?>" alt="">
                <div class="ml-3">
                    <p class="text-sm font-medium text-white"><?= htmlspecialchars($user['full_name']) ?></p>
                    <p class="text-xs text-gray-400"><?= htmlspecialchars($user['user_type']) ?></p>
                </div>
            </div>
            <button onclick="openLogoutModal()" class="w-full bg-red-500 hover:bg-red-600 text-white p-2 mt-3 rounded text-sm font-medium">Logout</button>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 ml-64 p-6 bg-gray-100 overflow-y-auto">

      <!-- Dashboard Panel -->
<div id="dashboard-panel" class="dashboard-panel">
    <!-- Dashboard Charts Section -->
    <div class="mt-8 grid grid-cols-1 xl:grid-cols-3 gap-8">
        <!-- Sales Chart - Takes up 2 columns -->
        <div class="xl:col-span-2 bg-white rounded-xl shadow-lg p-8">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-3xl font-bold text-gray-800">Sales Analytics</h2>
                <select id="dashboardSalesChartPeriod" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm font-medium">
                    <option value="daily">Daily</option>
                    <option value="weekly">Weekly</option>
                    <option value="monthly" selected>Monthly</option>
                </select>
            </div>
            <div class="relative">
                <canvas id="dashboardSalesChart" class="w-full h-[500px]"></canvas>
            </div>
        </div>

        <!-- Sales Overview - Takes up 1 column -->
        <div class="bg-white rounded-xl shadow-lg p-8">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-3xl font-bold text-gray-800">Sales Overview</h2>
                <div class="flex items-center space-x-2">
                    <div class="w-4 h-4 bg-blue-500 rounded-full"></div>
                    <span class="text-sm font-medium text-gray-600">Current Period</span>
                </div>
            </div>
            <div class="space-y-8">
                <div class="flex items-center justify-between p-6 bg-gradient-to-r from-blue-50 to-blue-100 rounded-xl border border-blue-200">
                    <div>
                        <p class="text-sm font-semibold text-gray-700 mb-1">Total Sales</p>
                        <p class="text-4xl font-bold text-blue-600">₱<?php echo number_format($salesTotal, 2); ?></p>
                    </div>
                    <svg class="w-12 h-12 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                    </svg>
                </div>
                <div class="flex items-center justify-between p-6 bg-gradient-to-r from-green-50 to-green-100 rounded-xl border border-green-200 relative">
                    <div>
                        <p class="text-sm font-semibold text-gray-700 mb-1">Materials in Stock</p>
                        <p class="text-4xl font-bold text-green-600"><?php echo number_format($productsStock); ?></p>
                    </div>
                    <div class="flex items-center space-x-3">
                        <svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                        <!-- Notification Badge -->
                        <button onclick="openMaterialsModal()" class="relative p-3 bg-green-600 text-white rounded-full hover:bg-green-700 transition-all duration-200 transform hover:scale-105">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5zM4.868 12.683A17.925 17.925 0 0112 21c7.962 0 12-1.21 12-2.683m-12 2.683a17.925 17.925 0 01-7.132-8.317M12 21V9m0 0l-4 4m4-4l4 4"></path>
                            </svg>
                            <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-6 w-6 flex items-center justify-center font-bold">!</span>
                        </button>
                    </div>
                </div>
                <div class="flex items-center justify-between p-6 bg-gradient-to-r from-purple-50 to-purple-100 rounded-xl border border-purple-200">
                    <div>
                        <p class="text-sm font-semibold text-gray-700 mb-1">Active Users</p>
                        <p class="text-4xl font-bold text-purple-600"><?php echo number_format($activeUsers); ?></p>
                    </div>
                    <svg class="w-12 h-12 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>




</div>


        </div>

        <!-- Analytics Panels -->
        <div id="analytics-panels" class="mt-6">
            <div id="overview-panel" class="analytics-panel hidden p-6 bg-white rounded-lg shadow-md">
                <h2 class="text-lg font-medium text-gray-800">Overview</h2>
                <p class="text-gray-600 mt-2">This panel shows a quick overview of your sales, users, and products.</p>
                <canvas id="overviewChart" class="mt-4"></canvas>
            </div>
            <div id="reports-panel" class="analytics-panel hidden p-6 bg-white rounded-lg shadow-md">
                <h2 class="text-lg font-medium text-gray-800">Reports</h2>
                <p class="text-gray-600 mt-2">Generate and view detailed reports of sales, transactions, and inventory.</p>
                <table class="mt-4 w-full text-left border border-gray-200 rounded">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 border-b">Date</th>
                            <th class="px-4 py-2 border-b">Sales</th>
                            <th class="px-4 py-2 border-b">Transactions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="px-4 py-2 border-b">2026-01-01</td>
                            <td class="px-4 py-2 border-b">$1,200</td>
                            <td class="px-4 py-2 border-b">15</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2 border-b">2026-01-02</td>
                            <td class="px-4 py-2 border-b">$950</td>
                            <td class="px-4 py-2 border-b">12</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div id="statistics-panel" class="analytics-panel hidden p-6 bg-white rounded-lg shadow-md">
                <h2 class="text-lg font-medium text-gray-800">Statistics</h2>
                <p class="text-gray-600 mt-2">Visualize trends and statistics with charts and graphs.</p>
                <canvas id="statisticsChart" class="mt-4"></canvas>
            </div>
        </div>

    </main>
</div>

<!-- Logout Modal -->
<div id="logoutModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white p-6 rounded-xl w-96 text-center shadow-lg">
        <h2 class="text-2xl font-bold mb-4 text-gray-800">Confirm Logout</h2>
        <p class="mb-6 text-gray-600">Are you sure you want to logout?</p>
        <div class="flex justify-center space-x-4">
            <button onclick="closeLogoutModal()" class="px-4 py-2 rounded bg-gray-300 hover:bg-gray-400">Cancel</button>
            <form method="POST" action="logout.php">
                <button type="submit" class="px-4 py-2 rounded bg-red-500 hover:bg-red-600 text-white">Logout</button>
            </form>
        </div>
    </div>
</div>

<!-- Low Stock Modal -->
<div id="lowStockModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white p-6 rounded-xl w-full max-w-2xl mx-4 shadow-lg max-h-[80vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Low Stock Alert</h2>
            <button onclick="closeLowStockModal()" class="text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
        </div>

        <p class="text-gray-600 mb-4">The following items are running low on stock and need attention:</p>

        <?php if (!empty($lowStockItems)): ?>
            <div class="space-y-3 mb-6">
                <?php foreach ($lowStockItems as $item): ?>
                    <div class="flex items-center justify-between p-4 bg-red-50 border border-red-200 rounded-lg">
                        <div>
                            <h3 class="font-semibold text-red-800"><?php echo htmlspecialchars($item['name']); ?></h3>
                            <p class="text-sm text-red-600">
                                Current Stock: <?php echo $item['quantity_on_hand']; ?> |
                                Reorder Level: <?php echo $item['reorder_level']; ?>
                            </p>
                        </div>
                        <div class="text-red-600 font-bold">
                            <?php echo $item['quantity_on_hand'] - $item['reorder_level']; ?> below reorder level
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-8">
                <svg class="mx-auto h-12 w-12 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-green-800">All items are well stocked!</h3>
                <p class="mt-1 text-sm text-green-600">No items are below their reorder levels.</p>
            </div>
        <?php endif; ?>

        <div class="flex justify-end space-x-4">
            <button onclick="closeLowStockModal()" class="px-4 py-2 rounded bg-gray-300 hover:bg-gray-400">Close</button>
            <a href="inventory.php" class="px-4 py-2 rounded bg-blue-500 hover:bg-blue-600 text-white inline-block">Go to Inventory</a>
        </div>
    </div>
</div>

<!-- Materials Modal -->
<div id="materialsModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white p-6 rounded-xl w-full max-w-4xl mx-4 shadow-lg max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Materials Inventory</h2>
            <button onclick="closeMaterialsModal()" class="text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
        </div>

        <div class="mb-4">
            <p class="text-gray-600">Manage your materials stock and view current inventory levels.</p>
        </div>

        <!-- Materials Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-200 rounded-lg">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Material</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Reorder Level</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200" id="materialsTableBody">
                    <!-- Sample data - in real implementation this would be populated via JavaScript -->
                    <tr>
                        <td class="px-4 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">Sample Material 1</div>
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">150</div>
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">50</div>
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                In Stock
                            </span>
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                            <button class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</button>
                            <button class="text-red-600 hover:text-red-900">Delete</button>
                        </td>
                    </tr>
                    <tr>
                        <td class="px-4 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">Sample Material 2</div>
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">25</div>
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">30</div>
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                Low Stock
                            </span>
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                            <button class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</button>
                            <button class="text-red-600 hover:text-red-900">Delete</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="flex justify-end space-x-4 mt-6">
            <button onclick="closeMaterialsModal()" class="px-4 py-2 rounded bg-gray-300 hover:bg-gray-400">Close</button>
            <a href="inventory.php?tab=materials" class="px-4 py-2 rounded bg-blue-500 hover:bg-blue-600 text-white inline-block">Go to Full Inventory</a>
        </div>
    </div>
</div>

<script>
    // Dropdown toggle
    document.querySelectorAll('button[aria-controls]').forEach(button => {
        button.addEventListener('click', () => {
            const isExpanded = button.getAttribute('aria-expanded') === 'true';
            const dropdown = document.getElementById(button.getAttribute('aria-controls'));
            button.setAttribute('aria-expanded', !isExpanded);
            dropdown.classList.toggle('hidden');
            button.querySelector('svg:last-child').classList.toggle('rotate-180');
        });
    });

    // Sidebar Dashboard click
    document.getElementById('sidebar-dashboard').addEventListener('click', e => {
        e.preventDefault();
        document.getElementById('dashboard-panel').classList.remove('hidden');
        document.querySelectorAll('.analytics-panel').forEach(panel => panel.classList.add('hidden'));
    });

    // Analytics content switching
    document.querySelectorAll('#analytics-dropdown a').forEach(link => {
        link.addEventListener('click', e => {
            e.preventDefault();
            document.getElementById('dashboard-panel').classList.add('hidden');
            document.querySelectorAll('.analytics-panel').forEach(panel => panel.classList.add('hidden'));
            const text = link.textContent.trim().toLowerCase();
            if(text === 'overview') document.getElementById('overview-panel').classList.remove('hidden');
            if(text === 'reports') document.getElementById('reports-panel').classList.remove('hidden');
            if(text === 'statistics') document.getElementById('statistics-panel').classList.remove('hidden');
        });
    });

    // Charts
    const overviewChart = new Chart(document.getElementById('overviewChart'), {
        type: 'bar',
        data: {
            labels: ['Sales', 'Users', 'Products'],
            datasets: [{ label: 'Overview Data', data: [12345, 34, 128], backgroundColor: ['#6366F1','#EC4899','#F59E0B'] }]
        },
        options: { responsive: true }
    });

    const statisticsChart = new Chart(document.getElementById('statisticsChart'), {
        type: 'line',
        data: { labels:['Jan','Feb','Mar','Apr'], datasets:[{label:'Monthly Sales', data:[1200,1500,900,1300], borderColor:'#6366F1', backgroundColor:'rgba(99,102,241,0.2)', tension:0.4}] },
        options: { responsive:true }
    });

    // Dynamic Sales Chart for Dashboard
    const monthlySalesData = <?php echo json_encode($monthlySales); ?>;
    const dailySalesData = <?php echo json_encode($dailySales); ?>;
    const weeklySalesData = <?php echo json_encode($weeklySales); ?>;

    let dashboardSalesChart;

    function createDashboardChart(period) {
        let labels = [];
        let data = [];
        let label = '';

        switch(period) {
            case 'daily':
                if (dailySalesData.length > 0) {
                    labels = dailySalesData.map(item => new Date(item.date).toLocaleDateString());
                    data = dailySalesData.map(item => parseFloat(item.total));
                } else {
                    // Sample daily data for current month
                    const today = new Date();
                    const daysInMonth = new Date(today.getFullYear(), today.getMonth() + 1, 0).getDate();
                    labels = Array.from({length: daysInMonth}, (_, i) => {
                        const date = new Date(today.getFullYear(), today.getMonth(), i + 1);
                        return date.toLocaleDateString();
                    });
                    data = Array.from({length: daysInMonth}, () => Math.floor(Math.random() * 5000) + 1000);
                }
                label = 'Daily Sales (₱)';
                break;
            case 'weekly':
                if (weeklySalesData.length > 0) {
                    labels = weeklySalesData.map(item => `Week ${item.week}`);
                    data = weeklySalesData.map(item => parseFloat(item.total));
                } else {
                    // Sample weekly data for current year
                    labels = Array.from({length: 52}, (_, i) => `Week ${i + 1}`);
                    data = Array.from({length: 52}, () => Math.floor(Math.random() * 25000) + 5000);
                }
                label = 'Weekly Sales (₱)';
                break;
            case 'monthly':
            default:
                if (monthlySalesData.length > 0) {
                    labels = monthlySalesData.map(item => {
                        const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                        return monthNames[item.month - 1];
                    });
                    data = monthlySalesData.map(item => parseFloat(item.total));
                } else {
                    // Sample monthly data
                    labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                    data = [12000, 15000, 18000, 14000, 16000, 19000, 22000, 17000, 20000, 23000, 21000, 25000];
                }
                label = 'Monthly Sales (₱)';
                break;
        }

        const ctx = document.getElementById('dashboardSalesChart').getContext('2d');

        if (dashboardSalesChart) {
            dashboardSalesChart.destroy();
        }

        dashboardSalesChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: label,
                    data: data,
                    borderColor: '#3B82F6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '₱' + value.toLocaleString();
                            }
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    }
                }
            }
        });
    }

    // Initialize with monthly data
    createDashboardChart('monthly');

    // Handle period change
    document.getElementById('dashboardSalesChartPeriod').addEventListener('change', function() {
        createDashboardChart(this.value);
    });



    function updateDashboard(){
    fetch('dashboard_data.php')
    .then(res => res.json())
    .then(data => {
        const cards = document.querySelectorAll("#dashboard-panel .grid > div");
        cards[0].querySelector('p').innerText = `₱${Number(data.salesTotal).toLocaleString()}`;
        cards[1].querySelector('p').innerText = `${data.productsStock} Items`;
        cards[2].querySelector('p').innerText = `${data.activeUsers} Users`;

        // Note: Chart updates are handled by the period selector, not here
    });
}

// Optional: refresh every 5 seconds
setInterval(updateDashboard, 5000);
</script>
</body>
</html>
