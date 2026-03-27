<?php
include 'db_connect.php';

$data = json_decode(file_get_contents('php://input'), true);
$cart = $data['cart'] ?? [];

foreach($cart as $name => $info){
    $stmt = $conn->prepare("INSERT INTO sales (item_name, quantity, unit_price, total) VALUES (?,?,?,?)");
    $total = $info['qty'] * $info['price'];
    $stmt->bind_param("siid", $name, $info['qty'], $info['price'], $total);
    $stmt->execute();
    $stmt->close();

    // Update inventory
    $update = $conn->prepare("UPDATE inventory SET stock = stock - ? WHERE name = ?");
    $update->bind_param("is", $info['qty'], $name);
    $update->execute();
    $update->close();
}
echo "ok";