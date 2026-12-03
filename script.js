
// ========================================
// BREW & BITE - FOOD MENU
// ========================================


// ========================================
// LOAD FOOD ITEMS FROM MYSQL
// ========================================

let foods = [];

// ========================================
// CART STORAGE
// ========================================

let cart = [];

try {
    const savedCart = JSON.parse(
        localStorage.getItem("brewCart") || "[]"
    );

    if (Array.isArray(savedCart)) {
        cart = savedCart;
    }
} catch (error) {
    cart = [];
}

function saveCart() {
    localStorage.setItem("brewCart", JSON.stringify(cart));
}

function money(amount) {
    return Number(amount).toFixed(2);
}

// ========================================
// DISPLAY FOOD MENU
// ========================================

const foodContainer = document.getElementById("foodContainer");

function displayFoods(list) {

    if (!foodContainer) return;

    foodContainer.innerHTML = "";

    if (list.length === 0) {
        foodContainer.textContent = "No food items found.";
        return;
    }

    list.forEach(food => {

        const card = document.createElement("div");
        card.className = "food-card";

        const image = document.createElement("img");
        image.src = food.image;
        image.alt = food.name;
        image.loading = "lazy";

        image.onerror = function () {
            this.onerror = null;
            this.src =
                "https://placehold.co/600x400/f1e4d5/493025?text=" +
                encodeURIComponent(food.name);
        };

        const details = document.createElement("div");
        details.className = "food-details";

        const category = document.createElement("p");
        category.className = "food-category";
        category.textContent = food.category;

        const name = document.createElement("h3");
        name.textContent = food.name;

        const description = document.createElement("p");
        description.textContent = food.description;

        const bottom = document.createElement("div");
        bottom.className = "food-bottom";

        const price = document.createElement("strong");
        price.className = "food-price";
        price.textContent = "₹" + food.price;

        const button = document.createElement("button");
        button.className = "add-btn";
        button.textContent = "Add to Cart";

        button.addEventListener("click", () => addToCart(food.id));

        bottom.append(price, button);
        details.append(category, name, description, bottom);
        card.append(image, details);

        foodContainer.appendChild(card);
    });
}

// ========================================
// SEARCH AND CATEGORY FILTER
// ========================================

let selectedCategory = "All";

const searchInput = document.getElementById("searchInput");
const categoryButtons = document.querySelectorAll(".category-btn");

function filterFoods() {

    const searchText = searchInput
        ? searchInput.value.toLowerCase().trim()
        : "";

    const filteredFoods = foods.filter(food => {

        const matchesCategory =
            selectedCategory === "All" ||
            food.category === selectedCategory;

        const matchesSearch =
            food.name.toLowerCase().includes(searchText) ||
            food.category.toLowerCase().includes(searchText);

        return matchesCategory && matchesSearch;
    });

    displayFoods(filteredFoods);
}

if (searchInput) {
    searchInput.addEventListener("input", filterFoods);
}

categoryButtons.forEach(button => {

    button.addEventListener("click", () => {

        categoryButtons.forEach(btn =>
            btn.classList.remove("active")
        );

        button.classList.add("active");

        selectedCategory = button.dataset.category;

        filterFoods();
    });
});

// ========================================
// ADD FOOD TO CART
// ========================================

function addToCart(foodId) {

    const food = foods.find(item => item.id === foodId);

    if (!food) return;

    const existingItem = cart.find(item => item.id === foodId);

    if (existingItem) {
        existingItem.quantity++;
    } else {
        cart.push({
            ...food,
            quantity: 1
        });
    }

    saveCart();
    updateCartCount();

    alert(food.name + " added to your cart!");
}

// ========================================
// CART COUNT
// ========================================

function updateCartCount() {

    const count = document.getElementById("cartCount");

    if (count) {

        const totalQuantity = cart.reduce(
            (sum, item) => sum + Number(item.quantity),
            0
        );

        count.textContent = totalQuantity;
    }
}

