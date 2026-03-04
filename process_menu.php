<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "coffee_shop";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    $message = "Database connection failed: " . $conn->connect_error;
    header("Location: menu.html?message=" . urlencode($message) . "&type=error");
    exit();
}

if (isset($_POST['add_product'])) {
    

    $productName = trim($_POST['productName']);
    $productAmount = filter_var($_POST['productAmount'], FILTER_VALIDATE_FLOAT);

    if (!empty($productName) && $productAmount !== false && $productAmount > 0) {
        $stmt = $conn->prepare("INSERT INTO products (Product_Name, Amount) VALUES (?, ?)");
        $stmt->bind_param("sd", $productName, $productAmount);

        if ($stmt->execute()) {
            $message = "Product added successfully!";
            $message_type = "success";
        } else {
            $message = "Error adding product: " . $stmt->error;
            $message_type = "error";
        }
        $stmt->close();
    } else {
        $message = "Please provide a valid product name and a positive amount.";
        $message_type = "error";
    }
    header("Location: menu.html?message=" . urlencode($message) . "&type=" . $message_type);
    exit();
}

if (isset($_POST['delete_product'])) {

    $productIdToDelete = filter_var($_POST['product_id'], FILTER_VALIDATE_INT);

    if ($productIdToDelete !== false && $productIdToDelete > 0) {
        $stmt = $conn->prepare("DELETE FROM products WHERE Product_Id = ?");
        $stmt->bind_param("i", $productIdToDelete);

        if ($stmt->execute()) {
            $message = "Product deleted successfully!";
            $message_type = "success";
        } else {
            $message = "Error deleting product: " . $stmt->error;
            $message_type = "error";
        }
        $stmt->close();
    } else {
        $message = "Invalid product ID for deletion.";
        $message_type = "error";
    }
    header("Location: menu.html?message=" . urlencode($message) . "&type=" . $message_type);
    exit();
}

header("Location: menu.html");
exit();


?>