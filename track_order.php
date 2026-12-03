
<?php
require_once "db.php";

$order = null;
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $orderId = filter_input(INPUT_POST, "order_id", FILTER_VALIDATE_INT);
    $phone = trim($_POST["phone"] ?? "");

    if (!$orderId || $phone === "") {
        $error = "Please enter a valid Order ID and phone number.";
    } else {
        $stmt = $conn->prepare(
            "SELECT id, customer_name, phone, items, total,
                    order_status, created_at
             FROM orders
             WHERE id = ? AND phone = ?
             LIMIT 1"
        );

        $stmt->bind_param("is", $orderId, $phone);
        $stmt->execute();

        $result = $stmt->get_result();
        $order = $result->fetch_assoc();

        if (!$order) {
            $error = "No matching order found. Please check your details.";
        }

        $stmt->close();
    }
}

$items = [];

if ($order) {
    $items = json_decode($order["items"], true) ?? [];
}

$status = $order["order_status"] ?? "";

$steps = [
    "Pending" => "Order Received",
    "Preparing" => "Preparing Your Food",
    "Completed" => "Order Completed"
];

$currentStep = array_search($status, array_keys($steps), true);
if ($currentStep === false) {
    $currentStep = -1;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Order | BREW & BITE</title>
    <link rel="stylesheet" href="style.css">

    <style>
        .tracking-container {
            max-width: 650px;
            margin: 60px auto;
            padding: 30px;
        }

        .tracking-card {
            background: white;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 5px 25px rgba(0,0,0,.08);
        }

        .tracking-form input {
            width: 100%;
            padding: 13px;
            margin: 8px 0 18px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .tracking-form button {
            width: 100%;
            border: none;
            cursor: pointer;
        }

        .tracking-error {
            color: #c0392b;
            margin-top: 15px;
        }

        .tracking-steps {
            margin-top: 30px;
        }

        .tracking-step {
            padding: 15px;
            margin-bottom: 12px;
            border-radius: 10px;
            background: #f5f5f5;
            color: #777;
        }

        .tracking-step.active {
            background: #e8f3e9;
            color: #276738;
            font-weight: bold;
        }

        .order-info {
            margin-top: 25px;
            line-height: 1.9;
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

<main class="tracking-container">

    <div class="section-heading">
        <p class="eyebrow">BREW & BITE</p>
        <h2>Track Your Order</h2>
        <p>Enter your order details to check its progress.</p>
    </div>

    <div class="tracking-card">

        <form method="POST" class="tracking-form">
<input
    type="number"
    id="order_id"
    name="order_id"
    min="1"
    required
    placeholder="Enter your order ID"
    value="<?= htmlspecialchars($_GET['order_id'] ?? '') ?>"
>
            <label for="phone">Phone Number</label>
            <input
                type="tel"
                id="phone"
                name="phone"
                maxlength="15"
                required
                placeholder="Enter your registered phone number"
            >

            <button type="submit" class="primary-btn">
                Track My Order
            </button>

        </form>

        <?php if ($error): ?>
            <p class="tracking-error">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>

        <?php if ($order): ?>

            <div class="order-info">
                <h3>Order #<?= (int)$order["id"] ?></h3>

                <p>
                    Customer:
                    <?= htmlspecialchars($order["customer_name"]) ?>
                </p>

                <p>
                    Order Date:
                    <?= htmlspecialchars($order["created_at"]) ?>
                </p>

                <p>
                    Total: ₹<?= number_format((float)$order["total"], 2) ?>
                </p>

                <h3>Order Status: <?= htmlspecialchars($status) ?></h3>
            </div>

            <div class="tracking-steps">

                <?php foreach ($steps as $key => $label): ?>
                    <div class="tracking-step
                        <?= array_search($key, array_keys($steps), true) <= $currentStep
                            ? 'active' : '' ?>">
                        <?= array_search($key, array_keys($steps), true) <= $currentStep
                            ? '✓' : '○' ?>
                        <?= htmlspecialchars($label) ?>
                    </div>
                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </div>

</main>

<footer>
    <h2>BREW & BITE</h2>
    <p>Freshly brewed. Lovingly served.</p>
</footer>

</body>
</html>
