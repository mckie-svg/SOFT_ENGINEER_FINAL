<?php
include 'db_connect.php';

// Add Category
if(isset($_POST['category_name'])){
    $name = $_POST['category_name'];
    $conn->query("INSERT INTO categories(name) VALUES('$name')");
    echo htmlspecialchars($name);
}

// Add Material
if(isset($_POST['material_name'])){
    $name = $_POST['material_name'];
    $qty = $_POST['quantity'];
    $conn->query("INSERT INTO materials(name, quantity) VALUES('$name', $qty)");
    $color = $qty < 5 ? 'text-red-600' : 'text-gray-800';
    echo "<span>{$name}</span> <span class='{$color} font-bold'>{$qty}</span>";
}

// Add Product
if(isset($_POST['product_name'])){
    $name = $_POST['product_name'];
    $price = $_POST['price'];
    $category_id = $_POST['category_id'];
    $material_id = $_POST['material_id'];
    $conn->query("INSERT INTO products(name, price, category_id, material_id) VALUES('$name', '$price', '$category_id', '$material_id')");
    
    $res = $conn->query("SELECT p.name, p.price, c.name AS category, m.name AS material 
                         FROM products p
                         LEFT JOIN categories c ON p.category_id = c.id
                         LEFT JOIN materials m ON p.material_id = m.id
                         ORDER BY p.id DESC LIMIT 1");
    $row = $res->fetch_assoc();
    echo "<tr class='border product-row'>
            <td class='border p-2'>{$row['name']}</td>
            <td class='border p-2'>{$row['category']}</td>
            <td class='border p-2'>{$row['material']}</td>
            <td class='border p-2 text-right'>{$row['price']}</td>
          </tr>";
}
?>
