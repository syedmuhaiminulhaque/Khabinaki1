<?php
// contact.php - Contact & Location Inquiry Page
require_once "header.php";

$alert = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_message'])) {
    $name    = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email   = mysqli_real_escape_string($conn, trim($_POST['email']));
    $msg     = mysqli_real_escape_string($conn, trim($_POST['message']));

    if (!empty($name) && !empty($email) && !empty($msg)) {
        $sql = "INSERT INTO messages (name, email, message) VALUES ('$name', '$email', '$msg')";
        if (mysqli_query($conn, $sql)) {
            $alert = "<div class='alert alert-success'>✅ Thank you, <b>$name</b>! Your message has been received. We will get back to you soon.</div>";
        } else {
            $alert = "<div class='alert alert-danger'>❌ Error saving message: " . mysqli_error($conn) . "</div>";
        }
    } else {
        $alert = "<div class='alert alert-danger'>❌ Please fill out all required fields.</div>";
    }
}
?>

<div class="container" style="max-width: 800px;">
    <div class="section-title">
        <h2>Get in Touch with Khabi Naki 📍</h2>
        <p>Have questions about food catering, bulk party orders, or feedback? Drop us a line!</p>
    </div>

    <?php echo $alert; ?>

    <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 30px; background:#fff; padding:30px; border-radius:12px; border:1px solid #eee; box-shadow:0 4px 12px rgba(0,0,0,0.03);">
        <!-- Contact Information -->
        <div>
            <h3 style="color:#1d3557; margin-bottom:15px;">Shop Details</h3>
            <p style="margin-bottom:10px;"><b>🏠 Address:</b><br>House #42, Road #12, Dhanmondi, Dhaka - 1209</p>
            <p style="margin-bottom:10px;"><b>📞 Hotlines:</b><br>+880 1712-345678<br>+880 1912-876543</p>
            <p style="margin-bottom:10px;"><b>✉️ Email:</b><br>support@khabinaki.com</p>
            <p style="margin-bottom:10px;"><b>⏰ Opening Hours:</b><br>Saturday - Friday: 10:00 AM - 11:30 PM</p>
            
            <div style="background:#f1faee; padding:12px; border-radius:8px; margin-top:20px; border-left:4px solid #2a9d8f;">
                <p style="font-size:13px; color:#1d3557; margin:0;">
                    <b>Need fast support?</b> Call our hotline directly for immediate home delivery tracking!
                </p>
            </div>
        </div>

        <!-- Contact Form -->
        <div>
            <h3 style="color:#1d3557; margin-bottom:15px;">Send a Message</h3>
            <form method="POST" action="contact.php">
                <div class="form-group">
                    <label for="c_name">Your Name *</label>
                    <input type="text" name="name" id="c_name" class="form-control" placeholder="Tanvir Hasan" required>
                </div>

                <div class="form-group">
                    <label for="c_email">Your Email *</label>
                    <input type="email" name="email" id="c_email" class="form-control" placeholder="tanvir@example.com" required>
                </div>

                <div class="form-group">
                    <label for="c_message">Your Message *</label>
                    <textarea name="message" id="c_message" rows="4" class="form-control" placeholder="Ask anything about our menu, delivery, or events..." required></textarea>
                </div>

                <button type="submit" name="send_message" class="btn-primary btn-full">
                    Send Message &rarr;
                </button>
            </form>
        </div>
    </div>
</div>

<?php require_once "footer.php"; ?>
