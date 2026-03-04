<?php
include 'db.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    $amount = $data['amount'] ?? 0;
    $payment_date = $data['date'] ?? date('Y-m-d'); // Use current date if not provided by frontend

    if ($amount <= 0 || empty($payment_date)) {
        echo json_encode(['success' => false, 'message' => 'Invalid payment data. Amount must be greater than 0 and date provided.']);
        exit;
    }

    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $payment_date) || !strtotime($payment_date)) {
        echo json_encode(['success' => false, 'message' => 'Invalid payment date format. Use YYYY-MM-DD.']);
        exit;
    }

   
    $stmt = $conn->prepare("INSERT INTO payment (Amount, Date) VALUES (?, ?)");
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $conn->error]);
        exit;
    }

    $stmt->bind_param("ds", $amount, $payment_date);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Payment recorded successfully!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to record payment: ' . $stmt->error]);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>