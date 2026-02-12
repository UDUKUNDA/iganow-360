<?php
require '../config/database.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['payment_id'])) {
    $paymentId = (int) $_POST['payment_id'];

    $db = (new Database())->getConnection();

    // Check current status
    $stmt = $db->prepare("SELECT status FROM payments WHERE id = ?");
    $stmt->execute([$paymentId]);
    $payment = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$payment) {
        echo json_encode(['success' => false, 'message' => 'Payment not found.']);
        exit;
    }

    if (!in_array($payment['status'], ['completed', 'processing'])) {
        echo json_encode(['success' => false, 'message' => 'Refund not allowed for this status.']);
        exit;
    }

    // Update status
    $update = $db->prepare("UPDATE payments SET status = 'refunded' WHERE id = ?");
    if ($update->execute([$paymentId])) {
        echo json_encode(['success' => true, 'message' => 'Payment marked as refunded.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update payment status.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
}
