<?php
// order_success.php - Order Placement Confirmation Page
require_once "header.php";

$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$order_query = "SELECT * FROM orders WHERE id = $order_id";
$order_res = mysqli_query($conn, $order_query);
$order = ($order_res && mysqli_num_rows($order_res) > 0) ? mysqli_fetch_assoc($order_res) : null;

$items_query = "SELECT * FROM order_items WHERE order_id = $order_id";
$items_res = mysqli_query($conn, $items_query);
?>

<div class="container" style="max-width: 650px;">
    <?php if ($order): ?>
        <div style="background:#ffffff; border:1px solid #d4edda; border-radius:12px; padding:35px 25px; text-align:center; box-shadow:0 4px 15px rgba(0,0,0,0.05);">
            <div style="font-size: 55px; margin-bottom: 10px;">🎉</div>
            <h2 style="color:#2a9d8f; margin-bottom: 8px;">Order Placed Successfully!</h2>
            <p style="color:#555; margin-bottom: 25px;">
                Thank you, <b><?php echo htmlspecialchars($order['customer_name']); ?></b>! Your order has been sent to our kitchen.
            </p>

            <div style="background:#f8f9fa; border:1px solid #eee; border-radius:8px; padding:18px; text-align:left; margin-bottom:25px;">
                <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
                    <span>Order Tracking ID:</span>
                    <b>#KB-<?php echo str_pad($order['id'], 4, '0', STR_PAD_LEFT); ?></b>
                </div>
                <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
                    <span>Customer Phone:</span>
                    <span><?php echo htmlspecialchars($order['phone']); ?></span>
                </div>
                <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
                    <span>Delivery Address:</span>
                    <span><?php echo htmlspecialchars($order['address']); ?></span>
                </div>
                <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
                    <span>Payment Status:</span>
                    <span style="color:#e63946; font-weight:600;">Cash on Delivery (Pending)</span>
                </div>
                <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
                    <span>Order Status:</span>
                    <span style="background:#fff3cd; color:#856404; padding:2px 8px; border-radius:4px; font-size:12px; font-weight:bold;">
                        <?php echo htmlspecialchars($order['status']); ?>
                    </span>
                </div>

                <hr style="border:none; border-top:1px solid #ddd; margin:12px 0;">
                
                <h4 style="margin-bottom:10px; color:#1d3557;">Ordered Items:</h4>
                <ul style="list-style:none; padding:0; margin-bottom:10px;">
                    <?php while ($it = mysqli_fetch_assoc($items_res)): ?>
                        <li style="display:flex; justify-content:space-between; margin-bottom:5px; font-size:14px;">
                            <span><?php echo htmlspecialchars($it['food_name']); ?> &times; <?php echo $it['quantity']; ?></span>
                            <span>৳ <?php echo number_format($it['price'] * $it['quantity'], 2); ?></span>
                        </li>
                    <?php endwhile; ?>
                </ul>

                <hr style="border:none; border-top:1px solid #ddd; margin:12px 0;">
                <div style="display:flex; justify-content:space-between; font-size:16px;">
                    <b>Total Amount to Pay:</b>
                    <b style="color:#e63946;">৳ <?php echo number_format($order['total_amount'], 2); ?></b>
                </div>
            </div>

            <div style="display:flex; justify-content:center; gap:12px;">
                <a href="menu.php" class="btn-primary">Order More Food &rarr;</a>
                <a href="index.php" class="btn-secondary" style="border:1px solid #ccc;">Back to Home</a>
            </div>
        </div>
    <?php else: ?>
        <div style="text-align:center; padding:50px;">
            <h3>Order Not Found</h3>
            <p>Could not find the requested order.</p>
            <a href="index.php" class="btn-primary">Go Home</a>
        </div>
    <?php endif; ?>
</div>

<?php require_once "footer.php"; ?>
