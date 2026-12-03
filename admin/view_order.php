
<?php
require_once "auth.php";
require_once "../db.php";

$orderId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$orderId) {
    die("Invalid order ID.");
}

$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->bind_param("i", $orderId);
$stmt->execute();

$result = $stmt->get_result();
$order = $result->fetch_assoc();
$stmt->close();

if (!$order) {
    die("Order not found.");
}

$items = json_decode($order['items'], true);
$status = $order['order_status'] ?? 'Pending';

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details | Brew & Bite</title>
    <link rel="stylesheet" href="admin-style.css">
</head>

<body class="order-details-page">

<header class="dashboard-header">
    <h1>☕ BREW & BITE</h1>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </div>
</header>

<main class="details-container">

    <div class="details-heading">
        <div>
            <span class="eyebrow">CAFE MANAGEMENT / ORDERS</span>
            <h2>Order Overview</h2>
            <p>Manage and review your customer's order.</p>
        </div>

        <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
    </div>

    <div class="order-banner">
        <div>
            <span>ORDER NUMBER</span>
            <h2>#<?= (int)$order['id'] ?></h2>
            <p>Placed on <?= e($order['created_at']) ?></p>
        </div>

        <div class="banner-status">
            <span>ORDER STATUS</span>
            <strong class="status-pill">
                <?= e($status) ?>
            </strong>
        </div>
    </div>

    <div class="details-grid">

        <section class="detail-panel customer-panel">
            <div class="panel-heading">
                <span class="panel-icon">♙</span>
                <div>
                    <h3>Customer Details</h3>
                    <p>Personal and contact information</p>
                </div>
            </div>

            <div class="info-item">
                <span>Customer Name</span>
                <strong><?= e($order['customer_name']) ?></strong>
            </div>

            <div class="info-item">
                <span>Phone Number</span>
                <strong><?= e($order['phone']) ?></strong>
            </div>

            <div class="info-item">
                <span>Email Address</span>
                <strong><?= e($order['email'] ?: 'Not provided') ?></strong>
            </div>
        </section>

        <section class="detail-panel order-panel">
            <div class="panel-heading">
                <span class="panel-icon">☕</span>
                <div>
                    <h3>Order Information</h3>
                    <p>Dining and delivery preferences</p>
                </div>
            </div>

            <div class="info-item">
                <span>Order Type</span>
                <strong><?= e($order['order_type']) ?></strong>
            </div>

            <div class="info-item">
                <span>Table Number</span>
                <strong><?= e($order['table_number'] ?: 'N/A') ?></strong>
            </div>

            <div class="info-item">
                <span>Current Status</span>
                <strong><?= e($status) ?></strong>
            </div>
        </section>

    </div>

    <section class="detail-panel items-panel">
        <div class="panel-heading">
            <span class="panel-icon">🛍</span>
            <div>
                <h3>Ordered Items</h3>
                <p>Food and beverages selected by the customer</p>
            </div>
        </div>

        <div class="items-table-heading">
            <span>ITEM</span>
            <span>QUANTITY</span>
            <span>UNIT PRICE</span>
        </div>

        <?php if (is_array($items) && count($items) > 0): ?>

            <?php foreach ($items as $item): ?>
                <?php
                    $name = $item['name'] ?? 'Food item';
                    $quantity = max(1, (int)($item['quantity'] ?? 1));
                    $price = (float)($item['price'] ?? 0);
                ?>

                <div class="food-row">
                    <div class="food-name">
                        <span class="food-icon">☕</span>
                        <strong><?= e($name) ?></strong>
                    </div>

                    <span class="food-quantity">× <?= $quantity ?></span>

                    <strong class="food-price">
                        <?= $price > 0 ? '₹' . number_format($price, 2) : '—' ?>
                    </strong>
                </div>

            <?php endforeach; ?>

        <?php else: ?>
            <p>No food items found.</p>
        <?php endif; ?>
    </section>

    <div class="details-grid bottom-grid">

        <section class="detail-panel instructions-panel">
            <div class="panel-heading">
                <span class="panel-icon">✎</span>
                <div>
                    <h3>Special Instructions</h3>
                    <p>Customer's additional requests</p>
                </div>
            </div>

            <p class="instruction-text">
                <?= nl2br(e($order['special_instructions'] ?: 'No special instructions provided.')) ?>
            </p>
        </section>

        <section class="bill-panel">
            <span class="eyebrow">PAYMENT BREAKDOWN</span>
            <h3>Order Summary</h3>

            <div class="bill-row">
                <span>Subtotal</span>
                <strong>₹<?= number_format((float)$order['subtotal'], 2) ?></strong>
            </div>

            <div class="bill-row">
                <span>Tax</span>
                <strong>₹<?= number_format((float)$order['tax'], 2) ?></strong>
            </div>

            <div class="bill-total">
                <span>Total Amount</span>
                <strong>₹<?= number_format((float)$order['total'], 2) ?></strong>
            </div>

            <p class="bill-note">Payment integration can be added separately.</p>
        </section>

    </div>

</main>

</body>
</html>
