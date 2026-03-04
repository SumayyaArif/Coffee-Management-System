<?php
header('Content-Type: application/json');
$conn = new mysqli("localhost", "root", "", "coffee_shop");

$sql = "SELECT * FROM product";
$result = $conn->query($sql);

$products = [];
while ($row = $result->fetch_assoc()) {
    $products[] = $row; 
}

echo json_encode($products);
$conn->close();
?>