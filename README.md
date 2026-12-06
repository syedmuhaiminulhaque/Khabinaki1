# 🍔 Khabi Naki? - Food Shop Website
**A Simple, Beginner-Friendly Web Application built with HTML, CSS, JavaScript, PHP, MySQL, and XAMPP.**

---

## 📌 Project Overview
"Khabi Naki?" is a web-based food shop and ordering system designed for students, fast-food lovers, and local neighborhood customers. It allows users to browse food items by category, search live for dishes, add items to their shopping cart, and place orders with Cash on Delivery (COD). It also includes a basic Admin Dashboard to track incoming orders, change order statuses, and add new dishes.

---

## 🛠️ Technologies Used
* **Frontend:** HTML5, CSS3, JavaScript (Vanilla JS)
* **Backend:** PHP (Native / Procedural)
* **Database:** MySQL
* **Local Web Server:** Apache via XAMPP

---

## 🚀 How to Run in XAMPP (Step-by-Step Guide)

### Step 1: Place Files in XAMPP `htdocs`
Copy or move the entire `khabi_naki` folder into your XAMPP web root directory:
```
C:\xampp\htdocs\khabi_naki
```

### Step 2: Start Apache and MySQL
1. Open the **XAMPP Control Panel**.
2. Click **Start** next to **Apache**.
3. Click **Start** next to **MySQL**.

### Step 3: Create & Import Database
1. Open your web browser and go to: `http://localhost/phpmyadmin`
2. Click on **New** on the left menu.
3. Name the database: `khabi_naki_db` and click **Create**.
4. Click on the newly created `khabi_naki_db` database.
5. Go to the **Import** tab at the top.
6. Click **Choose File** and select `database.sql` from the `khabi_naki` folder.
7. Scroll down and click **Import** (or **Go**).
   *(All tables: `food_items`, `orders`, `order_items`, `messages` and sample dishes will be automatically created!)*

### Step 4: Open the Website in Your Browser!
Simply visit:
👉 **Customer Home Page:** `http://localhost/khabi_naki/index.php`  
👉 **Food Menu:** `http://localhost/khabi_naki/menu.php`  
👉 **Shopping Cart:** `http://localhost/khabi_naki/cart.php`  
👉 **Contact Page:** `http://localhost/khabi_naki/contact.php`  
👉 **Admin Panel:** `http://localhost/khabi_naki/admin.php`  

---

## 📂 Project File Structure
* `database.sql` — MySQL database creation & sample food items.
* `db_connect.php` — Database connection file using `mysqli_connect`.
* `header.php` — Reusable top navigation bar and cart count badge.
* `footer.php` — Reusable footer with shop info & links.
* `index.php` — Homepage with banner, quick highlights, and featured foods.
* `menu.php` — Full menu with category tabs and JavaScript live search.
* `cart.php` — Session-based shopping cart and checkout order form.
* `order_success.php` — Order confirmation and receipt tracking page.
* `contact.php` — Inquiries form storing messages into the database.
* `admin.php` — Admin dashboard to view orders, update status, and add items.
* `style.css` — Warm, clean, appetizing responsive CSS.
* `script.js` — Client-side live search filter and form validation.
