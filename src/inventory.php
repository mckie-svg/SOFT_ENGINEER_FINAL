<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_email'])) {
    header("Location: login.php");
    exit();
}

// Handle Add Product (Inventory)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['unit_price'];
    $notes = $_POST['notes'];

    $stmt = $conn->prepare("INSERT INTO inventory (name, category, unit_price, notes) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE category=?, unit_price=?, notes=?");
    $stmt->bind_param("ssdssds", $name, $category, $price, $notes, $category, $price, $notes);
    $stmt->execute();
    $stmt->close();

    header("Location: inventory.php");
    exit();
}

// Handle Delete Product/Material
if (isset($_GET['delete_product'])) {
    $id = $_GET['delete_product'];
    $stmt = $conn->prepare("DELETE FROM inventory WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: inventory.php");
}
if (isset($_GET['delete_material'])) {
    $id = $_GET['delete_material'];
    $sub = isset($_GET['sub']) ? $_GET['sub'] : 'cookable';
    $stmt = $conn->prepare("DELETE FROM materials WHERE id = ?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
    header("Location: inventory.php?tab=materials&sub=" . $sub);
}

// Handle Add Material
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_material'])) {
    $material_id = $_POST['material_id'];
    $name = $_POST['material_name'];
    $category = $_POST['category'];
    $stock = $_POST['stock'];
    $expiration = $_POST['expiration'];

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO materials (id, name, category, stock, expiration) VALUES (?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE name=?, category=?, stock=?, expiration=?");
    $stmt->bind_param("sssisssis", $material_id, $name, $category, $stock, $expiration, $name, $category, $stock, $expiration);
    $stmt->execute();
    $stmt->close();

    $cookable_categories = ['VEGETABLES', 'MEAT', 'DRY FOODS', 'DAIRY', 'SPICES'];
    $sub = in_array($category, $cookable_categories) ? 'cookable' : 'non-cookable';
    header("Location: inventory.php?tab=materials&sub=" . $sub);
    exit();
}

// Handle Update Material
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_material'])) {
    $old_id = $_POST['old_material_id'];
    $new_id = $_POST['material_id'];
    $name = $_POST['material_name'];
    $category = $_POST['category'];
    $stock = $_POST['stock'];
    $expiration = $_POST['expiration'];

    $stmt = $conn->prepare("UPDATE materials SET id=?, name=?, category=?, stock=?, expiration=? WHERE id=?");
    $stmt->bind_param("sssiss", $new_id, $name, $category, $stock, $expiration, $old_id);
    $stmt->execute();
    $stmt->close();

    $cookable_categories = ['VEGETABLES', 'MEAT', 'DRY FOODS', 'DAIRY', 'SPICES'];
    $sub = in_array($category, $cookable_categories) ? 'cookable' : 'non-cookable';
    header("Location: inventory.php?tab=materials&sub=" . $sub);
    exit();
}

