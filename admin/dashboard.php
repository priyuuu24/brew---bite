
<?php
require_once "auth.php";
require_once "../db.php";

$totalOrders = 0;
$totalRevenue = 0;

$statusCounts = [
    'Pending' => 0,
    'Preparing' => 0,
    'Completed' => 0
];

$statusResult = $conn->query(
    "SELECT order_status, COUNT(*) AS total FROM orders GROUP BY order_status"
);

if ($statusResult) {
    while ($row = $statusResult->fetch_assoc()) {
        if (isset($statusCounts[$row['order_status']])) {
            $statusCounts[$row['order_status']] = (int)$row['total'];
        }
    }
}

$stats = $conn->query(
    "SELECT COUNT(*) AS total_orders,
            COALESCE(SUM(total), 0) AS revenue
     FROM orders"
);

if ($stats) {
    $data = $stats->fetch_assoc();
    $totalOrders = (int)$data['total_orders'];
    $totalRevenue = (float)$data['revenue'];
}

$orders = $conn->query(
    "SELECT * FROM orders ORDER BY created_at DESC"
);

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Brew & Bite</title>
    <link rel="stylesheet" href="style.css?v=2">
</head>

<body class="admin-dashboard-page">

<header class="dashboard-header">
    <div class="brand">
        <span class="brand-icon">☕</span>
        <div>
            <h1>BREW & BITE</h1>
            <small>CAFE MANAGEMENT</small>
        </div>
    </div>

    <div class="header-right">
        <div class="admin-welcome">
            <span class="admin-avatar">A</span>
            <div>
                <strong><?= e($_SESSION['admin_username']) ?></strong>
                <small>Administrator</small>
            </div>
        </div>
        <a href="logout.php" class="logout-btn">Logout ↗</a>
    </div>
</header>

