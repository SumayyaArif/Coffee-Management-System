<?php
header('Content-Type: application/json');
session_start(); 
$conn = new mysqli("localhost", "root", "", "coffee_shop");

if ($conn->connect_error) {
    echo json_encode(["error" => "Database connection failed: " . $conn->connect_error]);
    exit();
}

$products = [];
$sql = "SELECT Product_Id, `Product Name`, Amount FROM product ORDER BY Product_Id ASC";
$result = $conn->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $products[] = [
            'Product_Id' => $row['Product_Id'],
            'Product Name' => $row['Product Name'],
            'Amount' => $row['Amount']
        ];
    }
    $result->free();
} else {
    echo json_encode(["error" => "Error fetching products: " . $conn->error]);
    $conn->close();
    exit();
}

$conn->close();
echo json_encode($products);
?>