// Fetch Materials
$inventory_items = $conn->query("SELECT * FROM inventory ORDER BY name ASC");
$cookable_materials = $conn->query("SELECT * FROM materials WHERE category IN ('VEGETABLES', 'MEAT', 'DRY FOODS', 'DAIRY', 'SPICES') ORDER BY name ASC");
$non_cookable_materials = $conn->query("SELECT * FROM materials WHERE category NOT IN ('VEGETABLES', 'MEAT', 'DRY FOODS', 'DAIRY', 'SPICES') ORDER BY name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Inventory Dashboard</title>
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
                <a href="inventory.php" class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg bg-gray-800 text-white group hover:bg-gray-700">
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
                <img class="h-8 w-8 rounded-full" src="https://www.shutterstock.com/image-vector/user-profile-icon-vector-avatar-600nw-2220431045.jpg" alt="">
                <div class="ml-3">
                    <p class="text-sm font-medium text-white">Admin</p>
                    <p class="text-xs text-gray-400">Manager</p>
                </div>
            </div>
            <button onclick="openLogoutModal()" class="w-full bg-red-500 hover:bg-red-600 text-white p-2 mt-3 rounded text-sm font-medium">Logout</button>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 ml-64 p-6 bg-gray-100 overflow-y-auto">

<!-- Tabs -->
<div class="flex border-b border-gray-200 mb-6">
  <button id="tabInventory" class="px-6 py-3 border-b-2 border-indigo-600 font-semibold text-indigo-700 cursor-pointer transition">Product</button>
  <button id="tabMaterial" class="px-6 py-3 border-b-2 border-transparent text-gray-500 hover:text-gray-700 cursor-pointer transition">Materials</button>
</div>

<!-- INVENTORY SECTION -->
<div id="inventorySection">
  <div class="flex justify-between items-center mb-5">
    <div class="flex gap-8 text-sm text-gray-600">
      <div>Total Inventory: <span class="font-medium text-gray-800"><?= $inventory_items ? $inventory_items->num_rows : 0 ?></span></div>
    </div>
    <div class="flex items-center space-x-4">
      <input type="text" id="inventorySearch" placeholder="Search products..." class="border border-gray-300 rounded px-3 py-2 w-64 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
      <select id="inventoryCategory" class="border border-gray-300 rounded px-3 py-2 w-32 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        <option value="">All Categories</option>
        <option value="Category A">Spices</option>
        <option value="Category B">Meal</option>
        <!-- Add more category options as needed -->
      </select>
    </div>
  </div>

  <!-- Add Inventory Form -->
  <form method="POST" class="mb-5 grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
    <input type="text" name="name" placeholder="Item Name" required class="border border-gray-300 rounded px-3 py-2 w-full focus:ring-2 focus:ring-indigo-500 focus:outline-none">
    <input type="text" name="category" placeholder="Category" required class="border border-gray-300 rounded px-3 py-2 w-full focus:ring-2 focus:ring-indigo-500 focus:outline-none">
    <input type="number" step="0.01" name="unit_price" placeholder="Unit Price" required class="border border-gray-300 rounded px-3 py-2 w-full focus:ring-2 focus:ring-indigo-500 focus:outline-none">
    <input type="text" name="notes" placeholder="Notes" class="border border-gray-300 rounded px-3 py-2 w-full focus:ring-2 focus:ring-indigo-500 focus:outline-none">
    <button type="submit" name="add_product" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition">Add</button>
  </form>

  <!-- Inventory Table -->
  <div class="overflow-x-auto bg-white rounded-xl shadow-md">
    <table class="w-full text-sm border-collapse">
      <thead class="bg-gray-100 text-gray-600 uppercase tracking-wider">
        <tr>
          <th class="p-3 border-b text-center"><input type="checkbox" id="selectAllProducts"></th>
          <th class="p-3 border-b text-left">ID</th>
          <th class="p-3 border-b text-left">Item Name</th>
          <th class="p-3 border-b text-left">Category</th>
          <th class="p-3 border-b text-right">Price</th>
          <th class="p-3 border-b text-left">Notes</th>
          <th class="p-3 border-b text-center">Action</th>
        </tr>
      </thead>

      <tbody class="divide-y divide-gray-100">
        <?php if($inventory_items && $inventory_items->num_rows > 0): ?>
          <?php while($row = $inventory_items->fetch_assoc()): ?>
            <tr class="hover:bg-gray-50">
              <td class="p-3 border-b text-center"><input type="checkbox" class="productCheckbox"></td>
              <td class="p-3 border-b text-center"><?= $row['id'] ?></td>
              <td class="p-3 border-b"><input type="text" value="<?= htmlspecialchars($row['name']) ?>" class="border border-gray-300 rounded px-2 py-1 w-full" required></td>
              <td class="p-3 border-b"><input type="text" value="<?= htmlspecialchars($row['category']) ?>" class="border border-gray-300 rounded px-2 py-1 w-full" required></td>
              <td class="p-3 border-b text-right"><input type="number" step="0.01" value="<?= $row['unit_price'] ?>" class="border border-gray-300 rounded px-2 py-1 w-24 text-right" required></td>
              <td class="p-3 border-b"><input type="text" value="<?= htmlspecialchars($row['notes']) ?>" class="border border-gray-300 rounded px-2 py-1 w-full"></td>
              <td class="p-3 border-b flex justify-center gap-2">
                <button class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700 transition">Edit</button>
                <a href="?delete_product=<?= $row['id'] ?>" onclick="return confirm('Delete this product?')" class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 transition">Delete</a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="7" class="p-3 text-center text-gray-500">No products found in inventory.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- MATERIAL SECTION -->
<div id="materialSection" class="hidden">
  <!-- Sub-tabs for Material Types -->
  <div class="flex border-b border-gray-200 mb-6">
    <button id="tabCookable" class="px-6 py-3 border-b-2 border-indigo-600 font-semibold text-indigo-700 cursor-pointer transition">Cookable Materials</button>
    <button id="tabNonCookable" class="px-6 py-3 border-b-2 border-transparent text-gray-500 hover:text-gray-700 cursor-pointer transition">Non-Cookable Materials</button>
  </div>

  <!-- Scan to Add Material -->
  <div class="mb-5 flex items-center space-x-4">
    <button onclick="openScanModal()" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition flex items-center">
      <svg class="h-5 w-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
      </svg>
      Scan to Add Material
    </button>
    <span class="text-sm text-gray-600">Scan barcode or QR code to quickly add cookable or non-cookable materials</span>
  </div>

  <!-- Add Material Form -->
  <form method="POST" class="mb-5 grid grid-cols-1 sm:grid-cols-6 gap-3 items-end">
    <input type="text" name="material_id" placeholder="Material ID" required class="border border-gray-300 rounded px-3 py-2 w-full focus:ring-2 focus:ring-indigo-500 focus:outline-none">
    <input type="text" name="material_name" placeholder="Material Name" required class="border border-gray-300 rounded px-3 py-2 w-full focus:ring-2 focus:ring-indigo-500 focus:outline-none">
    <select name="category" id="addMaterialCategory" required class="border border-gray-300 rounded px-3 py-2 w-full focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        <option value="" disabled selected>Category</option>
        <option value="VEGETABLES" data-group="cookable">VEGETABLES</option>
        <option value="MEAT" data-group="cookable">MEAT</option>
        <option value="DRY FOODS" data-group="cookable">DRY FOODS</option>
        <option value="DAIRY" data-group="cookable">DAIRY</option>
        <option value="SPICES" data-group="cookable">SPICES</option>
        <option value="PACKAGING" data-group="non-cookable">PACKAGING</option>
        <option value="CLEANING" data-group="non-cookable">CLEANING</option>
        <option value="OTHERS" data-group="non-cookable">OTHERS</option>
    </select>
    <input type="number" name="stock" placeholder="Stock" required class="border border-gray-300 rounded px-3 py-2 w-full focus:ring-2 focus:ring-indigo-500 focus:outline-none">
    <input type="date" name="expiration" required class="border border-gray-300 rounded px-3 py-2 w-full focus:ring-2 focus:ring-indigo-500 focus:outline-none">
    <button type="submit" name="add_material" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition">Add</button>
  </form>

  <!-- Cookable Materials Section -->
  <div id="cookableSection">
    <div class="flex justify-between items-center mb-5">
      <div class="text-sm text-gray-600">Total Cookable Materials: <span class="font-medium text-gray-800"><?= $cookable_materials ? $cookable_materials->num_rows : 0 ?></span></div>
      <div class="flex items-center space-x-4">
        <div class="flex items-center">
          <label for="cookableBatchId" class="text-sm text-gray-600 mr-2">Batch ID:</label>
          <input type="text" id="cookableBatchId" value="BATCH-001" class="border border-gray-300 rounded px-3 py-2 w-32 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        </div>
        <input type="text" id="cookableSearch" placeholder="Search cookable materials..." class="border border-gray-300 rounded px-3 py-2 w-64 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        <select id="cookableCategory" class="border border-gray-300 rounded px-3 py-2 w-32 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
          <option value="">All Categories</option>
          <option value="VEGETABLES">VEGETABLES</option>
          <option value="MEAT">MEAT</option>
          <option value="DRY FOODS">DRY FOODS</option>
          <option value="DAIRY">DAIRY</option>
          <option value="SPICES">SPICES</option>
          <!-- Add more category options as needed -->
        </select>
      </div>
    </div>
    <div class="overflow-x-auto bg-white rounded-xl shadow-md">
      <!-- Batch ID Header Row -->
      <div class="bg-blue-100 p-4 border-b border-blue-200">
        <h3 class="text-lg font-semibold text-blue-800">Batch ID: <span id="cookableBatchDisplay">BATCH-001</span></h3>
      </div>
      <table class="w-full text-sm border-collapse">
        <thead class="bg-gray-100 text-gray-600 uppercase tracking-wider">
          <tr>
            <th class="p-3 border-b text-center"><input type="checkbox" id="selectAllCookable"></th>
            <th class="p-3 border-b text-left">Material ID</th>
            <th class="p-3 border-b text-left">Name</th>
            <th class="p-3 border-b text-left">Category</th>
            <th class="p-3 border-b text-right">Stock</th>
            <th class="p-3 border-b text-left">Expiration</th>
            <th class="p-3 border-b text-center">Flag</th>
            <th class="p-3 border-b text-center">Action</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <?php if($cookable_materials && $cookable_materials->num_rows > 0): ?>
            <?php while($row = $cookable_materials->fetch_assoc()): ?>
              <tr class="hover:bg-gray-50">
                <td class="p-3 border-b text-center"><input type="checkbox" class="cookableCheckbox"></td>
                <td class="p-3 border-b">
                <?= htmlspecialchars($row['id']) ?>
                </td>
                <td class="p-3 border-b">
                <?= htmlspecialchars($row['name']) ?>
                </td>
                <td class="p-3 border-b">
                <?= htmlspecialchars($row['category']) ?>
                </td>
                <td class="p-3 border-b text-right">
                <?= $row['stock'] ?>
                </td>
                <td class="p-3 border-b">
                <?= $row['expiration'] ?>
                </td>
                <td class="p-3 border-b text-center">
                    <?php $is_expired = strtotime($row['expiration']) < time(); ?>
                    <span class="<?= $is_expired ? 'text-red-600' : 'text-green-600' ?> font-bold">
                        <?= $is_expired ? 'Expired' : 'Good' ?>
                    </span>
                </td>
                <td class="p-3 border-b flex justify-center gap-2">
                <button onclick="openEditMaterialModal('<?= $row['id'] ?>', '<?= htmlspecialchars(addslashes($row['name'])) ?>', '<?= htmlspecialchars(addslashes($row['category'])) ?>', <?= $row['stock'] ?>, '<?= $row['expiration'] ?>')" class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700 transition">Edit</button>
                <a href="?delete_material=<?= $row['id'] ?>&sub=cookable" onclick="return confirm('Delete this material?')" class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 transition">Delete</a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="8" class="p-3 text-center text-gray-500">No cookable materials found.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Non-Cookable Materials Section -->
  <div id="nonCookableSection" class="hidden">
    <div class="flex justify-between items-center mb-5">
      <div class="text-sm text-gray-600">Total Non-Cookable Materials: <span class="font-medium text-gray-800"><?= $non_cookable_materials ? $non_cookable_materials->num_rows : 0 ?></span></div>
      <div class="flex items-center space-x-4">
        <div class="flex items-center">
          <label for="nonCookableBatchId" class="text-sm text-gray-600 mr-2">Batch ID:</label>
          <input type="text" id="nonCookableBatchId" value="BATCH-002" class="border border-gray-300 rounded px-3 py-2 w-32 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        </div>
        <input type="text" id="nonCookableSearch" placeholder="Search non-cookable materials..." class="border border-gray-300 rounded px-3 py-2 w-64 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        <select id="nonCookableCategory" class="border border-gray-300 rounded px-3 py-2 w-32 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
          <option value="">All Categories</option>
          <option value="PACKAGING">PACKAGING</option>
          <option value="CLEANING">CLEANING</option>
          <option value="OTHERS">OTHERS</option>
          <!-- Add more category options as needed -->
        </select>
      </div>
    </div>
    <div class="overflow-x-auto bg-white rounded-xl shadow-md">
      <!-- Batch ID Header Row -->
      <div class="bg-blue-100 p-4 border-b border-blue-200">
        <h3 class="text-lg font-semibold text-blue-800">Batch ID: <span id="nonCookableBatchDisplay">BATCH-002</span></h3>
      </div>
      <table class="w-full text-sm border-collapse">
        <thead class="bg-gray-100 text-gray-600 uppercase tracking-wider">
          <tr>
            <th class="p-3 border-b text-center"><input type="checkbox" id="selectAllNonCookable"></th>
            <th class="p-3 border-b text-left">Material ID</th>
            <th class="p-3 border-b text-left">Name</th>
            <th class="p-3 border-b text-left">Category</th>
            <th class="p-3 border-b text-right">Stock</th>
            <th class="p-3 border-b text-left">Expiration</th>
            <th class="p-3 border-b text-center">Flag</th>
            <th class="p-3 border-b text-center">Action</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <?php if($non_cookable_materials && $non_cookable_materials->num_rows > 0): ?>
            <?php while($row = $non_cookable_materials->fetch_assoc()): ?>
              <tr class="hover:bg-gray-50">
                <td class="p-3 border-b text-center"><input type="checkbox" class="nonCookableCheckbox"></td>
                <td class="p-3 border-b">
                <?= htmlspecialchars($row['id']) ?>
                </td>
                <td class="p-3 border-b">
                <?= htmlspecialchars($row['name']) ?>
                </td>
                <td class="p-3 border-b">
                <?= htmlspecialchars($row['category']) ?>
                </td>
                <td class="p-3 border-b text-right">
                <?= $row['stock'] ?>
                </td>
                <td class="p-3 border-b">
                <?= $row['expiration'] ?>
                </td>
                <td class="p-3 border-b text-center">
                    <?php $is_expired = strtotime($row['expiration']) < time(); ?>
                    <span class="<?= $is_expired ? 'text-red-600' : 'text-green-600' ?> font-bold">
                        <?= $is_expired ? 'Expired' : 'Good' ?>
                    </span>
                </td>
                <td class="p-3 border-b flex justify-center gap-2">
                <button onclick="openEditMaterialModal('<?= $row['id'] ?>', '<?= htmlspecialchars(addslashes($row['name'])) ?>', '<?= htmlspecialchars(addslashes($row['category'])) ?>', <?= $row['stock'] ?>, '<?= $row['expiration'] ?>')" class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700 transition">Edit</button>
                <a href="?delete_material=<?= $row['id'] ?>&sub=non-cookable" onclick="return confirm('Delete this material?')" class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 transition">Delete</a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="8" class="p-3 text-center text-gray-500">No non-cookable materials found.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
// Function to filter "Add Material" categories based on active sub-tab
function updateAddCategoryOptions(sub) {
    $('#addMaterialCategory option').each(function() {
        const group = $(this).data('group');
        if (!group) return; // Skip placeholder
        if (group === sub) {
            $(this).show().prop('disabled', false);
        } else {
            $(this).hide().prop('disabled', true);
        }
    });
    $('#addMaterialCategory').val('');
}

// Tabs logic
$('#tabInventory').click(function(){
    $('#inventorySection').removeClass('hidden');
    $('#materialSection').addClass('hidden');
    $(this).addClass('border-indigo-600 font-semibold text-indigo-700');
    $('#tabMaterial').removeClass('border-indigo-600 font-semibold text-indigo-700').addClass('border-transparent text-gray-500');
});
$('#tabMaterial').click(function(){
    $('#materialSection').removeClass('hidden');
    $('#inventorySection').addClass('hidden');
    $(this).addClass('border-indigo-600 font-semibold text-indigo-700').removeClass('text-gray-500');
    $('#tabInventory').removeClass('border-indigo-600 font-semibold text-indigo-700').addClass('border-transparent text-gray-500');
    // Show cookable section by default
    $('#cookableSection').removeClass('hidden');
    updateAddCategoryOptions('cookable');
    $('#nonCookableSection').addClass('hidden');
    $('#tabCookable').addClass('border-indigo-600 font-semibold text-indigo-700').removeClass('text-gray-500');
    $('#tabNonCookable').removeClass('border-indigo-600 font-semibold text-indigo-700').addClass('border-transparent text-gray-500');
});
$('#tabCookable').click(function(){
    $('#cookableSection').removeClass('hidden');
    $('#nonCookableSection').addClass('hidden');
    updateAddCategoryOptions('cookable');
    $(this).addClass('border-indigo-600 font-semibold text-indigo-700').removeClass('text-gray-500');
    $('#tabNonCookable').removeClass('border-indigo-600 font-semibold text-indigo-700').addClass('border-transparent text-gray-500');
});
$('#tabNonCookable').click(function(){
    $('#nonCookableSection').removeClass('hidden');
    $('#cookableSection').addClass('hidden');
    updateAddCategoryOptions('non-cookable');
    $(this).addClass('border-indigo-600 font-semibold text-indigo-700').removeClass('text-gray-500');
    $('#tabCookable').removeClass('border-indigo-600 font-semibold text-indigo-700').addClass('border-transparent text-gray-500');
});
$(document).ready(function(){
    const urlParams = new URLSearchParams(window.location.search);
    if(urlParams.get('tab') === 'materials'){
        $('#materialSection').removeClass('hidden');
        $('#inventorySection').addClass('hidden');
        $('#tabMaterial').addClass('border-indigo-600 font-semibold text-indigo-700').removeClass('text-gray-500');
        $('#tabInventory').removeClass('border-indigo-600 font-semibold text-indigo-700').addClass('border-transparent text-gray-500');
        
        const sub = urlParams.get('sub');
        if(sub === 'non-cookable') {
            $('#nonCookableSection').removeClass('hidden');
            $('#cookableSection').addClass('hidden');
            updateAddCategoryOptions('non-cookable');
            $('#tabNonCookable').addClass('border-indigo-600 font-semibold text-indigo-700').removeClass('text-gray-500');
            $('#tabCookable').removeClass('border-indigo-600 font-semibold text-indigo-700').addClass('border-transparent text-gray-500');
        } else {
            $('#cookableSection').removeClass('hidden');
            $('#nonCookableSection').addClass('hidden');
            updateAddCategoryOptions('cookable');
            $('#tabCookable').addClass('border-indigo-600 font-semibold text-indigo-700').removeClass('text-gray-500');
            $('#tabNonCookable').removeClass('border-indigo-600 font-semibold text-indigo-700').addClass('border-transparent text-gray-500');
        }
    }

    // Search functionality
    $('#inventorySearch').on('keyup', function(){
        var value = $(this).val().toLowerCase();
        $('#inventorySection tbody tr').filter(function(){
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });

    $('#cookableSearch').on('keyup', function(){
        var value = $(this).val().toLowerCase();
        $('#cookableSection tbody tr').filter(function(){
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });

    $('#nonCookableSearch').on('keyup', function(){
        var value = $(this).val().toLowerCase();
        $('#nonCookableSection tbody tr').filter(function(){
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });

    // Update batch ID display when input changes
    $('#cookableBatchId').on('input', function(){
        $('#cookableBatchDisplay').text($(this).val());
    });

    $('#nonCookableBatchId').on('input', function(){
        $('#nonCookableBatchDisplay').text($(this).val());
    });
});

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
    
    html5QrCode = new Html5Qrcode("reader");
    const config = { fps: 10, qrbox: { width: 250, height: 250 } };

    html5QrCode.start({ facingMode: "environment" }, config, (decodedText) => {
        document.querySelector('input[name="material_id"]').value = decodedText;
        closeScanModal();
        document.querySelector('input[name="material_name"]').focus();
    }).catch(err => {
        console.error(err);
        alert("Could not access camera. Please check permissions.");
        stopCamera();
    });
}

function scanWithBarcode() {
    alert('Barcode scanning selected. Feature not implemented yet.');
    closeScanModal();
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

function openEditMaterialModal(id, name, category, stock, expiration) {
    document.getElementById('edit_old_material_id').value = id;
    document.getElementById('edit_material_id').value = id;
    document.getElementById('edit_material_name').value = name;
    document.getElementById('edit_material_category').value = category.toUpperCase();
    document.getElementById('edit_material_stock').value = stock;
    document.getElementById('edit_material_expiration').value = expiration;
    
    const modal = document.getElementById('editMaterialModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeEditMaterialModal() {
    const modal = document.getElementById('editMaterialModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function openLogoutModal() {
    document.getElementById('logoutModal').classList.remove('hidden');
    document.getElementById('logoutModal').classList.add('flex');
}
function closeLogoutModal() {
    document.getElementById('logoutModal').classList.add('hidden');
    document.getElementById('logoutModal').classList.remove('flex');
}
</script>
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

<!-- Scan Modal -->
<div id="scanModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white p-6 rounded-xl w-full max-w-md text-center shadow-lg">
        <h2 class="text-2xl font-bold mb-4 text-gray-800">Scan Material</h2>
        
        <div id="scanChoices">
            <p class="mb-6 text-gray-600">Choose a scanning method:</p>
            <div class="flex justify-center space-x-4">
                <button onclick="scanWithCamera()" class="px-4 py-2 rounded bg-blue-500 hover:bg-blue-600 text-white">Camera</button>
                <button onclick="scanWithBarcode()" class="px-4 py-2 rounded bg-green-500 hover:bg-green-600 text-white">Barcode</button>
            </div>
        </div>

        <div id="cameraScanner" class="hidden">
            <div id="reader" class="w-full"></div>
            <button onclick="stopCamera()" class="mt-4 px-4 py-2 rounded bg-red-500 hover:bg-red-600 text-white">Back</button>
        </div>

        <div class="mt-4">
            <button onclick="closeScanModal()" class="px-4 py-2 rounded bg-gray-300 hover:bg-gray-400">Cancel</button>
        </div>
    </div>
</div>

<!-- Edit Material Modal -->
<div id="editMaterialModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white p-6 rounded-xl w-full max-w-md shadow-lg">
        <h2 class="text-2xl font-bold mb-4 text-gray-800">Edit Material</h2>
        <form method="POST">
            <input type="hidden" name="old_material_id" id="edit_old_material_id">
            <div class="space-y-4 text-left">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Material ID</label>
                    <input type="text" name="material_id" id="edit_material_id" required class="w-full border border-gray-300 rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Name</label>
                    <input type="text" name="material_name" id="edit_material_name" required class="w-full border border-gray-300 rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Category</label>
                    <select name="category" id="edit_material_category" required class="w-full border border-gray-300 rounded px-3 py-2">
                        <option value="VEGETABLES">VEGETABLES</option>
                        <option value="MEAT">MEAT</option>
                        <option value="DRY FOODS">DRY FOODS</option>
                        <option value="DAIRY">DAIRY</option>
                        <option value="SPICES">SPICES</option>
                        <option value="PACKAGING">PACKAGING</option>
                        <option value="CLEANING">CLEANING</option>
                        <option value="OTHERS">OTHERS</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Stock</label>
                    <input type="number" name="stock" id="edit_material_stock" required class="w-full border border-gray-300 rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Expiration</label>
                    <input type="date" name="expiration" id="edit_material_expiration" required class="w-full border border-gray-300 rounded px-3 py-2">
                </div>
            </div>
            <div class="mt-6 flex justify-end space-x-3">
                <button type="button" onclick="closeEditMaterialModal()" class="px-4 py-2 rounded bg-gray-300 hover:bg-gray-400">Close</button>
                <button type="submit" name="update_material" class="px-4 py-2 rounded bg-indigo-600 hover:bg-indigo-700 text-white">Update</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
