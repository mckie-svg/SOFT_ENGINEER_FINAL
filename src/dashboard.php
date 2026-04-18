<?php
// Include shared header (contains session check, user data, sidebar)
include 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - Black Paprika</title>
<link href="./output.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100">



<div class="flex h-screen">


    <!-- Main Content -->
    <main class="flex-1 p-6 bg-gray-100 overflow-y-auto ml-0 md:ml-64 pt-0 md:pt-0">

      <!-- Dashboard Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Welcome, <?= htmlspecialchars($user['full_name']) ?>!</h1>
        <p class="mt-2 text-gray-600">Dashboard overview and quick stats</p>
    </div>

    <!-- Stats Cards - Load from dashboard_data.php -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8" id="stats-grid">
        <div class="p-6 bg-white rounded-lg shadow-md">
            <h2 class="text-lg font-medium text-gray-800 mb-1">Total Sales</h2>
            <p class="text-2xl font-bold text-green-600 mb-1" id="sales-total">₱0</p>
            <p class="text-sm text-gray-500">All time</p>
        </div>
        <div class="p-6 bg-white rounded-lg shadow-md">
            <h2 class="text-lg font-medium text-gray-800 mb-1">Products in Stock</h2>
            <p class="text-2xl font-bold text-blue-600 mb-1" id="stock-total">0</p>
            <p class="text-sm text-gray-500">Current inventory</p>
        </div>
        <div class="p-6 bg-white rounded-lg shadow-md">
            <h2 class="text-lg font-medium text-gray-800 mb-1">Active Users</h2>
            <p class="text-2xl font-bold text-purple-600 mb-1" id="users-total">0</p>
            <p class="text-sm text-gray-500">Registered customers</p>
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

<script>
// Update dashboard stats from dashboard_data.php
function updateDashboardStats() {
    fetch('dashboard_data.php')
    .then(res => res.json())
    .then(data => {
        document.getElementById('sales-total').textContent = `₱${Number(data.salesTotal).toLocaleString()}`;
        document.getElementById('stock-total').textContent = data.productsStock.toLocaleString();
        document.getElementById('users-total').textContent = data.activeUsers.toLocaleString();
    }).catch(err => console.error('Stats update failed:', err));
}

// Load on page load and refresh every 30 seconds
updateDashboardStats();
setInterval(updateDashboardStats, 30000);
</script>
</body>
</html>