// ========================================
// CART PAGE
// ========================================

const cartItemsContainer = document.getElementById("cartItems");

function calculateSubtotal() {

    return cart.reduce((sum, item) => {
        return sum + Number(item.price) * Number(item.quantity);
    }, 0);
}

function updateCartTotals(prefix) {

    const subtotal = calculateSubtotal();
    const tax = subtotal * 0.05;
    const total = subtotal + tax;

    const subtotalElement = document.getElementById(prefix + "Subtotal");
    const taxElement = document.getElementById(prefix + "Tax");
    const totalElement = document.getElementById(prefix + "Total");

    if (subtotalElement) subtotalElement.textContent = money(subtotal);
    if (taxElement) taxElement.textContent = money(tax);
    if (totalElement) totalElement.textContent = money(total);
}

function displayCart() {

    if (!cartItemsContainer) return;

    cartItemsContainer.innerHTML = "";

    const summary = document.getElementById("cartSummary");

    if (cart.length === 0) {

        cartItemsContainer.innerHTML =
            '<div class="empty-cart"><h3>Your cart is empty!</h3>' +
            '<p>Add something delicious from our menu.</p>' +
            '<a href="index.php#menu" class="primary-btn">Explore Menu</a></div>';

        if (summary) summary.hidden = true;

        return;
    }

    if (summary) summary.hidden = false;

    cart.forEach(item => {

        const row = document.createElement("div");
        row.className = "cart-item";

        const image = document.createElement("img");
        image.src = item.image;
        image.alt = item.name;

        image.onerror = function () {
            this.onerror = null;
            this.src = "https://placehold.co/120x100/f1e4d5/493025?text=Food";
        };

        const info = document.createElement("div");
        info.className = "cart-item-info";

        const title = document.createElement("h3");
        title.textContent = item.name;

        const price = document.createElement("p");
        price.textContent = "₹" + item.price + " each";

        const lineTotal = document.createElement("strong");
        lineTotal.textContent =
            "₹" + money(item.price * item.quantity);

        info.append(title, price, lineTotal);

        const controls = document.createElement("div");
        controls.className = "quantity-controls";

        const minus = document.createElement("button");
        minus.textContent = "−";
        minus.setAttribute("aria-label", "Decrease quantity");

        minus.addEventListener("click", () =>
            changeQuantity(item.id, -1)
        );

        const quantity = document.createElement("span");
        quantity.textContent = item.quantity;

        const plus = document.createElement("button");
        plus.textContent = "+";
        plus.setAttribute("aria-label", "Increase quantity");

        plus.addEventListener("click", () =>
            changeQuantity(item.id, 1)
        );

        controls.append(minus, quantity, plus);

        const remove = document.createElement("button");
        remove.className = "remove-btn";
        remove.textContent = "Remove";

        remove.addEventListener("click", () =>
            removeFromCart(item.id)
        );

        row.append(image, info, controls, remove);
        cartItemsContainer.appendChild(row);
    });

    updateCartTotals("cart");
}

function changeQuantity(foodId, amount) {

    const item = cart.find(item => item.id === foodId);

    if (!item) return;

    item.quantity += amount;

    if (item.quantity <= 0) {
        cart = cart.filter(item => item.id !== foodId);
    }

    saveCart();
    displayCart();
    updateCartCount();
}

function removeFromCart(foodId) {

    cart = cart.filter(item => item.id !== foodId);

    saveCart();
    displayCart();
    updateCartCount();
}

// ========================================
// CHECKOUT PAGE
// ========================================

const checkoutItems = document.getElementById("checkoutItems");

function displayCheckout() {

    if (!checkoutItems) return;

    checkoutItems.innerHTML = "";

    if (cart.length === 0) {

        checkoutItems.textContent = "Your cart is empty.";

        const form = document.getElementById("checkoutForm");

        if (form) form.hidden = true;

        return;
    }

    cart.forEach(item => {

        const line = document.createElement("p");

        line.textContent =
            item.name + " × " + item.quantity +
            " = ₹" + money(item.price * item.quantity);

        checkoutItems.appendChild(line);
    });

    updateCartTotals("checkout");
}

