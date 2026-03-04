<?php
session_start();
include 'db.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

if (!isset($_SESSION['Id'])) {
    echo json_encode(['success' => false, 'message' => 'Please log in to place an order.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    error_log("Incoming order data: " . print_r($data, true));

    $order_id = $data['order_id'] ?? '';
    $items = $data['items'] ?? [];
    $customer_id = $_SESSION['Id'];

    if (empty($order_id) || empty($items)) {
        echo json_encode(['success' => false, 'message' => 'Invalid order data. Order ID or items missing.']);
        exit;
    }

    $success = true;
    $order_status = 'Pending';

    $stmt = $conn->prepare("INSERT INTO `order` (Order_Id, Id, Product_Id, Order_Status, Quantity, Total_Amount) VALUES (?, ?, ?, ?, ?, ?)");

    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $conn->error]);
        exit;
    }

    foreach ($items as $item) {
        $product_id = $item['product_id'] ?? 0;
        $item_quantity = $item['quantity'] ?? 0;
        $item_price = $item['price'] ?? 0;

        $item_total_amount = $item_price * $item_quantity;

        if ($product_id <= 0 || $item_quantity <= 0 || $item_total_amount <= 0) {
            $success = false;
            error_log("Invalid item data found: " . print_r($item, true));
            echo json_encode(['success' => false, 'message' => 'Invalid item data in cart. Product ID, quantity, or price missing/invalid.']);
            break;
        }

        $stmt->bind_param("siisid", $order_id, $customer_id, $product_id, $order_status, $item_quantity, $item_total_amount);

        if (!$stmt->execute()) {
            $success = false;
            error_log("Error executing statement for product_id $product_id: " . $stmt->error);
            echo json_encode(['success' => false, 'message' => 'Failed to insert item ' . $item['product_id'] . ': ' . $stmt->error]);
            break;
        }
    }

    if ($success) {
        echo json_encode(['success' => true, 'message' => 'Order placed successfully!']);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>