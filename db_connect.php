<?php
// db_connect.php - Simple Database Connection File for Khabi Naki Food Shop

$host     = "localhost";
$username = "root";
$password = "";
$database = "khabi_naki_db";

// Connect to MySQL
$conn = mysqli_connect($host, $username, $password, $database);

// Check if connection was successful
if (!$conn) {
    die("<div style='color:red; font-family:sans-serif; padding:20px; text-align:center;'>
            <h2>Database Connection Failed!</h2>
            <p>Error: " . mysqli_connect_error() . "</p>
            <p>Please make sure MySQL is started in XAMPP and the database <b>khabi_naki_db</b> is imported.</p>
         </div>");
}

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
