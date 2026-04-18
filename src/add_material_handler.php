<?php
session_start();
include 'db_connect.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['material_name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $stock = (int)($_POST['stock'] ?? 0);
    $expiration = $_POST['expiration'] ?? '';
    
    if (empty($name) || empty($category) || $stock < 0 || empty($expiration)) {
        echo json_encode(['success' => false, 'message' => 'Name, category, stock>=0, expiration required']);
        exit;
    }
    
    // Insert new (auto id)
    $stmt = $conn->prepare("INSERT INTO materials (name, category, stock, quantity, expiration) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssiss", $name, $category, $stock, $stock, $expiration);
    
    if ($stmt->execute()) {
        $new_id = $conn->insert_id;
        echo json_encode(['success' => true, 'message' => 'Added', 'id' => $new_id, 'name' => $name, 'category' => $category, 'stock' => $stock]);
    } else {
        echo json_encode(['success' => false, 'message' => $stmt->error]);
    }
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid method']);
}
?>

