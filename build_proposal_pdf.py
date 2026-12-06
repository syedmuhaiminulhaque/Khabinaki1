# -*- coding: utf-8 -*-
import subprocess, os, shutil

scratch_dir = r"C:\Users\User\.gemini\antigravity\scratch\khabi_naki"
htdocs_dir = r"C:\xampp\htdocs\khabi_naki"

html_path = os.path.join(scratch_dir, "Project_Proposal_Khabi_Naki.html")
pdf_path = os.path.join(scratch_dir, "Project_Proposal_Khabi_Naki.pdf")
docx_path = os.path.join(scratch_dir, "Project_Proposal_Khabi_Naki.docx")

html_content = """<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Project Proposal: Khabi Naki Food Shop</title>
<style>
  @page {
    size: letter;
    margin: 1in;
  }
  body {
    font-family: Arial, Helvetica, sans-serif;
    font-size: 11pt;
    line-height: 1.6;
    color: #222222;
    background-color: #ffffff;
    margin: 0;
    padding: 25px;
  }
  .container {
    max-width: 800px;
    margin: 0 auto;
  }
  h1 {
    font-size: 22pt;
    color: #1d3557;
    text-align: center;
    margin-bottom: 4px;
  }
  h2.subtitle {
    font-size: 13pt;
    font-weight: normal;
    color: #555555;
    text-align: center;
    margin-top: 0;
    margin-bottom: 25px;
    padding-bottom: 12px;
    border-bottom: 2px solid #e63946;
  }
  .meta-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 25px;
    background-color: #f8f9fa;
    border: 1px solid #e2e8f0;
  }
  .meta-table td {
    padding: 8px 12px;
    border: 1px solid #e2e8f0;
    font-size: 10pt;
  }
  .meta-table td.label {
    font-weight: bold;
    color: #1d3557;
    width: 30%;
    background-color: #edf2f7;
  }
  h2 {
    font-size: 14pt;
    color: #e63946;
    margin-top: 24px;
    margin-bottom: 8px;
    border-bottom: 1px solid #cbd5e1;
    padding-bottom: 3px;
  }
  h3 {
    font-size: 12pt;
    color: #1d3557;
    margin-top: 16px;
    margin-bottom: 6px;
  }
  p {
    margin-top: 0;
    margin-bottom: 12px;
    text-align: justify;
  }
  ul, ol {
    margin-top: 0;
    margin-bottom: 14px;
    padding-left: 24px;
  }
  li {
    margin-bottom: 5px;
  }
  table.content-table {
    width: 100%;
    border-collapse: collapse;
    margin: 15px 0;
    font-size: 9.5pt;
  }
  table.content-table th, table.content-table td {
    border: 1px solid #cbd5e1;
    padding: 8px 10px;
    text-align: left;
  }
  table.content-table th {
    background-color: #1d3557;
    color: #ffffff;
    font-weight: bold;
  }
  table.content-table tr:nth-child(even) {
    background-color: #f8fafc;
  }
  .callout {
    background-color: #f1faee;
    border-left: 4px solid #2a9d8f;
    padding: 10px 14px;
    margin: 15px 0;
    font-size: 10.5pt;
  }
  .page-break {
    page-break-before: always;
  }
</style>
</head>
<body>
<div class="container">

  <h1>PROJECT PROPOSAL</h1>
  <h2 class="subtitle">Online Food Shop & Ordering System: "Khabi Naki?" (খাবি নাকি?)</h2>

  <table class="meta-table">
    <tr>
      <td class="label">Project Title:</td>
      <td>Khabi Naki &mdash; Web-Based Local Food Ordering Shop</td>
    </tr>
    <tr>
      <td class="label">Course / Assignment:</td>
      <td>Web Development & Database Application Assignment</td>
    </tr>
    <tr>
      <td class="label">Technology Stack:</td>
      <td>HTML5, CSS3, JavaScript (Vanilla), PHP (Procedural), MySQL, XAMPP</td>
    </tr>
    <tr>
      <td class="label">Development Level:</td>
      <td>Beginner Level Project</td>
    </tr>
    <tr>
      <td class="label">Target Audience:</td>
      <td>University Students, Hostel Residents, and Local Fast-Food Customers</td>
    </tr>
  </table>

  <h2>1. Project Overview & Background</h2>
  <p>
    In modern urban life, ordering food online has become an everyday necessity. University students, hostel dwellers, 
    and busy professionals frequently rely on quick food services for lunch, snacks, and late-night meals. 
    However, many small neighborhood food shops and fast-food stalls still rely on manual phone calls or handwritten notes 
    to take customer orders. This traditional process causes frequent order mistakes, incorrect billing, lost customer addresses, 
    and long delivery delays.
  </p>
  <p>
    The proposed project, titled <strong>"Khabi Naki?"</strong> (a popular, catchy Bengali phrase meaning <em>"Will you eat?"</em>), 
    is a beginner-level web-based food ordering platform. It provides a simple and intuitive digital menu where customers can browse dishes, 
    filter by category, search live for food, add dishes to a shopping cart, and place orders with Cash on Delivery (COD). 
    In addition, a built-in Admin Dashboard allows the shop owner to view received orders, update their status, and add new dishes.
  </p>

  <h2>2. Problem Statement</h2>
  <p>Traditional manual food ordering methods in local eateries create several recurring difficulties:</p>
  <ul>
    <li><strong>Lack of an Accessible Digital Menu:</strong> Customers cannot easily view available items, daily specials, or updated prices without visiting or calling.</li>
    <li><strong>Order Miscommunication:</strong> Taking orders over the phone often leads to errors in item quantities, food preferences, or delivery addresses.</li>
    <li><strong>No Central Order Tracking:</strong> Handwritten slips are easily misplaced during peak meal rush hours, leading to customer complaints.</li>
    <li><strong>High Third-Party App Commissions:</strong> Commercial food delivery platforms take 25%&ndash;30% commission per order, which small local shops cannot afford.</li>
  </ul>

  <h2>3. Project Objectives</h2>
  <ul>
    <li>To develop a clean, responsive, and appetizing website for the food shop <strong>Khabi Naki</strong>.</li>
    <li>To create an interactive food catalog with high-resolution food images, descriptions, categories, and prices.</li>
    <li>To implement a session-based shopping cart allowing customers to add, view, and adjust quantities with live subtotal calculation.</li>
    <li>To build a checkout system that records customer orders and delivery addresses directly into a MySQL database.</li>
    <li>To build an easy-to-use Admin Panel where the shopkeeper can view incoming orders, update order status to "In Kitchen" or "Delivered", and add new food items.</li>
  </ul>

  <div class="page-break"></div>

  <h2>4. Scope and Key System Features</h2>

  <h3>A. Customer-Facing Features (Front-End & Client Side)</h3>
  <ul>
    <li><strong>Home Page (<code>index.php</code>):</strong> Welcoming hero section, shop introduction, why-choose-us highlights (30-min delivery, 100% fresh, student-friendly prices), and featured popular dishes.</li>
    <li><strong>Interactive Food Menu (<code>menu.php</code>):</strong> Categorized food catalog (Fast Food, Rice Dishes, Snacks, Drinks) with real-time JavaScript live search filtering.</li>
    <li><strong>Shopping Cart (<code>cart.php</code>):</strong> Session-powered cart displaying item names, prices, quantities, and subtotal calculation with one-click remove and clear options.</li>
    <li><strong>Direct Checkout (<code>cart.php</code>):</strong> Easy delivery form collecting customer name, phone number, and delivery address with Cash on Delivery (COD).</li>
    <li><strong>Order Confirmation Receipt (<code>order_success.php</code>):</strong> Generates an instant digital invoice with a unique Order Tracking ID (e.g., <code>#KB-0001</code>).</li>
    <li><strong>Contact & Inquiries (<code>contact.php</code>):</strong> Shop location, hotlines, and an inquiry form that stores customer feedback directly into the database.</li>
  </ul>

  <h3>B. Admin Features (Management Side)</h3>
  <ul>
    <li><strong>Dashboard Overview (<code>admin.php</code>):</strong> Quick summary cards displaying total food items on the menu and total orders received.</li>
    <li><strong>Order Tracking (<code>admin.php</code>):</strong> Clear tabular list of all orders with customer contact details, delivery addresses, and order totals.</li>
    <li><strong>Status Updating (<code>admin.php</code>):</strong> Quick buttons to mark orders as <em>"Processing / In Kitchen"</em> or <em>"Completed / Delivered"</em>.</li>
    <li><strong>Menu Item Management (<code>admin.php</code>):</strong> Form to add new dishes with name, category, price, description, and image URL to the database.</li>
    <li><strong>Message Inbox (<code>admin.php</code>):</strong> View customer messages and catering inquiries submitted through the contact page.</li>
  </ul>

  <h2>5. Technology Stack</h2>
  <table class="content-table">
    <thead>
      <tr>
        <th style="width: 25%;">Component</th>
        <th style="width: 30%;">Technology Used</th>
        <th style="width: 45%;">Role in Project</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td><strong>Front-End Structure</strong></td>
        <td>HTML5</td>
        <td>Provides clean, semantic layout for menus, tables, and forms.</td>
      </tr>
      <tr>
        <td><strong>Front-End Styling</strong></td>
        <td>CSS3</td>
        <td>Delivers responsive, warm food-themed design (red, orange, navy).</td>
      </tr>
      <tr>
        <td><strong>Client-Side Interactivity</strong></td>
        <td>JavaScript (Vanilla)</td>
        <td>Powers real-time instant menu search filter and form validation.</td>
      </tr>
      <tr>
        <td><strong>Back-End Programming</strong></td>
        <td>PHP (Procedural)</td>
        <td>Handles session-based cart, form submissions, and database queries.</td>
      </tr>
      <tr>
        <td><strong>Database Management</strong></td>
        <td>MySQL</td>
        <td>Stores persistent tables for food items, orders, items, and messages.</td>
      </tr>
      <tr>
        <td><strong>Local Server Environment</strong></td>
        <td>XAMPP (Apache + MySQL)</td>
        <td>Local development server hosting the website and phpMyAdmin.</td>
      </tr>
    </tbody>
  </table>

  <h2>6. Database Design (<code>khabi_naki_db</code>)</h2>
  <p>The database schema is designed with four clear, normalized tables:</p>
  <ul>
    <li><strong><code>food_items</code>:</strong> Stores food catalog (<code>id</code>, <code>name</code>, <code>category</code>, <code>price</code>, <code>description</code>, <code>image_url</code>, <code>created_at</code>).</li>
    <li><strong><code>orders</code>:</strong> Stores placed orders (<code>id</code>, <code>customer_name</code>, <code>phone</code>, <code>address</code>, <code>total_amount</code>, <code>payment_method</code>, <code>status</code>, <code>order_date</code>).</li>
    <li><strong><code>order_items</code>:</strong> Stores individual items in an order (<code>id</code>, <code>order_id</code>, <code>food_name</code>, <code>price</code>, <code>quantity</code>) linked via foreign key.</li>
    <li><strong><code>messages</code>:</strong> Stores customer inquiries (<code>id</code>, <code>name</code>, <code>email</code>, <code>message</code>, <code>sent_at</code>).</li>
  </ul>

  <h2>7. Implementation Timeline & Work Plan</h2>
  <table class="content-table">
    <thead>
      <tr>
        <th style="width: 18%;">Phase / Week</th>
        <th style="width: 42%;">Tasks & Activities</th>
        <th style="width: 40%;">Deliverables</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td><strong>Week 1</strong></td>
        <td>Requirement gathering, ER diagram & database design, XAMPP setup.</td>
        <td><code>database.sql</code>, database tables created in phpMyAdmin.</td>
      </tr>
      <tr>
        <td><strong>Week 2</strong></td>
        <td>Front-end templates, responsive navigation bar, footer, and styling.</td>
        <td><code>index.php</code>, <code>menu.php</code>, <code>style.css</code>.</td>
      </tr>
      <tr>
        <td><strong>Week 3</strong></td>
        <td>PHP backend integration, session-based cart logic, and checkout.</td>
        <td><code>db_connect.php</code>, <code>cart.php</code>, <code>order_success.php</code>.</td>
      </tr>
      <tr>
        <td><strong>Week 4</strong></td>
        <td>Admin dashboard, status updates, JavaScript search, and final testing.</td>
        <td><code>admin.php</code>, <code>script.js</code>, final project documentation.</td>
      </tr>
    </tbody>
  </table>

  <h2>8. Expected Outcomes & Conclusion</h2>
  <p>
    The completed <strong>"Khabi Naki?"</strong> website demonstrates a functional, practical e-commerce workflow 
    tailored for local food delivery. It successfully bridges the gap between customers and local eateries without 
    relying on expensive third-party platforms. The project fulfills all academic requirements by demonstrating 
    proficiency in front-end design, client-side scripting, server-side data processing, stateful cart sessions, 
    and relational database management using the standard XAMPP stack.
  </p>

</div>
</body>
</html>
"""

with open(html_path, "w", encoding="utf-8") as f:
    f.write(html_content)
print("Saved HTML proposal to:", html_path)

# Convert HTML to PDF using Edge headless
edge_exe = r"C:\Program Files (x86)\Microsoft\Edge\Application\msedge.exe"
cmd = [
    edge_exe,
    "--headless",
    "--disable-gpu",
    "--no-pdf-header-footer",
    f"--print-to-pdf={pdf_path}",
    html_path
]
res = subprocess.run(cmd, capture_output=True, text=True)
print("PDF conversion returncode:", res.returncode)
print("PDF exists:", os.path.exists(pdf_path), "Size:", os.path.getsize(pdf_path) if os.path.exists(pdf_path) else 0)

# Also copy DOCX and PDF into htdocs
shutil.copy2(docx_path, os.path.join(htdocs_dir, "Project_Proposal_Khabi_Naki.docx"))
shutil.copy2(pdf_path, os.path.join(htdocs_dir, "Project_Proposal_Khabi_Naki.pdf"))
print("Copied DOCX and PDF to C:\\xampp\\htdocs\\khabi_naki!")
