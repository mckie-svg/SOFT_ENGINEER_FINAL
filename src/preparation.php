<?php
<?php
include 'db_connect.php';
include 'header.php';

// Create preparation_queue table if it doesn't exist
$createTableQuery = "
CREATE TABLE IF NOT EXISTS preparation_queue (
    id INT PRIMARY KEY AUTO_INCREMENT,
    material_id VARCHAR(50) NOT NULL,
    quantity INT NOT NULL,
    status ENUM('pending', 'in_progress', 'ready') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    completed_at TIMESTAMP NULL,
    FOREIGN KEY (material_id) REFERENCES materials(id) ON DELETE CASCADE
)";

if (!$conn->query($createTableQuery)) {
    die("Error creating table: " . $conn->error);
}

// Handle preparation actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['start_preparation'])) {
        $materials = $_POST['materials'] ?? [];
        $quantities = $_POST['quantities'] ?? [];

        foreach ($materials as $index => $material_id) {
            $quantity = $quantities[$index] ?? 0;

            // Check if material exists and has enough stock
            $stmt = $conn->prepare("SELECT stock, name FROM materials WHERE id = ?");
            $stmt->bind_param("s", $material_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $material = $result->fetch_assoc();

            if ($material && $material['stock'] >= $quantity) {
                // Insert into preparation_queue
                $stmt = $conn->prepare("INSERT INTO preparation_queue (material_id, quantity, status, created_at) VALUES (?, ?, 'in_progress', NOW())");
                $stmt->bind_param("si", $material_id, $quantity);
                $stmt->execute();
                $prep_id = $conn->insert_id;
                $stmt->close();
                if(isset($_POST['ajax'])){
                    echo json_encode(['id' => $prep_id, 'material_id' => $material_id, 'name' => $material['name'], 'quantity' => $quantity, 'created_at' => date('Y-m-d H:i:s')]);
                    exit;
                }
            }
        }
    } elseif (isset($_POST['complete_preparation'])) {
        $prep_id = $_POST['prep_id'];

        // Get preparation details
        $stmt = $conn->prepare("SELECT material_id, quantity FROM preparation_queue WHERE id = ?");
        $stmt->bind_param("i", $prep_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $prep = $result->fetch_assoc();

        if ($prep) {
            // Reduce material stock
            $stmt = $conn->prepare("UPDATE materials SET stock = stock - ? WHERE id = ?");
            $stmt->bind_param("ii", $prep['quantity'], $prep['material_id']);
            $stmt->execute();

            // Update preparation status
            $stmt = $conn->prepare("UPDATE preparation_queue SET status = 'ready', completed_at = NOW() WHERE id = ?");
            $stmt->bind_param("i", $prep_id);
            $stmt->execute();
            $stmt->close();
        }
    } elseif (isset($_POST['serve_product'])) {
        $prep_id = $_POST['serve_prep_id'];

        // Get served item details before deleting
        $stmt = $conn->prepare("SELECT pq.*, m.name FROM preparation_queue pq JOIN materials m ON pq.material_id = m.id WHERE pq.id = ?");
        $stmt->bind_param("i", $prep_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $served_item = $result->fetch_assoc();
        $stmt->close();

        // Remove the item from preparation queue (served)
        $stmt = $conn->prepare("DELETE FROM preparation_queue WHERE id = ?");
        $stmt->bind_param("i", $prep_id);
        $stmt->execute();
        $stmt->close();

        // Store served item in session for report
        $_SESSION['last_served'] = $served_item;
    } elseif (isset($_POST['delete_report'])) {
        unset($_SESSION['last_served']);
    }
}

// Fetch preparation data
$pending = $conn->query("SELECT pq.*, m.name, m.stock FROM preparation_queue pq JOIN materials m ON pq.material_id = m.id WHERE pq.status = 'pending' ORDER BY pq.created_at ASC");
if (!$pending) $pending = $conn->query("SELECT * FROM preparation_queue WHERE 1=0"); // Empty result set

$in_progress = $conn->query("SELECT pq.*, m.name, m.stock FROM preparation_queue pq JOIN materials m ON pq.material_id = m.id WHERE pq.status = 'in_progress' ORDER BY pq.created_at ASC");
if (!$in_progress) $in_progress = $conn->query("SELECT * FROM preparation_queue WHERE 1=0"); // Empty result set

$ready = $conn->query("SELECT pq.*, m.name FROM preparation_queue pq JOIN materials m ON pq.material_id = m.id WHERE pq.status = 'ready' ORDER BY pq.completed_at DESC");
if (!$ready) $ready = $conn->query("SELECT * FROM preparation_queue WHERE 1=0"); // Empty result set

// Fetch materials for selection
$materials = $conn->query("SELECT * FROM materials WHERE stock > 0 ORDER BY name ASC");
if (!$materials) $materials = $conn->query("SELECT * FROM materials WHERE 1=0"); // Empty result set
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preparation Queue</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://unpkg.com/html5-qrcode"></script>
</head>
<body class="bg-gray-100 overflow-hidden">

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
                <a href="index.php" class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white group">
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
                <a href="preparation.php" class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg bg-gray-800 text-white group hover:bg-gray-700">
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
                <img class="h-8 w-8 rounded-full" src="https://www.shutterstock.com/image-vector/user-profile-icon-vector-avatar-600nw-2220431045.jpg" alt="">
                <div class="ml-3">
                    <p class="text-sm font-medium text-white">Admin</p>
                    <p class="text-xs text-gray-400">Manager</p>
                </div>
            </div>
            <button onclick="openLogoutModal()" class="w-full bg-red-500 hover:bg-red-600 text-white p-2 mt-3 rounded text-sm font-medium">Logout</button>
        </div>

    </aside>
<!-- Scan Modal (Moved to correct location) -->
<div id="scanModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white p-6 rounded-xl w-full max-w-md text-center shadow-lg">
        <h2 class="text-2xl font-bold mb-4 text-gray-800">Scan Product Barcode</h2>
        
        <div id="scanChoices">
            <p class="mb-6 text-gray-600">Align the barcode within the frame to identify the material.</p>
            <div class="flex justify-center space-x-4">
                <button onclick="scanWithCamera()" class="px-6 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium transition">Open Scanner</button>
                <button onclick="closeScanModal()" class="px-6 py-2 rounded-lg bg-gray-300 hover:bg-gray-400 font-medium transition">Cancel</button>
            </div>
        </div>

        <div id="cameraScanner" class="hidden">
            <div id="reader" class="w-full"></div>
            <div id="scanStatus" class="mt-3 p-2 bg-gray-50 rounded-lg text-xs font-mono uppercase tracking-widest text-gray-500 border border-gray-200">System Ready: Awaiting Input...</div>
            <button onclick="stopCamera()" class="mt-4 px-4 py-2 rounded bg-red-500 hover:bg-red-600 text-white">Cancel</button>
        </div>
    </div>
</div>


    <!-- Main Content -->
    <main class="flex-1 ml-64 p-6 bg-gray-100 overflow-y-auto">

<!-- Add Preparation Form -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-semibold text-gray-800">Start New Preparation</h2>
        <button onclick="openScanModal()" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition flex items-center">
            <svg class="h-5 w-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            Scan Material
        </button>
    </div>

    <form method="POST">
        <div id="materialsContainer">
            <!-- Initial material row -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end material-row">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Material</label>
                    <select name="materials[]" required class="w-full border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        <option value="">Select Material</option>
                        <?php $materials->data_seek(0); while($mat = $materials->fetch_assoc()): ?>
                            <option value="<?= $mat['id'] ?>"><?= htmlspecialchars($mat['name']) ?> (Stock: <?= $mat['stock'] ?>)</option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                    <input type="number" name="quantities[]" min="1" required class="w-full border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                </div>
                <div class="md:col-span-2 flex items-end">
                    <button type="button" onclick="addMaterialRow()" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 transition mr-2">Add Material</button>
                </div>
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" name="start_preparation" class="bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700 transition">Start Preparation</button>
        </div>
    </form>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Pending Orders -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
            <svg class="h-5 w-5 mr-2 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            Pending Orders
        </h3>
        <div class="space-y-3">
            <?php if($pending->num_rows > 0): ?>
                <?php while($item = $pending->fetch_assoc()): ?>
                    <div class="border border-gray-200 rounded p-3">
                        <div class="flex justify-between items-start">
                            <div>
                                <h4 class="font-medium text-gray-800"><?= htmlspecialchars($item['name']) ?></h4>
                                <p class="text-sm text-gray-600">Quantity: <?= $item['quantity'] ?></p>
                                <p class="text-xs text-gray-500">Requested: <?= date('M d, H:i', strtotime($item['created_at'])) ?></p>
                            </div>
                            <form method="POST" class="inline">
                                <input type="hidden" name="prep_id" value="<?= $item['id'] ?>">
                                <button type="submit" name="complete_preparation" class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700 transition">Complete</button>
                            </form>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-gray-500 text-center py-4">No pending orders</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- In-Progress -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
            <svg class="h-5 w-5 mr-2 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>
            In-Progress
        </h3>
        <div class="space-y-3">
            <?php if($in_progress->num_rows > 0): ?>
                <?php while($item = $in_progress->fetch_assoc()): ?>
                    <div class="border border-gray-200 rounded p-3">
                        <div class="flex justify-between items-start">
                            <div>
                                <h4 class="font-medium text-gray-800"><?= htmlspecialchars($item['name']) ?></h4>
                                <p class="text-sm text-gray-600">Quantity: <?= $item['quantity'] ?></p>
                                <p class="text-xs text-gray-500">Started: <?= date('M d, H:i', strtotime($item['created_at'])) ?></p>
                            </div>
                            <form method="POST" class="inline">
                                <input type="hidden" name="prep_id" value="<?= $item['id'] ?>">
                                <button type="submit" name="complete_preparation" class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700 transition">Complete</button>
                            </form>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-gray-500 text-center py-4">Nothing in progress</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Ready for Serving -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
            <svg class="h-5 w-5 mr-2 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            Ready for Serving
        </h3>
        <div class="space-y-3">
            <?php if($ready->num_rows > 0): ?>
                <?php while($item = $ready->fetch_assoc()): ?>
                    <div class="border border-gray-200 rounded p-3">
                        <div class="flex justify-between items-start">
                            <div>
                                <h4 class="font-medium text-gray-800"><?= htmlspecialchars($item['name']) ?></h4>
                                <p class="text-sm text-gray-600">Quantity: <?= $item['quantity'] ?></p>
                                <p class="text-xs text-gray-500">Completed: <?= date('M d, H:i', strtotime($item['completed_at'])) ?></p>
                            </div>
                            <button onclick="openServeModal(<?= $item['id'] ?>, '<?= htmlspecialchars($item['name']) ?>')" class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700 transition">Ready to Serve</button>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-gray-500 text-center py-4">Nothing ready</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Materials Link -->
<div class="mt-6 bg-white rounded-lg shadow-md p-6">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">Materials Inventory</h3>
    <p class="text-gray-600 mb-4">Manage your materials stock and view current inventory levels.</p>
    <a href="inventory.php?tab=materials" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition">View Materials</a>
</div>

<!-- Automatic Reports -->
<?php if (isset($_SESSION['last_served'])): ?>
<div class="mt-6 bg-white rounded-lg shadow-md p-6">
    <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center justify-between">
        <span>Last Served Item Report</span>
        <div class="flex items-center space-x-2">
            <button type="button" onclick="selectAllReports()" class="bg-blue-500 text-white px-3 py-1 rounded text-sm hover:bg-blue-600">Select All</button>
            <button type="button" onclick="deleteSelectedReports()" class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">Delete Selected</button>
        </div>
    </h3>
    <div class="space-y-3">
        <div class="bg-green-50 border border-green-200 rounded p-4 flex items-start space-x-3">
            <input type="checkbox" class="report-checkbox mt-1" value="0" id="report-0">
            <div class="flex-1">
                <div class="flex items-center mb-2">
                    <svg class="h-5 w-5 text-green-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="font-medium text-green-800">Item Served Successfully</span>
                </div>
                <div class="text-sm text-gray-600">
                    <p><strong>Material:</strong> <?= htmlspecialchars($_SESSION['last_served']['name']) ?></p>
                    <p><strong>Quantity:</strong> <?= $_SESSION['last_served']['quantity'] ?></p>
                    <p><strong>Served At:</strong> <?= date('M d, Y H:i:s', strtotime($_SESSION['last_served']['completed_at'])) ?></p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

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

<!-- Serve Modal -->
<div id="serveModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white p-6 rounded-xl w-96 text-center shadow-lg">
        <h2 class="text-2xl font-bold mb-4 text-gray-800">Serve Product</h2>
        <p class="mb-6 text-gray-600">Do you want to serve <span id="serveProductName"></span>?</p>
        <div class="flex justify-center space-x-4">
            <button onclick="closeServeModal()" class="px-4 py-2 rounded bg-gray-300 hover:bg-gray-400">No</button>
            <form method="POST" class="inline">
                <input type="hidden" name="serve_prep_id" id="servePrepId">
                <button type="submit" name="serve_product" class="px-4 py-2 rounded bg-green-500 hover:bg-green-600 text-white">Yes</button>
            </form>
        </div>
    </div>
</div>



<script>
function openServeModal(prepId, productName) {
    document.getElementById('servePrepId').value = prepId;
    document.getElementById('serveProductName').textContent = productName;
    document.getElementById('serveModal').classList.remove('hidden');
    document.getElementById('serveModal').classList.add('flex');
}
function closeServeModal() {
    document.getElementById('serveModal').classList.add('hidden');
    document.getElementById('serveModal').classList.remove('flex');
}

function addMaterialRow() {
    const container = document.getElementById('materialsContainer');
    const row = document.createElement('div');
    row.className = 'grid grid-cols-1 md:grid-cols-4 gap-4 items-end material-row';
    row.innerHTML = `
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Material</label>
            <select name="materials[]" required class="w-full border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                <option value="">Select Material</option>
                <?php $materials->data_seek(0); while($mat = $materials->fetch_assoc()): ?>
                    <option value="<?= $mat['id'] ?>"><?= htmlspecialchars($mat['name']) ?> (Stock: <?= $mat['stock'] ?>)</option>
                <?php endwhile; ?>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
            <input type="number" name="quantities[]" min="1" required class="w-full border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        </div>
        <div class="md:col-span-2 flex items-end">
            <button type="button" onclick="removeMaterialRow(this)" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 transition mr-2">Remove</button>
        </div>
    `;
    container.appendChild(row);
}

function removeMaterialRow(button) {
    button.closest('.material-row').remove();
}

function selectAllReports() {
    const checkboxes = document.querySelectorAll('.report-checkbox');
    checkboxes.forEach(checkbox => checkbox.checked = true);
}

function deleteSelectedReports() {
    const checkboxes = document.querySelectorAll('.report-checkbox:checked');

    if (checkboxes.length === 0) {
        alert('Please select at least one report to delete.');
        return;
    }

    if (confirm('Are you sure you want to delete the selected reports?')) {
        checkboxes.forEach(checkbox => {
            const reportDiv = checkbox.closest('.bg-green-50');
            if (reportDiv) {
                reportDiv.remove();
            }
        });
    }
}

let html5QrCode;

function openScanModal() {
    document.getElementById('scanModal').classList.remove('hidden');
    document.getElementById('scanModal').classList.add('flex');
    document.getElementById('scanChoices').classList.remove('hidden');
    document.getElementById('cameraScanner').classList.add('hidden');
}

function closeScanModal() {
    if (html5QrCode && html5QrCode.isScanning) {
        html5QrCode.stop().then(() => {
            document.getElementById('scanModal').classList.add('hidden');
            document.getElementById('scanModal').classList.remove('flex');
        });
    } else {
        document.getElementById('scanModal').classList.add('hidden');
        document.getElementById('scanModal').classList.remove('flex');
    }
}

function scanWithCamera() {
    document.getElementById('scanChoices').classList.add('hidden');
    document.getElementById('cameraScanner').classList.remove('hidden');
    
    if (html5QrCode) {
        html5QrCode.clear();
    }

    html5QrCode = new Html5Qrcode("reader", { 
        verbose: false,
        formatsToSupport: [ 
            Html5QrcodeSupportedFormats.EAN_13,
            Html5QrcodeSupportedFormats.EAN_8,
            Html5QrcodeSupportedFormats.CODE_128,
            Html5QrcodeSupportedFormats.CODE_39,
            Html5QrcodeSupportedFormats.UPC_A,
            Html5QrcodeSupportedFormats.UPC_E,
            Html5QrcodeSupportedFormats.QR_CODE
        ] 
    });

    const config = { 
        fps: 30,
        qrbox: (viewfinderWidth, viewfinderHeight) => {
            return { width: viewfinderWidth * 0.85, height: 140 };
        },
        aspectRatio: 1.777778,
        experimentalFeatures: { useBarCodeDetectorIfSupported: true }
    };

    html5QrCode.start({ facingMode: "environment" }, config, (decodedText) => {
        const statusEl = document.getElementById('scanStatus');
        statusEl.innerHTML = `<span class="text-blue-600 animate-pulse font-bold">● SCANNING: ${decodedText}...</span>`;

        const selects = document.querySelectorAll('select[name="materials[]"]');
        const lastSelect = selects[selects.length - 1];
        
        // Detection logic: Does this barcode match a stock item?
        const matchedOption = Array.from(lastSelect.options).find(opt => opt.value == decodedText);
        const foundName = matchedOption ? matchedOption.text.split(' (Stock:')[0] : "";

        // Professional verification delay
        setTimeout(() => {
            if (foundName) {
                statusEl.innerHTML = `<span class="text-green-600 font-bold">✓ DETECTED: ${decodedText} &mdash;&gt; ${foundName.toUpperCase()}</span>`;
                
                // Set the value of the dropdown to the scanned barcode
                lastSelect.value = decodedText;
                
                // Automatically close modal after verification
                setTimeout(() => closeScanModal(), 600);
            } else {
                statusEl.innerHTML = `<span class="text-red-600 font-bold">✗ UNRECOGNIZED SYSTEM CODE</span>`;
                // Scanner remains active for retry
            }
        }, 800);
    }).catch(err => {
        console.error(err);
        alert("Could not access camera.");
        stopCamera();
    });
}

function scanWithBarcode() {
    scanWithCamera();
}

function stopCamera() {
    if (html5QrCode && html5QrCode.isScanning) {
        html5QrCode.stop().then(() => {
            document.getElementById('cameraScanner').classList.add('hidden');
            document.getElementById('scanChoices').classList.remove('hidden');
        });
    } else {
        document.getElementById('cameraScanner').classList.add('hidden');
        document.getElementById('scanChoices').classList.remove('hidden');
    }
}

</script>

</body>
</html>
