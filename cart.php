<?php
// cart.php - Shopping Cart & Easy Checkout
require_once "header.php";

$message = "";

// Initialize cart if not set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// 1. Handle "Add to Cart"
if (isset($_GET['action']) && $_GET['action'] == 'add' && isset($_GET['id'])) {
    $food_id = intval($_GET['id']);
    
    // Fetch food details from DB
    $item_query = "SELECT * FROM food_items WHERE id = $food_id";
    $item_res = mysqli_query($conn, $item_query);
    
    if ($item_res && mysqli_num_rows($item_res) > 0) {
        $food = mysqli_fetch_assoc($item_res);
        
        // If already in cart, increment quantity
        if (isset($_SESSION['cart'][$food_id])) {
            $_SESSION['cart'][$food_id]['quantity'] += 1;
        } else {
            $_SESSION['cart'][$food_id] = [
                'name'     => $food['name'],
                'price'    => $food['price'],
                'image'    => $food['image_url'],
                'quantity' => 1
            ];
        }
        $message = "Added <b>" . htmlspecialchars($food['name']) . "</b> to your cart!";
    }
}

// 2. Handle "Remove Item"
if (isset($_GET['action']) && $_GET['action'] == 'remove' && isset($_GET['id'])) {
    $food_id = intval($_GET['id']);
    if (isset($_SESSION['cart'][$food_id])) {
        unset($_SESSION['cart'][$food_id]);
        $message = "Item removed from cart.";
    }
}

// 3. Handle "Clear Cart"
if (isset($_GET['action']) && $_GET['action'] == 'clear') {
    $_SESSION['cart'] = [];
    $message = "Your cart has been cleared.";
}

// 4. Handle "Checkout & Place Order"
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['place_order'])) {
    $name    = mysqli_real_escape_string($conn, trim($_POST['customer_name']));
    $phone   = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $address = mysqli_real_escape_string($conn, trim($_POST['address']));
    $payment = "Cash on Delivery";

    if (!empty($name) && !empty($phone) && !empty($address) && !empty($_SESSION['cart'])) {
        // Calculate total
        $total_amount = 0;
        foreach ($_SESSION['cart'] as $item) {
            $total_amount += ($item['price'] * $item['quantity']);
        }

        // Insert into orders table
        $order_sql = "INSERT INTO orders (customer_name, phone, address, total_amount, payment_method, status) 
                      VALUES ('$name', '$phone', '$address', '$total_amount', '$payment', 'Pending')";
        
        if (mysqli_query($conn, $order_sql)) {
            $order_id = mysqli_insert_id($conn);

            // Insert each item into order_items table
            foreach ($_SESSION['cart'] as $item) {
                $item_name = mysqli_real_escape_string($conn, $item['name']);
                $item_price = $item['price'];
                $item_qty   = $item['quantity'];

                $item_sql = "INSERT INTO order_items (order_id, food_name, price, quantity) 
                             VALUES ('$order_id', '$item_name', '$item_price', '$item_qty')";
                mysqli_query($conn, $item_sql);
            }

            // Clear session cart
            $_SESSION['cart'] = [];

            // Redirect to success page
            echo "<script>window.location.href='order_success.php?id=$order_id';</script>";
            exit();
        } else {
            $message = "Failed to place order: " . mysqli_error($conn);
        }
    } else {
        $message = "Please fill in all the required customer details.";
    }
}

// Calculate Cart Totals
$grand_total = 0;
foreach ($_SESSION['cart'] as $item) {
    $grand_total += ($item['price'] * $item['quantity']);
}
?>

<div class="container">
    <div class="section-title">
        <h2>Your Food Cart 🛒</h2>
        <p>Review your selected items and confirm your order!</p>
    </div>

    <?php if (!empty($message)): ?>
        <div class="alert alert-success"><?php echo $message; ?></div>
    <?php endif; ?>

    <?php if (empty($_SESSION['cart'])): ?>
        <div style="text-align:center; padding: 50px 20px; background:#fff; border-radius:10px; border:1px solid #eee;">
            <p style="font-size: 50px; margin-bottom: 10px;">🍽️</p>
            <h3>Your cart is empty!</h3>
            <p style="color:#666; margin-bottom:20px;">Looks like you haven't picked anything delicious yet.</p>
            <a href="menu.php" class="btn-primary">Browse Delicious Menu &rarr;</a>
        </div>
    <?php else: ?>
        <div class="cart-layout">
            <!-- Left: Cart Items Table -->
            <div class="cart-table-card">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Dish</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($_SESSION['cart'] as $id => $item): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                                </td>
                                <td>৳ <?php echo number_format($item['price'], 2); ?></td>
                                <td><?php echo $item['quantity']; ?></td>
                                <td>৳ <?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                <td>
                                    <a href="cart.php?action=remove&id=<?php echo $id; ?>" class="btn-remove">❌ Remove</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div style="display:flex; justify-content:space-between; align-items:center; margin-top:20px;">
                    <a href="cart.php?action=clear" style="color:#e63946; font-size:14px; text-decoration:none; font-weight:600;">🗑️ Clear Entire Cart</a>
                    <h3 style="color:#1d3557;">Subtotal: <span style="color:#2a9d8f;">৳ <?php echo number_format($grand_total, 2); ?></span></h3>
                </div>
            </div>

            <!-- Right: Checkout Delivery Form -->
            <div class="checkout-card">
                <h3 style="margin-bottom:15px; color:#1d3557; border-bottom:1px solid #eee; padding-bottom:10px;">
                    🛵 Delivery Details
                </h3>

                <form method="POST" action="cart.php" id="checkoutForm">
                    <div class="form-group">
                        <label for="name">Your Full Name *</label>
                        <input type="text" name="customer_name" id="name" class="form-control" placeholder="e.g. Tanvir Ahmed" required>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number *</label>
                        <input type="tel" name="phone" id="phone" class="form-control" placeholder="e.g. 01712345678" required>
                    </div>

                    <div class="form-group">
                        <label for="address">Delivery Address *</label>
                        <textarea name="address" id="address" rows="3" class="form-control" placeholder="House, Road, Area (e.g. Dhanmondi, Dhaka)" required></textarea>
                    </div>

                    <div class="form-group">
                        <label>Payment Method</label>
                        <input type="text" class="form-control" value="💵 Cash on Delivery (COD)" readonly style="background:#e9ecef; cursor:not-allowed;">
                    </div>

                    <div style="background:#f1faee; padding:12px; border-radius:6px; margin-bottom:18px; border:1px solid #a8dadc;">
                        <div style="display:flex; justify-content:space-between; margin-bottom:5px;">
                            <span>Food Total:</span>
                            <b>৳ <?php echo number_format($grand_total, 2); ?></b>
                        </div>
                        <div style="display:flex; justify-content:space-between; margin-bottom:5px;">
                            <span>Delivery Fee:</span>
                            <b style="color:#2a9d8f;">FREE (Student Offer)</b>
                        </div>
                        <hr style="border:none; border-top:1px solid #ccc; margin:8px 0;">
                        <div style="display:flex; justify-content:space-between; font-size:16px;">
                            <b>Grand Total:</b>
                            <b style="color:#e63946;">৳ <?php echo number_format($grand_total, 2); ?></b>
                        </div>
                    </div>

                    <button type="submit" name="place_order" class="btn-primary btn-full">
                        Confirm & Place Order &rarr;
                    </button>
                </form>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once "footer.php"; ?>
