
<?php
require_once "db.php";

$orders = [];
$error = "";
$phone = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $phone = trim($_POST["phone"] ?? "");

    if (!preg_match('/^[0-9]{10,15}$/', $phone)) {
        $error = "Please enter a valid phone number.";
    } else {

        $stmt = $conn->prepare(
            "SELECT id, customer_name, phone, items,
                    subtotal, tax, total, order_status,
                    payment_method, payment_status, created_at
             FROM orders
             WHERE phone = ?
             ORDER BY created_at DESC"
        );

        $stmt->bind_param("s", $phone);
        $stmt->execute();

        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $orders[] = $row;
        }

        $stmt->close();

        if (empty($orders)) {
            $error = "No previous orders found for this phone number.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Order History | BREW & BITE</title>

    <link rel="stylesheet" href="style.css">

    <style>
        .history-container {
            max-width: 950px;
            margin: 50px auto;
            padding: 20px;
        }

        .history-search {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 18px rgba(0,0,0,.07);
            margin-bottom: 30px;
        }

        .history-search input {
            width: 100%;
            padding: 13px;
            margin: 12px 0;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .history-card {
            background: white;
            padding: 24px;
            border-radius: 15px;
            margin-bottom: 22px;
            box-shadow: 0 4px 18px rgba(0,0,0,.07);
        }

        .history-card h3 {
            color: #6f4e37;
        }

        .history-items {
            background: #faf7f2;
            padding: 15px;
            border-radius: 10px;
            margin: 15px 0;
        }

        .history-meta {
            line-height: 1.9;
        }

        .history-status {
            font-weight: bold;
            color: #6f4e37;
        }

        .history-error {
            color: #c0392b;
            margin-top: 15px;
        }

        .track-link {
            display: inline-block;
            margin-top: 12px;
            color: #6f4e37;
            font-weight: bold;
            text-decoration: none;
        }

        .history-empty {
            text-align: center;
            padding: 25px;
        }
    </style>
</head>

<body>

<header class="navbar">
    <a href="index.php" class="logo">BREW <span>&</span> BITE</a>

    <nav>
        <a href="index.php">Home</a>
        <a href="cart.php">Cart</a>
    </nav>
</header>

<main class="history-container">

    <div class="section-heading">
        <p class="eyebrow">BREW & BITE</p>
        <h2>My Order History</h2>
        <p>View your previous cafe orders.</p>
    </div>

    <div class="history-search">

        <form method="POST">

            <label for="phone">Registered Phone Number</label>

            <input
                type="tel"
                id="phone"
                name="phone"
                maxlength="15"
                required
                placeholder="Enter your phone number"
                value="<?= htmlspecialchars($phone) ?>"
            >

            <button type="submit" class="primary-btn">
                View My Orders
            </button>

        </form>

        <?php if ($error): ?>
            <p class="history-error">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>

    </div>

    <?php if (!empty($orders)): ?>

        <h2>Your Previous Orders (<?= count($orders) ?>)</h2>

        <?php foreach ($orders as $order): ?>

            <?php
            $items = json_decode($order["items"], true) ?? [];
            ?>

            <div class="history-card">

                <h3>Order #<?= (int)$order["id"] ?></h3>

                <div class="history-meta">

                    <p>
                        <strong>Date:</strong>
                        <?= htmlspecialchars($order["created_at"]) ?>
                    </p>

                    <p>
                        <strong>Customer:</strong>
                        <?= htmlspecialchars($order["customer_name"]) ?>
                    </p>

                    <p>
                        <strong>Status:</strong>
                        <span class="history-status">
                            <?= htmlspecialchars($order["order_status"]) ?>
                        </span>
                    </p>

                    <p>
                        <strong>Payment:</strong>
                        <?= htmlspecialchars($order["payment_method"] ?? "Not available") ?>
                    </p>

                    <p>
                        <strong>Payment Status:</strong>
                        <?= htmlspecialchars($order["payment_status"] ?? "Not available") ?>
                    </p>

                </div>

                <div class="history-items">

                    <strong>Ordered Items</strong>

                    <?php foreach ($items as $item): ?>

                        <p>
                            <?= htmlspecialchars($item["name"] ?? "Food item") ?>
                            × <?= (int)($item["quantity"] ?? 0) ?>
                            — ₹<?= number_format((float)($item["line_total"] ?? 0), 2) ?>
                        </p>

                    <?php endforeach; ?>

                </div>

                <h3>
                    Total: ₹<?= number_format((float)$order["total"], 2) ?>
                </h3>

                <a
                    class="track-link"
                    href="track_order.php?order_id=<?= (int)$order["id"] ?>"
                >
                    Track This Order →
                </a>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</main>

<footer>
    <h2>BREW & BITE</h2>
    <p>Freshly brewed. Lovingly served.</p>
</footer>

</body>
</html>
