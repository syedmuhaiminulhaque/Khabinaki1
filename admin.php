<?php
// admin.php - Simple Beginner-Friendly Admin Dashboard for Khabi Naki
require_once "header.php";

$admin_msg = "";

// 1. Update Order Status
if (isset($_GET['action']) && $_GET['action'] == 'update_status' && isset($_GET['order_id']) && isset($_GET['status'])) {
    $oid = intval($_GET['order_id']);
    $new_status = mysqli_real_escape_string($conn, $_GET['status']);
    
    $up_sql = "UPDATE orders SET status = '$new_status' WHERE id = $oid";
    if (mysqli_query($conn, $up_sql)) {
        $admin_msg = "<div class='alert alert-success'>Order #$oid updated to <b>$new_status</b>!</div>";
    }
}

// 2. Add New Food Item
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_food'])) {
    $f_name  = mysqli_real_escape_string($conn, trim($_POST['food_name']));
    $f_cat   = mysqli_real_escape_string($conn, trim($_POST['category']));
    $f_price = floatval($_POST['price']);
    $f_desc  = mysqli_real_escape_string($conn, trim($_POST['description']));
    $f_img   = mysqli_real_escape_string($conn, trim($_POST['image_url']));

    if (empty($f_img)) {
        $f_img = "https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=500&auto=format&fit=crop&q=60";
    }

    if (!empty($f_name) && $f_price > 0) {
        $insert_food = "INSERT INTO food_items (name, category, price, description, image_url) 
                        VALUES ('$f_name', '$f_cat', '$f_price', '$f_desc', '$f_img')";
        if (mysqli_query($conn, $insert_food)) {
            $admin_msg = "<div class='alert alert-success'>✅ New food item <b>$f_name</b> added to menu!</div>";
        } else {
            $admin_msg = "<div class='alert alert-danger'>❌ Error adding food: " . mysqli_error($conn) . "</div>";
        }
    }
}

// Fetch Orders
$orders_sql = "SELECT * FROM orders ORDER BY id DESC";
$orders_res = mysqli_query($conn, $orders_sql);

// Fetch Messages
$msgs_sql = "SELECT * FROM messages ORDER BY id DESC LIMIT 10";
$msgs_res = mysqli_query($conn, $msgs_sql);

// Fetch Food Count
$count_res = mysqli_query($conn, "SELECT COUNT(*) AS total_items FROM food_items");
$count_row = mysqli_fetch_assoc($count_res);
$total_foods = $count_row['total_items'];
?>

