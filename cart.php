
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart | BREW & BITE</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="navbar">
    <a href="index.php" class="logo">BREW <span>&</span> BITE</a>
    <nav>
        <a href="index.php">Home</a>
        <a href="index.php#menu">Menu</a>
        <a href="cart.php">Cart</a>
    </nav>
</header>

<main class="page-container">
    <div class="section-heading">
        <p class="eyebrow">YOUR SELECTION</p>
        <h2>Your Shopping Cart</h2>
    </div>

    <div id="cartItems"></div>

    <div class="cart-summary" id="cartSummary">
        <p>Subtotal: ₹<span id="cartSubtotal">0.00</span></p>
        <p>Demo tax (5%): ₹<span id="cartTax">0.00</span></p>
        <h3>Total: ₹<span id="cartTotal">0.00</span></h3>

        <a href="checkout.php" class="primary-btn" id="checkoutButton">
            Proceed to Checkout
        </a>
    </div>

    <a href="index.php#menu" class="back-link">← Continue Shopping</a>
</main>

<footer>
    <h2>BREW & BITE</h2>
    <p>Freshly brewed. Lovingly served.</p>
</footer>

<script src="script.js"></script>
</body>
</html>
