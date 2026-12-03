<?php
require_once "auth.php";
require_once "../db.php";

// Only accept POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: dashboard.php");
    exit();
}

// Verify CSRF token
$token = $_POST['csrf_token'] ?? '';

if (
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $token)
) {
    die("Invalid request. Please return to the dashboard and try again.");
}

// Get submitted values
$orderId = filter_input(INPUT_POST, 'order_id', FILTER_VALIDATE_INT);
$status = $_POST['order_status'] ?? '';

$allowedStatuses = ['Pending', 'Preparing', 'Completed'];

if (!$orderId || !in_array($status, $allowedStatuses, true)) {
    die("Invalid order ID or status.");
}

// Update the order in MySQL
$stmt = $conn->prepare(
    "UPDATE orders SET order_status = ? WHERE id = ?"
);

$stmt->bind_param("si", $status, $orderId);

if ($stmt->execute()) {
    $stmt->close();
    $conn->close();

    header("Location: dashboard.php?updated=1");
    exit();
}

$stmt->close();
$conn->close();

die("Unable to update the order. Please try again.");
?>