<div class="container">
    <div class="section-title">
        <h2>Shop Admin Dashboard ⚙️</h2>
        <p>Manage customer orders, view incoming messages, and add new dishes to Khabi Naki.</p>
    </div>

    <?php echo $admin_msg; ?>

    <!-- Summary Stats -->
    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:15px; margin-bottom:30px;">
        <div style="background:#ffffff; padding:20px; border-radius:8px; border-left:5px solid #e63946; box-shadow:0 2px 8px rgba(0,0,0,0.03);">
            <p style="font-size:13px; color:#666; margin:0;">Total Dishes on Menu</p>
            <h3 style="font-size:26px; color:#1d3557;"><?php echo $total_foods; ?> Items</h3>
        </div>
        <div style="background:#ffffff; padding:20px; border-radius:8px; border-left:5px solid #2a9d8f; box-shadow:0 2px 8px rgba(0,0,0,0.03);">
            <p style="font-size:13px; color:#666; margin:0;">Total Customer Orders</p>
            <h3 style="font-size:26px; color:#1d3557;"><?php echo mysqli_num_rows($orders_res); ?> Orders</h3>
        </div>
    </div>

    <!-- Section 1: Manage Orders -->
    <div style="background:#ffffff; padding:25px; border-radius:10px; border:1px solid #eee; margin-bottom:40px; box-shadow:0 2px 8px rgba(0,0,0,0.03);">
        <h3 style="color:#1d3557; margin-bottom:15px;">📦 Customer Orders List</h3>
        <div style="overflow-x:auto;">
            <table class="cart-table" style="font-size:13.5px;">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($orders_res && mysqli_num_rows($orders_res) > 0): ?>
                        <?php while ($ord = mysqli_fetch_assoc($orders_res)): ?>
                            <tr>
                                <td><b>#KB-<?php echo str_pad($ord['id'], 4, '0', STR_PAD_LEFT); ?></b></td>
                                <td><?php echo htmlspecialchars($ord['customer_name']); ?></td>
                                <td><?php echo htmlspecialchars($ord['phone']); ?></td>
                                <td><?php echo htmlspecialchars($ord['address']); ?></td>
                                <td><b style="color:#e63946;">৳ <?php echo number_format($ord['total_amount'], 2); ?></b></td>
                                <td>
                                    <?php 
                                        $status = $ord['status'];
                                        $badge_bg = ($status == 'Completed') ? '#d4edda' : (($status == 'Processing') ? '#cce5ff' : '#fff3cd');
                                        $badge_col = ($status == 'Completed') ? '#155724' : (($status == 'Processing') ? '#004085' : '#856404');
                                    ?>
                                    <span style="background:<?php echo $badge_bg; ?>; color:<?php echo $badge_col; ?>; padding:3px 8px; border-radius:4px; font-weight:600; font-size:12px;">
                                        <?php echo htmlspecialchars($status); ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="admin.php?action=update_status&order_id=<?php echo $ord['id']; ?>&status=Processing" style="font-size:11.5px; background:#457b9d; color:#fff; padding:3px 6px; border-radius:4px; text-decoration:none; margin-right:4px;">In Kitchen</a>
                                    <a href="admin.php?action=update_status&order_id=<?php echo $ord['id']; ?>&status=Completed" style="font-size:11.5px; background:#2a9d8f; color:#fff; padding:3px 6px; border-radius:4px; text-decoration:none;">Delivered</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="7" style="text-align:center; padding:20px;">No orders placed yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Section 2: Add New Food Item Form -->
    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:30px;">
        <div style="background:#ffffff; padding:25px; border-radius:10px; border:1px solid #eee;">
            <h3 style="color:#1d3557; margin-bottom:15px;">➕ Add New Dish to Menu</h3>
            <form method="POST" action="admin.php">
                <div class="form-group">
                    <label>Dish Name *</label>
                    <input type="text" name="food_name" class="form-control" placeholder="e.g. Smoky BBQ Chicken Wings" required>
                </div>
                <div class="form-group">
                    <label>Category *</label>
                    <select name="category" class="form-control" required>
                        <option value="Fast Food">Fast Food</option>
                        <option value="Rice Dishes">Rice Dishes</option>
                        <option value="Snacks">Snacks</option>
                        <option value="Drinks">Drinks</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Price in BDT (৳) *</label>
                    <input type="number" step="0.5" name="price" class="form-control" placeholder="e.g. 220" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="2" class="form-control" placeholder="Short description of ingredients or taste..."></textarea>
                </div>
                <div class="form-group">
                    <label>Image URL (Optional)</label>
                    <input type="url" name="image_url" class="form-control" placeholder="https://images.unsplash.com/...">
                </div>
                <button type="submit" name="add_food" class="btn-primary btn-full">Save Food Item &rarr;</button>
            </form>
        </div>

        <!-- Section 3: Recent Customer Messages -->
        <div style="background:#ffffff; padding:25px; border-radius:10px; border:1px solid #eee;">
            <h3 style="color:#1d3557; margin-bottom:15px;">💬 Customer Messages</h3>
            <?php if ($msgs_res && mysqli_num_rows($msgs_res) > 0): ?>
                <?php while ($m = mysqli_fetch_assoc($msgs_res)): ?>
                    <div style="border-bottom:1px solid #eee; padding-bottom:10px; margin-bottom:12px;">
                        <div style="display:flex; justify-content:space-between; font-size:13.5px;">
                            <b><?php echo htmlspecialchars($m['name']); ?> (<?php echo htmlspecialchars($m['email']); ?>)</b>
                            <span style="font-size:11px; color:#888;"><?php echo $m['sent_at']; ?></span>
                        </div>
                        <p style="font-size:13px; color:#555; margin-top:4px;"><?php echo htmlspecialchars($m['message']); ?></p>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="color:#777; font-size:14px;">No messages received yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once "footer.php"; ?>
