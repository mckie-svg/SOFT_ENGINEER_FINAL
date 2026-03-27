<?php
include 'db_connect.php';

// Total Sales
$salesTotal = $conn->query("SELECT SUM(total) AS total_sales FROM sales")->fetch_assoc()['total_sales'] ?? 0;

// Products in Stock
$productsStock = $conn->query("SELECT SUM(stock) AS total_stock FROM inventory")->fetch_assoc()['total_stock'] ?? 0;

// Active Users
$activeUsers = $conn->query("SELECT COUNT(*) AS total_users FROM users WHERE user_type='customer'")->fetch_assoc()['total_users'] ?? 0;

echo json_encode([
    'salesTotal' => $salesTotal,
    'productsStock' => $productsStock,
    'activeUsers' => $activeUsers
]);