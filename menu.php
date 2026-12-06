<?php
// menu.php - Interactive Food Menu with Category Filters and Live Search
require_once "header.php";

// Check if category is selected
$category = isset($_GET['cat']) ? mysqli_real_escape_string($conn, $_GET['cat']) : "All";

if ($category != "All") {
    $query = "SELECT * FROM food_items WHERE category = '$category' ORDER BY id ASC";
} else {
    $query = "SELECT * FROM food_items ORDER BY id ASC";
}

$result = mysqli_query($conn, $query);

// Fetch all distinct categories for filter buttons
$cat_query = "SELECT DISTINCT category FROM food_items";
$cat_result = mysqli_query($conn, $cat_query);
?>

<div class="container">
    <div class="section-title">
        <h2>Our Delicious Food Menu</h2>
        <p>Pick your favorite meal and enjoy hot delivery straight to your table!</p>
    </div>

    <!-- Live Search Box (Handled by JS) -->
    <div class="search-box">
        <input type="text" id="menuSearch" class="search-input" placeholder="🔍 Search food by name, ingredient, or type...">
    </div>

    <!-- Category Filter Buttons -->
    <div class="filter-bar">
        <a href="menu.php?cat=All" class="filter-btn <?php echo ($category == 'All') ? 'active' : ''; ?>">All Dishes</a>
        <?php if ($cat_result && mysqli_num_rows($cat_result) > 0): ?>
            <?php while ($c = mysqli_fetch_assoc($cat_result)): ?>
                <a href="menu.php?cat=<?php echo urlencode($c['category']); ?>" 
                   class="filter-btn <?php echo ($category == $c['category']) ? 'active' : ''; ?>">
                   <?php echo htmlspecialchars($c['category']); ?>
                </a>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>

    <!-- Food Items Grid -->
    <div class="food-grid">
        <?php if ($result && mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <div class="food-card">
                    <img src="<?php echo htmlspecialchars($row['image_url']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" class="food-img">
                    <div class="food-info">
                        <span class="food-category"><?php echo htmlspecialchars($row['category']); ?></span>
                        <h3 class="food-title"><?php echo htmlspecialchars($row['name']); ?></h3>
                        <p class="food-desc"><?php echo htmlspecialchars($row['description']); ?></p>
                        <div class="food-bottom">
                            <span class="food-price">৳ <?php echo number_format($row['price'], 2); ?></span>
                            <a href="cart.php?action=add&id=<?php echo $row['id']; ?>" class="btn-add">Add to Cart 🛒</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align:center; width:100%; grid-column: 1 / -1; padding: 40px 0;">
                No dishes found in this category.
            </p>
        <?php endif; ?>
    </div>
</div>

<?php require_once "footer.php"; ?>
