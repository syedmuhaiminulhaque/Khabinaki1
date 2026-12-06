<?php
// header.php - Navigation bar and site header
require_once "db_connect.php";

// Calculate total items in cart
$cart_count = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Khabi Naki? - Tasty Food Shop</title>
    <!-- Simple Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Top Navigation Bar -->
    <header class="navbar">
        <div class="nav-container">
            <a href="index.php" class="logo">
                <span class="logo-icon">🍔</span> Khabi <span class="logo-accent">Naki?</span>
            </a>

            <nav>
                <ul class="nav-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="menu.php">Food Menu</a></li>
                    <li><a href="contact.php">Contact Us</a></li>
                    <li>
                        <a href="cart.php" class="cart-btn">
                            🛒 Cart <span class="badge"><?php echo $cart_count; ?></span>
                        </a>
                    </li>
                    <li><a href="admin.php" class="admin-link">⚙️ Admin</a></li>
                </ul>
            </nav>
        </div>
    </header>
