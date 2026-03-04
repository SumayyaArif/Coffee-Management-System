<?php
include 'db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    $order_id = $data['order_id'] ?? '';
    $product_id = $data['product_id'] ?? 0;
    $rating = $data['rating'] ?? 0;

    if (empty($order_id) || $product_id <= 0 || $rating < 1 || $rating > 5) {
        echo json_encode(['success' => false, 'message' => 'Invalid feedback data. Please provide Order_Id, Product_Id, and a Rating (1-5).']);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO feedback (Order_Id, Product_Id, Rating) VALUES (?, ?, ?)");
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $conn->error]);
        exit;
    }

    $stmt->bind_param("sii", $order_id, $product_id, $rating);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Feedback submitted successfully!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to submit feedback: ' . $stmt->error]);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>