// ========================================
// DINE-IN / TAKEAWAY TABLE FIELD
// ========================================

const orderType = document.getElementById("orderType");
const tableField = document.getElementById("tableField");
const tableNumber = document.getElementById("tableNumber");

function updateTableField() {

    if (!orderType || !tableField) return;

    const isDineIn = orderType.value === "Dine-in";

    tableField.hidden = !isDineIn;

    if (tableNumber) {
        tableNumber.required = isDineIn;
    }
}

if (orderType) {
    orderType.addEventListener("change", updateTableField);
    updateTableField();
}

// ========================================
// SAVE ORDER TO MYSQL - PAY AT CAFE
// ========================================

const checkoutForm = document.getElementById("checkoutForm");

if (checkoutForm) {

    checkoutForm.addEventListener("submit", async function(event) {

        event.preventDefault();

        if (cart.length === 0) {
            alert("Your cart is empty!");
            return;
        }

        const message = document.getElementById("orderMessage");

        const submitButton = checkoutForm.querySelector(
            'button[type="submit"]'
        );

        const selectedPayment = document.querySelector(
            'input[name="paymentMethod"]:checked'
        );

        if (!selectedPayment) {
            message.textContent = "Please select a payment method.";
            return;
        }

        if (selectedPayment.value !== "Pay at Cafe") {
            message.textContent = "This payment method is not available yet.";
            return;
        }

        const orderData = {

            customer_name: document.getElementById("customerName").value.trim(),

            phone: document.getElementById("phone").value.trim(),

            email: document.getElementById("email").value.trim(),

            order_type: document.getElementById("orderType").value,

            table_number: document.getElementById("tableNumber").value.trim(),

            special_instructions:
                document.getElementById("instructions").value.trim(),

            payment_method: selectedPayment.value,

            items: cart.map(item => ({
                name: item.name,
                quantity: Number(item.quantity)
            }))
        };

        submitButton.disabled = true;
        message.textContent = "Placing your order...";

        try {

            const response = await fetch("save_order.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify(orderData)
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(
                    result.message || "Order could not be saved."
                );
            }

            message.innerHTML = `
                <strong>Order placed successfully!</strong><br>
                Your Order Number: #${result.order_id}<br>
                <a href="track_order.php?order_id=${encodeURIComponent(result.order_id)}"
                   style="display:inline-block; margin-top:12px; color:#6f4e37; font-weight:bold;">
                   Track Your Order →
                </a>
            `;

            cart = [];

            saveCart();
            updateCartCount();

            checkoutForm.reset();
            updateTableField();

            displayCheckout();

        } catch (error) {

            message.textContent = error.message;

        } finally {

            submitButton.disabled = false;
        }
    });
}

// ========================================
// LOAD MENU FROM MYSQL
// ========================================

async function loadFoods() {

    if (foodContainer) {
        foodContainer.textContent = "Loading menu...";
    }

    try {

        const response = await fetch("get_menu.php");

        if (!response.ok) {
            throw new Error("Could not load the menu from the server.");
        }

        const result = await response.json();

        if (!result.success || !Array.isArray(result.foods)) {
            throw new Error(result.message || "Invalid menu response.");
        }

        foods = result.foods.map(food => ({
            ...food,
            id: Number(food.id),
            price: Number(food.price)
        }));

        filterFoods();

    } catch (error) {

        console.error("Menu loading error:", error);

        if (foodContainer) {
            foodContainer.textContent =
                "Sorry, the menu could not be loaded. Please refresh the page.";
        }
    }
}

// ========================================
// START WEBSITE
// ========================================

displayCart();
displayCheckout();
updateCartCount();
loadFoods();
