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
$result = $conn->query("SELECT SUM(stock) AS total_stock FROM inventory");
$productsStock = ($result) ? $result->fetch_assoc()['total_stock'] : 0;

// Active Users
$result = $conn->query("SELECT COUNT(*) AS total_users FROM users WHERE user_type='customer'");
$activeUsers = ($result) ? $result->fetch_assoc()['total_users'] : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>POS Dashboard</title>
<link href="./output.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100">

<script>
function openLogoutModal() {
    document.getElementById('logoutModal').classList.remove('hidden');
    document.getElementById('logoutModal').classList.add('flex');
}
function closeLogoutModal() {
    document.getElementById('logoutModal').classList.add('hidden');
    document.getElementById('logoutModal').classList.remove('flex');
}
</script>

<div class="flex h-screen">
    <!-- Sidebar -->
    <aside class="w-64 bg-gray-900 text-white flex flex-col">
        <!-- Logo -->
        <div class="p-4 border-b border-gray-800 flex items-center justify-between">
            <img src="https://scontent.fdvo1-1.fna.fbcdn.net/v/t39.30808-6/536171721_2086561188498628_7779693121717112883_n.jpg?_nc_cat=105&ccb=1-7&_nc_sid=6ee11a&_nc_eui2=AeEFrWFZtRC7n1zaQMVH6zX1dN62u08xIzh03ra7TzEjOGFxMRwvolw1sEVtZkWNsT2deM1kQClfpIqa1dFpb9fO&_nc_ohc=vT3Dg0DGzhwQ7kNvwEXlz7n&_nc_oc=AdkQIz0Y2v4GfF5eqU1rINocbPd1Xzn3bPnQjHMXlqx3g-SjfVNrANnazFO1p5T0c38&_nc_zt=23&_nc_ht=scontent.fdvo1-1.fna&_nc_gid=qoRTY7u2XxwDmWGacEznnQ&oh=00_AfmtSjvmKgVa2YW3UGw-CnkRFioQWN7yuxLwCe9S3u9TcA&oe=695805B3" alt="Logo" class="h-8 w-auto">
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

                <!-- Analytics Dropdown -->
                <div class="space-y-1">
                    <button class="w-full flex items-center justify-between px-4 py-2.5 text-sm font-medium rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white focus:outline-none" aria-expanded="false" aria-controls="analytics-dropdown">
                        <div class="flex items-center">
                            <svg class="h-5 w-5 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                            Analytics
                        </div>
                        <svg class="ml-2 h-5 w-5 transform transition-transform duration-200" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                    <div class="hidden space-y-1 pl-11" id="analytics-dropdown">
                        <a href="#" class="group flex items-center px-4 py-2 text-sm text-gray-300 rounded-md hover:bg-gray-700 hover:text-white">Overview</a>
                        <a href="#" class="group flex items-center px-4 py-2 text-sm text-gray-300 rounded-md hover:bg-gray-700 hover:text-white">Reports</a>
                        <a href="#" class="group flex items-center px-4 py-2 text-sm text-gray-300 rounded-md hover:bg-gray-700 hover:text-white">Statistics</a>
                    </div>
                </div>

                <!-- Team Dropdown -->
                <div class="space-y-1">
                    <button class="w-full flex items-center justify-between px-4 py-2.5 text-sm font-medium rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white focus:outline-none" aria-expanded="false" aria-controls="team-dropdown">
                        <div class="flex items-center">
                            <svg class="h-5 w-5 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            Team
                        </div>
                        <svg class="ml-2 h-5 w-5 transform transition-transform duration-200" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                    <div class="hidden space-y-1 pl-11" id="team-dropdown">
                        <a href="#" class="group flex items-center px-4 py-2 text-sm text-gray-300 rounded-md hover:bg-gray-700 hover:text-white">Members</a>
                        <a href="#" class="group flex items-center px-4 py-2 text-sm text-gray-300 rounded-md hover:bg-gray-700 hover:text-white">Calendar</a>
                        <a href="#" class="group flex items-center px-4 py-2 text-sm text-gray-300 rounded-md hover:bg-gray-700 hover:text-white">Settings</a>
                    </div>
                </div>

                <!-- Other Links -->
                <a href="#" class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white group">
                    <svg class="h-5 w-5 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                    </svg>
                    Projects
                </a>
                <a href="#" class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white group">
                    <svg class="h-5 w-5 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Calendar
                </a>
                <a href="#" class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white group">
                    <svg class="h-5 w-5 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Documents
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
                    <a href="profile_settings.php" class="text-red-500 text-xs hover:underline">Edit Profile</a>
                </div>
            </div>
            <button onclick="openLogoutModal()" class="w-full bg-red-500 hover:bg-red-600 text-white p-2 mt-3 rounded text-sm font-medium">Logout</button>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-6 bg-gray-100 overflow-y-auto">

      <!-- Dashboard Panel -->
