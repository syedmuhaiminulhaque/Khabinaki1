<?php
// index.php - Home Page for Khabi Naki Food Shop
require_once "header.php";

// Fetch 4 featured food items from the database
$query = "SELECT * FROM food_items LIMIT 4";
$result = mysqli_query($conn, $query);
?>

<!-- Hero Banner -->
<section class="hero">
    <div class="container">
        <h1>Bhookh Lagse? <span style="color:#f4a261;">Khabi Naki?</span></h1>
        <p>Craving hot burgers, royal biryani, cheesy pizza, or chilled shakes? Order now from your favorite local food shop with fast doorstep delivery!</p>
        <div>
            <a href="menu.php" class="btn-primary">Browse Food Menu</a>
            <a href="contact.php" class="btn-secondary">Find Our Location</a>
        </div>
    </div>
</section>

<!-- Why Choose Us Features -->
<div class="container">
    <div class="section-title">
        <h2>Why Order From Khabi Naki?</h2>
        <p>We believe good food brings good mood. Here is why people love us!</p>
    </div>

    <div class="features-grid">
        <div class="feature-box">
            <div class="feature-icon">⚡</div>
            <h3>30-Min Fast Delivery</h3>
            <p>Hot and fresh food delivered directly to your doorstep within 30-45 minutes.</p>
        </div>
        <div class="feature-box">
            <div class="feature-icon">🍗</div>
            <h3>100% Fresh & Halal</h3>
            <p>Prepared daily with high quality ingredients, hygienic kitchen standards, and passion.</p>
        </div>
        <div class="feature-box">
            <div class="feature-icon">💰</div>
            <h3>Student Friendly Prices</h3>
            <p>Super delicious meals at affordable pocket-friendly prices for everyone.</p>
        </div>
        <div class="feature-box">
            <div class="feature-icon">💵</div>
            <h3>Cash on Delivery</h3>
            <p>Pay comfortably when your warm food package arrives right at your door.</p>
        </div>
    </div>

    <!-- Featured Foods Section -->
    <div class="section-title">
        <h2>🔥 Popular Dishes Right Now</h2>
        <p>Check out our highest-rated customer favorites!</p>
    </div>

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
            <p style="text-align:center; width:100%;">No food items found. Please check database setup.</p>
        <?php endif; ?>
    </div>

    <div style="text-align:center; margin-top: 35px;">
        <a href="menu.php" class="btn-primary">View Full Menu (8+ Dishes) &rarr;</a>
    </div>
</div>

<?php require_once "footer.php"; ?>