<main class="dashboard-container">

    <section class="welcome-section">
        <div>
            <span class="eyebrow">OVERVIEW / ADMINISTRATION</span>
            <h2>Dashboard Overview</h2>
            <p>Welcome back! Here's what's happening at your cafe.</p>
        </div>
        <div class="welcome-icon">☕</div>
    </section>

    <section class="stats">

        <div class="stat-card stat-orders">
            <div class="stat-top">
                <span>Total Orders</span>
                <span class="stat-icon">▤</span>
            </div>
            <h3><?= $totalOrders ?></h3>
            <p>All customer orders</p>
        </div>

        <div class="stat-card stat-revenue">
            <div class="stat-top">
                <span>Total Revenue</span>
                <span class="stat-icon">₹</span>
            </div>
            <h3>₹<?= number_format($totalRevenue, 2) ?></h3>
            <p>Value of all recorded orders</p>
        </div>

        <div class="stat-card stat-pending">
            <div class="stat-top">
                <span>Pending</span>
                <span class="stat-icon">◷</span>
            </div>
            <h3><?= $statusCounts['Pending'] ?></h3>
            <p>Awaiting preparation</p>
        </div>

        <div class="stat-card stat-preparing">
            <div class="stat-top">
                <span>Preparing</span>
                <span class="stat-icon">♨</span>
            </div>
            <h3><?= $statusCounts['Preparing'] ?></h3>
            <p>Currently in progress</p>
        </div>

        <div class="stat-card stat-completed">
            <div class="stat-top">
                <span>Completed</span>
                <span class="stat-icon">✓</span>
            </div>
            <h3><?= $statusCounts['Completed'] ?></h3>
            <p>Successfully completed</p>
        </div>

    </section>

    <section class="orders-section">

        <div class="orders-title">
            <div>
                <span class="eyebrow">ORDER MANAGEMENT</span>
                <h2>Customer Orders</h2>
                <p>View, update and manage all cafe orders.</p>
            </div>

            <span class="order-count"><?= $totalOrders ?> Orders</span>
        </div>

        <div class="order-controls">
            <div class="search-box">
                <span>⌕</span>
                <input
                    type="text"
                    id="orderSearch"
                    placeholder="Search customer name or phone..."
                >
            </div>

            <select id="statusFilter">
                <option value="all">All Orders</option>
                <option value="Pending">Pending</option>
                <option value="Preparing">Preparing</option>
                <option value="Completed">Completed</option>
            </select>
        </div>

        <div class="orders-container">

        <?php if ($orders && $orders->num_rows > 0): ?>

            <?php while ($order = $orders->fetch_assoc()): ?>

                <?php
                    $items = json_decode($order['items'], true);
                    $statusClass = strtolower($order['order_status']);
                ?>

                <article class="order-card"
                    data-name="<?= e($order['customer_name']) ?>"
                    data-phone="<?= e($order['phone']) ?>"
                    data-status="<?= e($order['order_status']) ?>">

                    <div class="order-card-top">
                        <div>
                            <span class="order-label">ORDER REFERENCE</span>
                            <h3>#<?= (int)$order['id'] ?></h3>
                        </div>

                        <span class="order-status <?= e($statusClass) ?>">
                            <?= e($order['order_status']) ?>
                        </span>
                    </div>

                    <div class="customer-preview">
                        <div class="customer-avatar">
                            <?= strtoupper(substr($order['customer_name'], 0, 1)) ?>
                        </div>
                        <div>
                            <strong><?= e($order['customer_name']) ?></strong>
                            <small><?= e($order['phone']) ?></small>
                        </div>
                    </div>

                    <div class="order-info">
                        <div>
                            <span>Order Type</span>
                            <strong><?= e($order['order_type']) ?></strong>
                        </div>
                        <div>
                            <span>Table</span>
                            <strong><?= e($order['table_number'] ?: 'N/A') ?></strong>
                        </div>
                    </div>

                    <div class="food-preview">
                        <h4>Ordered Items</h4>

                        <?php if (is_array($items)): ?>
                            <ul>
                                <?php foreach ($items as $item): ?>
                                    <li>
                                        <span><?= e($item['name'] ?? 'Food item') ?></span>
                                        <strong>× <?= (int)($item['quantity'] ?? 1) ?></strong>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <p>Unable to read order items.</p>
                        <?php endif; ?>
                    </div>

                    <div class="order-total">
                        <span>Order Total</span>
                        <strong>₹<?= number_format((float)$order['total'], 2) ?></strong>
                    </div>

                    <a href="view_order.php?id=<?= (int)$order['id'] ?>"
                       class="view-btn">
                        View Full Details →
                    </a>

                    <form action="update_status.php" method="POST" class="status-form">

                        <input type="hidden" name="csrf_token"
                               value="<?= e($_SESSION['csrf_token']) ?>">

                        <input type="hidden" name="order_id"
                               value="<?= (int)$order['id'] ?>">

                        <label>Update Order Status</label>

                        <select name="order_status" required>
                            <option value="Pending" <?= $order['order_status'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="Preparing" <?= $order['order_status'] === 'Preparing' ? 'selected' : '' ?>>Preparing</option>
                            <option value="Completed" <?= $order['order_status'] === 'Completed' ? 'selected' : '' ?>>Completed</option>
                        </select>

                        <button type="submit">Save Status</button>
                    </form>

                    <form action="delete_order.php" method="POST"
                          onsubmit="return confirm('Are you sure you want to permanently delete this order?');">

                        <input type="hidden" name="csrf_token"
                               value="<?= e($_SESSION['csrf_token']) ?>">

                        <input type="hidden" name="order_id"
                               value="<?= (int)$order['id'] ?>">

                        <button type="submit" class="delete-btn">
                            Delete Order
                        </button>
                    </form>

                    <p class="order-date">Placed: <?= e($order['created_at']) ?></p>

                </article>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="empty-orders">
                <span>☕</span>
                <h3>No Orders Yet</h3>
                <p>Customer orders will appear here when someone places an order.</p>
            </div>

        <?php endif; ?>

        </div>
    </section>

</main>

<script src="admin-script.js"></script>
</body>
</html>