<div id="dashboard-panel" class="dashboard-panel">
    <!-- Dashboard Header Banner -->
    <div class="bg-indigo-600 text-white rounded-lg p-6 shadow-md flex flex-col md:flex-row justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold">Welcome, <?= htmlspecialchars($user['full_name']) ?>!</h1>
            <p class="mt-1 text-indigo-200">Here's your dashboard summary for today</p>
        </div>

    <div class="p-6 bg-white rounded-lg shadow-md">
        <h2 class="text-lg font-medium text-gray-800">Total Sales</h2>
        <p class="text-gray-600 mt-2">₱0</p>
    </div>
    <div class="p-6 bg-white rounded-lg shadow-md">
        <h2 class="text-lg font-medium text-gray-800">Products in Stock</h2>
        <p class="text-gray-600 mt-2">₱0</p>
    </div>
    <div class="p-6 bg-white rounded-lg shadow-md">
        <h2 class="text-lg font-medium text-gray-800">Active Users</h2>
        <p class="text-gray-600 mt-2">₱0</p>
    </div>
</div>

    <!-- Dashboard Charts Section -->
    <div class="mt-6 grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow-md p-4">
            <h2 class="text-lg font-semibold text-gray-800 mb-2">Monthly Sales</h2>
            <canvas id="dashboardSalesChart"></canvas>
        </div>
        <div class="bg-white rounded-lg shadow-md p-4">
            <h2 class="text-lg font-semibold text-gray-800 mb-2">Active Users Growth</h2>
            <canvas id="dashboardUsersChart"></canvas>
        </div>
    </div>

    <!-- Quick Action Buttons -->
    <div class="mt-6 flex flex-wrap gap-4">
        <button class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg shadow transition">Add Product</button>
        <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg shadow transition">Generate Report</button>
        <button class="bg-yellow-400 hover:bg-yellow-500 text-white px-4 py-2 rounded-lg shadow transition">View Inventory</button>
    </div>
</div>

            <!-- Dashboard Charts -->
            <div class="mt-6 grid grid-cols-1 lg:grid-cols-2 gap-6">
                <canvas id="dashboardSalesChart" class="bg-white rounded-lg shadow-md p-4"></canvas>
                <canvas id="dashboardUsersChart" class="bg-white rounded-lg shadow-md p-4"></canvas>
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

    const dashboardSalesChart = new Chart(document.getElementById('dashboardSalesChart'), {
        type: 'line',
        data: { labels:['Jan','Feb','Mar','Apr'], datasets:[{label:'Sales', data:[1200,1500,900,1300], borderColor:'#6366F1', backgroundColor:'rgba(99,102,241,0.2)', tension:0.4}] },
        options: { responsive:true }
    });

    const dashboardUsersChart = new Chart(document.getElementById('dashboardUsersChart'), {
        type: 'bar',
        data: { labels:['Jan','Feb','Mar','Apr'], datasets:[{label:'New Users', data:[15,20,12,18], backgroundColor:'#EC4899'}] },
        options: { responsive:true }
    });

    function updateDashboard(){
    fetch('dashboard_data.php')
    .then(res => res.json())
    .then(data => {
        const cards = document.querySelectorAll("#dashboard-panel .grid > div");
        cards[0].querySelector('p').innerText = `₱${Number(data.salesTotal).toLocaleString()}`;
        cards[1].querySelector('p').innerText = `${data.productsStock} Items`;
        cards[2].querySelector('p').innerText = `${data.activeUsers} Users`;

        // Optional: update charts
        if (typeof dashboardSalesChart !== "undefined") {
            dashboardSalesChart.data.datasets[0].data = [data.salesTotal, 0, 0, 0];
            dashboardSalesChart.update();
        }
    });
}

// Optional: refresh every 5 seconds
setInterval(updateDashboard, 5000);
</script>
</body>
</html>
