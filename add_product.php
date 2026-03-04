<?php
session_start();
$conn = new mysqli("localhost", "root", "", "coffee_shop");

// Check connection
if ($conn->connect_error) {
    $_SESSION['product_status'] = 'add_failed';
    $_SESSION['message'] = "Product addition failed. Database connection error.";
    header("Location: admin_dashboard.php");
    exit();
}

$name = $_POST['name'];
$amount = $_POST['amount'];
$description = $_POST['description'] ?? '';

// Handle image upload
$imageName = '';
if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
    $targetDir = "uploads/";
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true); // Create directory if it doesn't exist
    }
    $imageName = time() . "_" . basename($_FILES['image']['name']);
    $targetFile = $targetDir . $imageName;
    if (!move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
        $_SESSION['upload_error'] = "Image upload failed. Please check directory permissions.";
        $imageName = ''; 
    }
}

$stmt = $conn->prepare("INSERT INTO product (`Product Name`, Amount) VALUES (?, ?)");
$stmt->bind_param("si", $name, $amount);

if ($stmt->execute()) {
    $newProductId = $conn->insert_id; // Get the ID of the newly inserted product
    $_SESSION['product_status'] = 'added_success';
    $_SESSION['message'] = "Product added successfully!";

    // Store temporary details (description, image) in session, linked by product ID
    if (!isset($_SESSION['temp_product_details'])) {
        $_SESSION['temp_product_details'] = [];
    }
    $_SESSION['temp_product_details'][$newProductId] = [
        'description' => $description,
        'image' => $imageName
    ];

    if (isset($_SESSION['upload_error']) && $_SESSION['upload_error'] != '') {
        $_SESSION['message'] .= " (Image upload failed)"; 
        unset($_SESSION['upload_error']); 
    }

} else {
    $_SESSION['product_status'] = 'add_failed';
    $_SESSION['message'] = "Product addition failed. Database error.";
}

$stmt->close();
$conn->close();

header("Location: admin_dashboard.php");
exit(); 
?>