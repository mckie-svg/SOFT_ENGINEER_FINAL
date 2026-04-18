<?php
include 'db_connect.php';

// Total Sales
$salesTotal = $conn->query("SELECT SUM(total) AS total_sales FROM sales")->fetch_assoc()['total_sales'] ?? 0;

// Products in Stock
$stockResult = $conn->query("SELECT SUM(stock) AS total_stock, COUNT(*) AS unique_items FROM materials")->fetch_assoc();
$productsStock = $stockResult['total_stock'] ?? 0;
$uniqueItems = $stockResult['unique_items'] ?? 0;

// Active Users
$activeUsers = $conn->query("SELECT COUNT(*) AS total_users FROM users WHERE user_type='customer'")->fetch_assoc()['total_users'] ?? 0;

// Fetch materials list for the live modal
$materialsQuery = $conn->query("SELECT * FROM materials ORDER BY name ASC");
$materialsList = [];
$warningCount = 0;
$today = time();

while($row = $materialsQuery->fetch_assoc()) {
    // Professional alert logic: Stock below threshold (20) or Expired
    $isLow = (int)$row['stock'] <= 20;
    $isExpired = strtotime($row['expiration']) < $today;
    if ($isLow || $isExpired) $warningCount++;
    
    $materialsList[] = $row;
}

echo json_encode([
    'salesTotal' => $salesTotal,
    'productsStock' => $productsStock,
    'uniqueItems' => $uniqueItems,
    'activeUsers' => $activeUsers,
    'materials' => $materialsList,
    'warningCount' => $warningCount
]);