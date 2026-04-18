<?php
<?php
include 'header.php';

// Report data
$salesResult = null;
$totalSales = 0;
$monthlySales = [];
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reports - POS Dashboard</title>
<link href="./output.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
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
</script>

<div class="flex h-screen">


    <!-- Main Content -->
    <main class="flex-1 ml-0 md:ml-64 p-6 bg-gray-100 overflow-y-auto">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">Reports</h1>
                <p class="mt-2 text-gray-600">Select report type and generate comprehensive business insights</p>
            </div>

            <!-- Report Selection Form -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                <h2 class="text-xl font-semibold text-gray-900 mb-6">Select Report Type</h2>
                <form method="POST" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Report Type</label>
                            <select name="report_type" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                <option value="">Select Report Type</option>
                                <option value="sales_summary">Sales Summary</option>
                                <option value="inventory_report">Inventory Report</option>
                                <option value="customer_report">Customer Report</option>
                                <option value="financial_report">Financial Report</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Date Range</label>
                            <select name="date_range" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                <option value="">Select Date Range</option>
                                <option value="today">Today</option>
                                <option value="week">This Week</option>
                                <option value="month">This Month</option>
                                <option value="quarter">This Quarter</option>
                                <option value="year">This Year</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" name="generate_report" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg shadow transition font-medium">
                            <svg class="h-5 w-5 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Generate Report
                        </button>
                    </div>
                </form>
            </div>

            <?php if (isset($_POST['generate_report'])): ?>
            <!-- Generated Report Display -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-semibold text-gray-900">
                        <?php
                        $reportType = $_POST['report_type'];
                        $dateRange = $_POST['date_range'];
                        $reportTitle = ucwords(str_replace('_', ' ', $reportType)) . ' - ' . ucwords($dateRange);
                        echo $reportTitle;
                        ?>
                    </h2>
                    <a href="index.php" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg shadow transition">
                        Back to Dashboard
                    </a>
                </div>

                <!-- Report Content Based on Type -->
                <?php if ($reportType === 'sales_summary'): ?>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h3 class="text-sm font-medium text-green-800">Total Sales</h3>
                        <p class="text-2xl font-bold text-green-900">₱<?php echo number_format($totalSales, 2); ?></p>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h3 class="text-sm font-medium text-blue-800">Total Transactions</h3>
                        <p class="text-2xl font-bold text-blue-900"><?php echo $salesResult ? $salesResult->num_rows : 0; ?></p>
                    </div>
                    <div class="bg-purple-50 p-4 rounded-lg">
                        <h3 class="text-sm font-medium text-purple-800">Average Sale</h3>
                        <p class="text-2xl font-bold text-purple-900">₱<?php echo $salesResult && $salesResult->num_rows > 0 ? number_format($totalSales / $salesResult->num_rows, 2) : '0.00'; ?></p>
                    </div>
                </div>



                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Sales</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-gray-200">
                                    <th class="text-left py-2 font-medium text-gray-700">Date</th>
                                    <th class="text-left py-2 font-medium text-gray-700">Amount</th>
                                    <th class="text-left py-2 font-medium text-gray-700">Items</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($salesResult): while($sale = $salesResult->fetch_assoc()): ?>
                                <tr class="border-b border-gray-100">
                                    <td class="py-2 text-gray-600"><?php echo date('M d, Y', strtotime($sale['sale_time'])); ?></td>
                                    <td class="py-2 font-medium text-gray-900">₱<?php echo number_format($sale['total'], 2); ?></td>
                                    <td class="py-2 text-gray-600"><?php echo $sale['items_count'] ?? 'N/A'; ?> items</td>
                                </tr>
                                <?php endwhile; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <?php elseif ($reportType === 'inventory_report'): ?>
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2M4 13h2m8-5v2m-4-2v2" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">Inventory Report</h3>
                    <p class="mt-1 text-sm text-gray-500">Detailed inventory analysis will be displayed here.</p>
                </div>

                <?php elseif ($reportType === 'customer_report'): ?>
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">Customer Report</h3>
                    <p class="mt-1 text-sm text-gray-500">Customer analytics and insights will be displayed here.</p>
                </div>

                <?php elseif ($reportType === 'financial_report'): ?>
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">Financial Report</h3>
                    <p class="mt-1 text-sm text-gray-500">Financial statements and analysis will be displayed here.</p>
                </div>
                <?php endif; ?>

                <!-- Export Options -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Export Options</h3>
                    <div class="flex flex-wrap gap-4">
                        <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg shadow transition">
                            <svg class="h-4 w-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Export PDF
                        </button>
                        <button class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg shadow transition">
                            <svg class="h-4 w-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Export Excel
                        </button>
                    </div>
                </div>
            </div>
            <?php endif; ?>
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
// Monthly Sales Chart
const monthlySalesData = <?php echo json_encode($monthlySales); ?>;
const ctx = document.getElementById('monthlySalesChart').getContext('2d');
const monthlySalesChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: monthlySalesData.map(item => {
            const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            return monthNames[item.month - 1];
        }),
        datasets: [{
            label: 'Monthly Sales (₱)',
            data: monthlySalesData.map(item => item.total),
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
</script>
</body>
</html>
