
<?php

header("Content-Type: application/json");

require_once "db.php";

function respond($status, $message, $extra = []) {
    http_response_code($status);

    echo json_encode(array_merge([
        "success" => false,
        "message" => $message
    ], $extra));

    exit;
}

// Only allow POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    respond(405, "Invalid request method.");
}

// Read JSON data
$data = json_decode(file_get_contents("php://input"), true);

if (!is_array($data)) {
    respond(400, "Invalid order data.");
}

// Customer details
$name = trim($data["customer_name"] ?? "");
$phone = trim($data["phone"] ?? "");
$email = trim($data["email"] ?? "");

$orderType = $data["order_type"] ?? "";

$tableNumber = trim($data["table_number"] ?? "");

$instructions = trim(
    $data["special_instructions"] ?? ""
);

$cartItems = $data["items"] ?? [];

// Payment details
$paymentMethod = trim(
    $data["payment_method"] ?? ""
);

if ($paymentMethod !== "Pay at Cafe") {
    respond(400, "Please select an available payment method.");
}

$paymentStatus = "Pending";

// Validate customer details
if ($name === "" || $phone === "") {
    respond(400, "Name and phone are required.");
}

if (
    strlen($name) > 100 ||
    !preg_match('/^[0-9+\-\s]{7,15}$/', $phone)
) {
    respond(400, "Please enter valid customer details.");
}

if (
    $email !== "" &&
    (
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 100
    )
) {
    respond(400, "Please enter a valid email address.");
}

// Validate order type
if (!in_array($orderType, ["Dine-in", "Takeaway"], true)) {
    respond(400, "Please select a valid order type.");
}

if ($orderType === "Dine-in" && $tableNumber === "") {
    respond(400, "Please enter your table number.");
}

if ($orderType === "Takeaway") {
    $tableNumber = "";
}

// Validate cart
if (!is_array($cartItems) || count($cartItems) === 0) {
    respond(400, "Your cart is empty.");
}

// Server-side menu prices
$menu = [
    "Cold Coffee" => 99,
    "Cappuccino" => 119,
    "Veg Burger" => 99,
    "Cheese Pizza" => 179,
    "French Fries" => 89,
    "Sandwich" => 119,
    "Chocolate Brownie" => 119,
    "Cheesecake" => 149
];

$items = [];
$subtotal = 0;

// Calculate order total
foreach ($cartItems as $item) {

    $itemName = trim($item["name"] ?? "");

    $quantity = filter_var(
        $item["quantity"] ?? null,
        FILTER_VALIDATE_INT
    );

    if (
        !isset($menu[$itemName]) ||
        $quantity === false ||
        $quantity < 1 ||
        $quantity > 50
    ) {
        respond(400, "Invalid food item or quantity.");
    }

    $price = $menu[$itemName];

    $lineTotal = $price * $quantity;

    $items[] = [
        "name" => $itemName,
        "price" => $price,
        "quantity" => $quantity,
        "line_total" => $lineTotal
    ];

    $subtotal += $lineTotal;
}

// Calculate demo tax
$tax = round($subtotal * 0.05, 2);

$total = $subtotal + $tax;

$itemsJson = json_encode($items);

if ($itemsJson === false) {
    respond(500, "Could not process order items.");
}

// Insert order into database
$sql = "INSERT INTO orders
(
    customer_name,
    phone,
    email,
    order_type,
    table_number,
    special_instructions,
    items,
    subtotal,
    tax,
    total,
    payment_method,
    payment_status
)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    respond(500, "Could not prepare the order.");
}

$stmt->bind_param(
    "sssssssdddss",
    $name,
    $phone,
    $email,
    $orderType,
    $tableNumber,
    $instructions,
    $itemsJson,
    $subtotal,
    $tax,
    $total,
    $paymentMethod,
    $paymentStatus
);

// Save order
if (!$stmt->execute()) {

    $stmt->close();
    $conn->close();

    respond(500, "Order could not be saved.");
}

$orderId = $stmt->insert_id;

$stmt->close();
$conn->close();

// Success response
echo json_encode([
    "success" => true,
    "message" => "Your order has been saved successfully!",
    "order_id" => $orderId,
    "total" => $total,
    "payment_method" => $paymentMethod,
    "payment_status" => $paymentStatus
]);

?>
