<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Inventory Dashboard</title>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>
<body class="bg-gray-100 overflow-hidden">
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Inventory Dashboard</title>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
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
      <div>Total Inventory: <span class="font-medium text-gray-800">5</span></div>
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
  <form class="mb-5 grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
    <input type="text" name="name" placeholder="Item Name" required class="border border-gray-300 rounded px-3 py-2 w-full focus:ring-2 focus:ring-indigo-500 focus:outline-none">
    <input type="text" name="category" placeholder="Category" required class="border border-gray-300 rounded px-3 py-2 w-full focus:ring-2 focus:ring-indigo-500 focus:outline-none">
    <input type="number" step="0.01" name="unit_price" placeholder="Unit Price" required class="border border-gray-300 rounded px-3 py-2 w-full focus:ring-2 focus:ring-indigo-500 focus:outline-none">
    <input type="text" name="notes" placeholder="Notes" class="border border-gray-300 rounded px-3 py-2 w-full focus:ring-2 focus:ring-indigo-500 focus:outline-none">
    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition">Add</button>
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
        <tr class="hover:bg-gray-50">
          <td class="p-3 border-b text-center"><input type="checkbox" class="productCheckbox"></td>
          <td class="p-3 border-b text-center">1</td>
          <td class="p-3 border-b"><input type="text" name="name" value="Sample Item 1" class="border border-gray-300 rounded px-2 py-1 w-full" required></td>
          <td class="p-3 border-b"><input type="text" name="category" value="Category A" class="border border-gray-300 rounded px-2 py-1 w-full" required></td>
          <td class="p-3 border-b text-right"><input type="number" step="0.01" name="unit_price" value="15.50" class="border border-gray-300 rounded px-2 py-1 w-24 text-right" required></td>
          <td class="p-3 border-b"><input type="text" name="notes" value="Sample notes" class="border border-gray-300 rounded px-2 py-1 w-full"></td>
          <td class="p-3 border-b flex justify-center gap-2">
            <button class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700 transition">Update</button>
            <button class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 transition">Delete</button>
          </td>
        </tr>
        <!-- Add more sample rows as needed -->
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
    <input type="text" name="category" placeholder="Category" required class="border border-gray-300 rounded px-3 py-2 w-full focus:ring-2 focus:ring-indigo-500 focus:outline-none">
    <input type="number" name="stock" placeholder="Stock" required class="border border-gray-300 rounded px-3 py-2 w-full focus:ring-2 focus:ring-indigo-500 focus:outline-none">
    <input type="date" name="expiration" required class="border border-gray-300 rounded px-3 py-2 w-full focus:ring-2 focus:ring-indigo-500 focus:outline-none">
    <button type="submit" name="add_material" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition">Add</button>
  </form>

  <!-- Cookable Materials Section -->
  <div id="cookableSection">
    <div class="flex justify-between items-center mb-5">
      <div class="text-sm text-gray-600">Total Cookable Materials: <span class="font-medium text-gray-800">3</span></div>
      <div class="flex items-center space-x-4">
        <div class="flex items-center">
          <label for="cookableBatchId" class="text-sm text-gray-600 mr-2">Batch ID:</label>
          <input type="text" id="cookableBatchId" value="BATCH-001" class="border border-gray-300 rounded px-3 py-2 w-32 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        </div>
        <input type="text" id="cookableSearch" placeholder="Search cookable materials..." class="border border-gray-300 rounded px-3 py-2 w-64 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        <select id="cookableCategory" class="border border-gray-300 rounded px-3 py-2 w-32 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
          <option value="">All Categories</option>
          <option value="Meat">Meat</option>
          <option value="Vegetables">Vegetables</option>
          <option value="Dairy">Dairy</option>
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
          <tr class="hover:bg-gray-50">
            <td class="p-3 border-b text-center"><input type="checkbox" class="cookableCheckbox"></td>
            <td class="p-3 border-b">
              <input type="text" name="material_id" value="MAT-001" class="border border-gray-300 rounded px-2 py-1 w-full" required>
            </td>
            <td class="p-3 border-b">
              <input type="text" name="material_name" value="Chicken Breast" class="border border-gray-300 rounded px-2 py-1 w-full" required>
            </td>
            <td class="p-3 border-b">
              <input type="text" name="category" value="Meat" class="border border-gray-300 rounded px-2 py-1 w-full" required>
            </td>
            <td class="p-3 border-b text-right">
              <input type="number" name="stock" value="50" class="border border-gray-300 rounded px-2 py-1 w-20 text-right" required>
            </td>
            <td class="p-3 border-b">
              <input type="date" name="expiration" value="2025-01-15" class="border border-gray-300 rounded px-2 py-1 w-full" required>
            </td>
            <td class="p-3 border-b text-center"><span class="text-green-600 font-bold">Good</span></td>
            <td class="p-3 border-b flex justify-center gap-2">
              <button class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700 transition">Update</button>
              <button class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 transition">Delete</button>
            </td>
          </tr>
          <!-- Add more sample rows as needed -->
        </tbody>
      </table>
    </div>
  </div>

  <!-- Non-Cookable Materials Section -->
  <div id="nonCookableSection" class="hidden">
    <div class="flex justify-between items-center mb-5">
      <div class="text-sm text-gray-600">Total Non-Cookable Materials: <span class="font-medium text-gray-800">2</span></div>
      <div class="flex items-center space-x-4">
        <div class="flex items-center">
          <label for="nonCookableBatchId" class="text-sm text-gray-600 mr-2">Batch ID:</label>
          <input type="text" id="nonCookableBatchId" value="BATCH-002" class="border border-gray-300 rounded px-3 py-2 w-32 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        </div>
        <input type="text" id="nonCookableSearch" placeholder="Search non-cookable materials..." class="border border-gray-300 rounded px-3 py-2 w-64 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        <select id="nonCookableCategory" class="border border-gray-300 rounded px-3 py-2 w-32 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
          <option value="">All Categories</option>
          <option value="Packaging">Packaging</option>
          <option value="Cleaning">Cleaning</option>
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
          <tr class="hover:bg-gray-50">
            <td class="p-3 border-b text-center"><input type="checkbox" class="nonCookableCheckbox"></td>
            <td class="p-3 border-b">
              <input type="text" name="material_id" value="MAT-002" class="border border-gray-300 rounded px-2 py-1 w-full" required>
            </td>
            <td class="p-3 border-b">
              <input type="text" name="material_name" value="Plastic Wrap" class="border border-gray-300 rounded px-2 py-1 w-full" required>
            </td>
            <td class="p-3 border-b">
              <input type="text" name="category" value="Packaging" class="border border-gray-300 rounded px-2 py-1 w-full" required>
            </td>
            <td class="p-3 border-b text-right">
              <input type="number" name="stock" value="100" class="border border-gray-300 rounded px-2 py-1 w-20 text-right" required>
            </td>
            <td class="p-3 border-b">
              <input type="date" name="expiration" value="2026-12-31" class="border border-gray-300 rounded px-2 py-1 w-full" required>
            </td>
            <td class="p-3 border-b text-center"><span class="text-green-600 font-bold">Good</span></td>
            <td class="p-3 border-b flex justify-center gap-2">
              <button class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700 transition">Update</button>
              <button class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 transition">Delete</button>
            </td>
          </tr>
          <!-- Add more sample rows as needed -->
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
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
    $('#nonCookableSection').addClass('hidden');
    $('#tabCookable').addClass('border-indigo-600 font-semibold text-indigo-700').removeClass('text-gray-500');
    $('#tabNonCookable').removeClass('border-indigo-600 font-semibold text-indigo-700').addClass('border-transparent text-gray-500');
});
$('#tabCookable').click(function(){
    $('#cookableSection').removeClass('hidden');
    $('#nonCookableSection').addClass('hidden');
    $(this).addClass('border-indigo-600 font-semibold text-indigo-700').removeClass('text-gray-500');
    $('#tabNonCookable').removeClass('border-indigo-600 font-semibold text-indigo-700').addClass('border-transparent text-gray-500');
});
$('#tabNonCookable').click(function(){
    $('#nonCookableSection').removeClass('hidden');
    $('#cookableSection').addClass('hidden');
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
        // Show cookable section by default
        $('#cookableSection').removeClass('hidden');
        $('#nonCookableSection').addClass('hidden');
        $('#tabCookable').addClass('border-indigo-600 font-semibold text-indigo-700').removeClass('text-gray-500');
        $('#tabNonCookable').removeClass('border-indigo-600 font-semibold text-indigo-700').addClass('border-transparent text-gray-500');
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

function openScanModal() {
    document.getElementById('scanModal').classList.remove('hidden');
    document.getElementById('scanModal').classList.add('flex');
}

function closeScanModal() {
    document.getElementById('scanModal').classList.add('hidden');
    document.getElementById('scanModal').classList.remove('flex');
}

function scanWithCamera() {
    alert('Camera scanning selected. Feature not implemented yet.');
    closeScanModal();
}

function scanWithBarcode() {
    alert('Barcode scanning selected. Feature not implemented yet.');
    closeScanModal();
}
</script>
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
    <div class="bg-white p-6 rounded-xl w-96 text-center shadow-lg">
        <h2 class="text-2xl font-bold mb-4 text-gray-800">Scan Material</h2>
        <p class="mb-6 text-gray-600">Choose a scanning method:</p>
        <div class="flex justify-center space-x-4">
            <button onclick="scanWithCamera()" class="px-4 py-2 rounded bg-blue-500 hover:bg-blue-600 text-white">Camera</button>
            <button onclick="scanWithBarcode()" class="px-4 py-2 rounded bg-green-500 hover:bg-green-600 text-white">Barcode</button>
        </div>
        <div class="mt-4">
            <button onclick="closeScanModal()" class="px-4 py-2 rounded bg-gray-300 hover:bg-gray-400">Cancel</button>
        </div>
    </div>
</div>

</body>
</html>
