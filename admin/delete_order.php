
<?php
require_once "auth.php";
require_once "../db.php";

// Accept only POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: dashboard.php");
    exit();
}

// Verify security token
$token = $_POST['csrf_token'] ?? '';

if (
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $token)
) {
    die("Invalid request. Please return to the dashboard and try again.");
}

// Validate order ID
$orderId = filter_input(INPUT_POST, 'order_id', FILTER_VALIDATE_INT);

if (!$orderId) {
    die("Invalid order ID.");
}

// Delete selected order
$stmt = $conn->prepare("DELETE FROM orders WHERE id = ?");
$stmt->bind_param("i", $orderId);

if ($stmt->execute()) {

    $deleted = $stmt->affected_rows;

    $stmt->close();
    $conn->close();

    if ($deleted > 0) {
        header("Location: dashboard.php?deleted=1");
    } else {
        header("Location: dashboard.php?deleted=0");
    }

    exit();
}

$stmt->close();
$conn->close();

die("Unable to delete order. Please try again.");
?>
