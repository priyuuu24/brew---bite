# BREW & BITE ☕

A Full-Stack Cafe Ordering System built to simplify online food ordering and cafe management.

## About the Project

BREW & BITE is a web-based cafe ordering application where customers can explore the food menu, add items to their cart, place orders and track their order status.

It also includes an admin dashboard to manage orders and menu items.

## Features

### Customer Features
- Browse food items by category.
- Search for food items.
- Add and remove items from the cart.
- Place dine-in and takeaway orders.
- Pay at the cafe.
- Track order status.
- View previous orders.

### Admin Features
- Secure admin login.
- View customer orders.
- Update order status.
- View order details.
- Manage food items.
- Control food availability.
- Search and filter orders.

## Technologies Used

- HTML
- CSS
- JavaScript
- PHP
- MySQL
- XAMPP

## Project Structure

- `index.php` – Homepage and food menu
- `cart.php` – Shopping cart
- `checkout.php` – Checkout page
- `save_order.php` – Saves customer orders
- `track_order.php` – Tracks order status
- `order_history.php` – Displays previous orders
- `get_menu.php` – Fetches menu items from the database
- `admin/` – Admin dashboard and management files

## Installation and Setup

1. Install XAMPP.
2. Clone or download this repository.
3. Place the project folder inside `htdocs`.
4. Start Apache and MySQL from XAMPP.
5. Create a MySQL database named `brew_bite`.
6. Open phpMyAdmin, select Import, and import `database/brew_bite_setup.sql`.
7. Configure your local database connection in `db.php`.
8. Open the project in your browser:

`http://localhost/brew-&-bite/`

## Payment

Currently, Pay at Cafe is supported. Online payment integration is planned for a future update.

## Future Improvements

- Online payment integration.
- Improved security and customer authentication.
- Enhanced admin features.

## Author

Developed as a BCA portfolio project.

**BREW & BITE – Making Cafe Ordering Easier!**