
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BREW & BITE | Cafe</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="navbar">
    <a href="index.php" class="logo">BREW <span>&</span> BITE</a>

    <nav>
        <a href="#home">Home</a>
        <a href="#menu">Menu</a>
        <a href="#about">About</a>
        <a href="cart.php" class="nav-cart">
            Cart (<span id="cartCount">0</span>)
        </a>
    </nav>
</header>

<section class="hero" id="home">
    <div class="hero-content">
        <p class="eyebrow">GOOD FOOD. GOOD MOOD.</p>
        <h1>Your Daily Dose of <span>Happiness.</span></h1>
        <p>
            Freshly brewed coffee, delicious bites and
            beautiful moments. Welcome to Brew & Bite.
        </p>
        <a href="#menu" class="primary-btn">Explore Menu</a>
    </div>
</section>

<section class="menu-section" id="menu">

    <div class="section-heading">
        <p class="eyebrow">MADE WITH LOVE</p>
        <h2>Our Delicious Menu</h2>
        <p>Find your favourite food and make your day better.</p>
    </div>

    <div class="menu-tools">
        <input
            type="search"
            id="searchInput"
            placeholder="Search coffee, pizza, burger..."
        >

        <div class="categories">
            <button class="category-btn active" data-category="All">All</button>
            <button class="category-btn" data-category="Coffee">Coffee</button>
            <button class="category-btn" data-category="Fast Food">Fast Food</button>
            <button class="category-btn" data-category="Snacks">Snacks</button>
            <button class="category-btn" data-category="Desserts">Desserts</button>
        </div>
    </div>

    <div id="foodContainer" class="food-container">
        <p>Loading delicious food...</p>
    </div>

</section>

<section class="about-section" id="about">
    <div>
        <p class="eyebrow">OUR STORY</p>
        <h2>A Little Happiness in Every Bite.</h2>
        <p>
            BREW & BITE is a cozy cafe made for coffee lovers,
            food explorers and people who love good moments.
            Enjoy fresh food, warm coffee and friendly service.
        </p>
    </div>
</section>

<footer>
    <h2>BREW & BITE</h2>
    <p>Freshly brewed. Lovingly served.</p>
    <p>© 2026 BREW & BITE. All rights reserved.</p>
</footer>

<script src="script.js"></script>
</body>
</html>
