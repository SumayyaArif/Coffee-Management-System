<?php
session_start();
$conn = new mysqli("localhost", "root", "", "coffee_shop");

if ($conn->connect_error) {
    $_SESSION['product_status'] = 'delete_failed';
    $_SESSION['message'] = "Product deletion failed: Database connection error.";
    header("Location: admin_dashboard.php");
    exit();
}

$product_id = $_POST['product_id'];


if ($stmt = $conn->prepare("DELETE FROM product WHERE Product_Id = ?")) {
    $stmt->bind_param("i", $product_id); 

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            $_SESSION['product_status'] = 'deleted_success';
            $_SESSION['message'] = "Product deleted successfully!";
        } else {
            $_SESSION['product_status'] = 'delete_failed';
            $_SESSION['message'] = "Product deletion failed: Product with ID " . htmlspecialchars($product_id) . " not found.";
        }
    } else {
        $_SESSION['product_status'] = 'delete_failed';
        $_SESSION['message'] = "Product deletion failed: " . $stmt->error;
    }

    $stmt->close();
} else {
    $_SESSION['product_status'] = 'delete_failed';
    $_SESSION['message'] = "Product deletion failed: Error preparing statement (" . $conn->error . ").";
}

$conn->close();

header("Location: admin_dashboard.php");
exit();
?>