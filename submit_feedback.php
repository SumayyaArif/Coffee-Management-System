<?php
session_start();
include 'db.php'; 

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

if (!isset($_SESSION['Id'])) {
    echo json_encode(['success' => false, 'message' => 'Please log in to submit feedback.']);
    exit;
}

$customer_id = $_SESSION['Id'];


$stmt = $conn->prepare("SELECT Order_Id FROM `order` WHERE Id = ? ORDER BY Order_Id DESC LIMIT 1");
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $conn->error]);
    exit;
}
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'No recent orders found for this customer to provide feedback on.']);
    $stmt->close();
    $conn->close();
    exit;
}

$row = $result->fetch_assoc();
$order_id = $row['Order_Id'];
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $rating = $data['rating'] ?? 0; 

    if ($rating <= 0 || $rating > 5) { 
        echo json_encode(['success' => false, 'message' => 'A valid rating is required.']);
        $conn->close();
        exit;
    }

 
    $stmt = $conn->prepare("INSERT INTO feedback (Id, Order_Id, Rating) VALUES (?, ?, ?)");
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $conn->error]);
        $conn->close();
        exit;
    }

    $stmt->bind_param("iii", $customer_id, $order_id, $rating);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Feedback submitted successfully!']);
    } else {

        if ($stmt->errno == 1062) { 
            echo json_encode(['success' => false, 'message' => 'You have already submitted feedback for this order.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to submit feedback: ' . $stmt->error]);
        }
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    $conn->close();
}
?>