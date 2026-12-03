
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | BREW & BITE</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="navbar">
    <a href="index.php" class="logo">BREW <span>&</span> BITE</a>
    <nav>
        <a href="index.php">Home</a>
        <a href="cart.php">Cart</a>
    </nav>
</header>

<main class="page-container">
    <div class="section-heading">
        <p class="eyebrow">ALMOST THERE</p>
        <h2>Complete Your Order</h2>
    </div>

    <div class="checkout-layout">

        <form id="checkoutForm" class="checkout-form">

            <label for="customerName">Full Name</label>
            <input id="customerName" type="text"
                   maxlength="100" required
                   placeholder="Enter your name">

            <label for="phone">Phone Number</label>
            <input id="phone" type="tel"
                   required maxlength="15"
                   placeholder="Enter phone number">

            <label for="email">Email Address (optional)</label>
            <input id="email" type="email"
                   maxlength="100"
                   placeholder="Enter email">

            <label for="orderType">Order Type</label>
            <select id="orderType" required>
                <option value="">Choose order type</option>
                <option value="Dine-in">Dine-in</option>
                <option value="Takeaway">Takeaway</option>
            </select>

            <div id="tableField" hidden>
                <label for="tableNumber">Table Number</label>
                <input id="tableNumber" type="text"
                       maxlength="20"
                       placeholder="Enter table number">
            </div>

            <label for="instructions">Special Instructions</label>
            <textarea id="instructions"
                      placeholder="Any special request?"></textarea>

            <div class="payment-section">
                <h3>Choose Payment Method</h3>

                <label class="payment-option">
                    <input type="radio"
                           name="paymentMethod"
                           value="Pay at Cafe"
                           required>

                    <span>
                        <strong>Pay at Cafe</strong>
                        <small>Pay when you receive your order.</small>
                    </span>
                </label>

            </div>

            <button type="submit" class="primary-btn">
                Place Order
            </button>

            <p id="orderMessage" role="status"></p>

        </form>

        <div class="order-summary">
            <h3>Order Summary</h3>

            <div id="checkoutItems"></div>

            <p>
                Subtotal: ₹<span id="checkoutSubtotal">0.00</span>
            </p>

            <p>
                Demo tax (5%): ₹<span id="checkoutTax">0.00</span>
            </p>

            <h3>
                Total: ₹<span id="checkoutTotal">0.00</span>
            </h3>
        </div>

    </div>
</main>

<footer>
    <h2>BREW & BITE</h2>
    <p>Freshly brewed. Lovingly served.</p>
</footer>

<script src="script.js"></script>
</body>
</html>
