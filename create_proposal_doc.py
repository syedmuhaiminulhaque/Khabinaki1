# -*- coding: utf-8 -*-
import os
import docx
from docx.shared import Inches, Pt, RGBColor
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.enum.table import WD_TABLE_ALIGNMENT

doc = docx.Document()

for section in doc.sections:
    section.top_margin = Inches(1.0)
    section.bottom_margin = Inches(1.0)
    section.left_margin = Inches(1.0)
    section.right_margin = Inches(1.0)

normal_style = doc.styles['Normal']
normal_style.font.name = 'Arial'
normal_style.font.size = Pt(11)
normal_style.font.color.rgb = RGBColor(34, 34, 34)
normal_style.paragraph_format.line_spacing = 1.25
normal_style.paragraph_format.space_after = Pt(6)

def add_title(text):
    p = doc.add_paragraph()
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    run = p.add_run(text)
    run.font.name = 'Arial'
    run.font.size = Pt(20)
    run.font.bold = True
    run.font.color.rgb = RGBColor(29, 53, 87)
    p.paragraph_format.space_after = Pt(4)

def add_subtitle(text):
    p = doc.add_paragraph()
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    run = p.add_run(text)
    run.font.name = 'Arial'
    run.font.size = Pt(13)
    run.font.color.rgb = RGBColor(100, 100, 100)
    p.paragraph_format.space_after = Pt(18)

def add_h1(text):
    p = doc.add_paragraph()
    run = p.add_run(text)
    run.font.name = 'Arial'
    run.font.size = Pt(14)
    run.font.bold = True
    run.font.color.rgb = RGBColor(230, 57, 70)
    p.paragraph_format.space_before = Pt(12)
    p.paragraph_format.space_after = Pt(4)

def add_h2(text):
    p = doc.add_paragraph()
    run = p.add_run(text)
    run.font.name = 'Arial'
    run.font.size = Pt(12)
    run.font.bold = True
    run.font.color.rgb = RGBColor(29, 53, 87)
    p.paragraph_format.space_before = Pt(8)
    p.paragraph_format.space_after = Pt(3)

def add_bullet(text, prefix=None):
    p = doc.add_paragraph(style='List Bullet')
    p.paragraph_format.space_after = Pt(3)
    if prefix:
        r_pre = p.add_run(prefix)
        r_pre.bold = True
    p.add_run(text)

add_title('PROJECT PROPOSAL')
add_subtitle('Online Food Shop & Ordering System: Khabi Naki?')

# Meta Table
tbl = doc.add_table(rows=4, cols=2)
tbl.alignment = WD_TABLE_ALIGNMENT.CENTER
meta = [
    ('Project Title:', 'Khabi Naki - Web-Based Local Food Ordering Shop'),
    ('Target Application:', 'E-Commerce / Food Delivery Website for Students & Locals'),
    ('Technology Stack:', 'HTML5, CSS3, JavaScript, PHP, MySQL, XAMPP'),
    ('Developer Level:', 'Beginner / First Web Development Project')
]
for i, (k, v) in enumerate(meta):
    c1, c2 = tbl.cell(i, 0), tbl.cell(i, 1)
    p1 = c1.paragraphs[0]; r1 = p1.add_run(k); r1.bold = True; r1.font.size = Pt(10)
    p2 = c2.paragraphs[0]; r2 = p2.add_run(v); r2.font.size = Pt(10)

doc.add_paragraph().paragraph_format.space_after = Pt(10)

add_h1('1. Project Overview & Background')
doc.add_paragraph(
    'In recent years, online food ordering has become part of daily life, especially for university students, '
    'hostel residents, and busy urban families. Many small neighborhood food shops and fast-food eateries still take orders '
    'through manual phone calls or handwritten notes, causing missed orders, inaccurate bills, and customer frustration.'
)
doc.add_paragraph(
    'The proposed project, titled "Khabi Naki?" (a popular and lively phrase meaning "Will you eat?"), '
    'is a simple, beginner-level web-based food ordering system. It enables customers to browse a digital food menu, '
    'filter by categories, search for dishes, add items to a shopping cart, and place orders with Cash on Delivery (COD). '
    'It also includes an easy Admin Dashboard for shop owners to manage orders and menu items.'
)

add_h1('2. Problem Statement')
doc.add_paragraph('Traditional small food shops face several challenges:')
add_bullet('Customers cannot view available food items or updated prices without visiting or calling.', 'Lack of Digital Menu: ')
add_bullet('Phone calls often lead to wrong addresses, forgotten food items, or unclear pricing.', 'Manual Order Errors: ')
add_bullet('Orders written on paper tickets are difficult to track during busy rush hours.', 'No Order Tracking: ')
add_bullet('Existing commercial delivery apps charge 25%-30% commission, which small local shops cannot afford.', 'High Third-Party Commission: ')

add_h1('3. Project Objectives')
add_bullet('To create a clean, responsive, and welcoming website for the food shop "Khabi Naki".')
add_bullet('To provide an interactive food catalog where customers can view dishes, categories, and prices.')
add_bullet('To implement a session-based shopping cart allowing customers to adjust quantities and see totals.')
add_bullet('To build a checkout system that stores customer delivery information and orders directly in a MySQL database.')
add_bullet('To build a basic Admin Panel where the shopkeeper can view incoming orders, update order status, and add new dishes.')

add_h1('4. Scope and Key Features')
add_h2('A. Customer Features (Front-End & Client Side):')
add_bullet('Welcoming hero section, featured dishes, and key highlights (fast delivery, student discounts).', 'Home Page: ')
add_bullet('Categorized listing (Fast Food, Rice/Biryani, Snacks, Drinks) with real-time JavaScript search.', 'Interactive Menu: ')
add_bullet('Items can be added, reviewed, or removed with real-time price subtotal calculation.', 'Shopping Cart: ')
add_bullet('Clean delivery form (Name, Phone, Address) with Cash on Delivery (COD).', 'Easy Checkout: ')
add_bullet('Instant digital receipt with a unique Order Tracking ID.', 'Order Confirmation: ')
add_bullet('Inquiry form to send feedback or questions directly to the shop.', 'Contact Us: ')

add_h2('B. Admin Features (Back-End & Management):')
add_bullet('Live counter of total dishes on the menu and total orders received.', 'Dashboard Summary: ')
add_bullet('Tabular view of all incoming orders with customer name, phone, address, and total amount.', 'Order Management: ')
add_bullet('Quick buttons to mark orders as "In Kitchen" (Processing) or "Delivered" (Completed).', 'Status Updates: ')
add_bullet('Simple form to add new food items (Name, Category, Price, Description, Image URL) to the database.', 'Menu Management: ')
add_bullet('View incoming customer feedback and inquiries.', 'Message Inbox: ')

add_h1('5. Technology Stack')
add_bullet('HTML5 for clean semantic structure of web pages.')
add_bullet('CSS3 for responsive layout, warm food-themed color palette, and card styles.')
add_bullet('JavaScript (Vanilla JS) for live menu search filtering and client-side form validation.')
add_bullet('PHP (Procedural) for server-side logic, session management, and database operations.')
add_bullet('MySQL for relational database storage of food items, orders, and messages.')
add_bullet('XAMPP (Apache + MySQL + phpMyAdmin) as the local development and testing environment.')

add_h1('6. Database Design')
doc.add_paragraph('The database khabi_naki_db consists of four simple, well-structured tables:')
add_bullet('Stores id, name, category, price, description, image_url, created_at.', '1. food_items: ')
add_bullet('Stores id, customer_name, phone, address, total_amount, payment_method, status, order_date.', '2. orders: ')
add_bullet('Stores id, order_id, food_name, price, quantity (linked to orders table).', '3. order_items: ')
add_bullet('Stores id, name, email, message, sent_at.', '4. messages: ')

add_h1('7. Implementation Plan & Timeline')
tbl_time = doc.add_table(rows=5, cols=3)
tbl_time.alignment = WD_TABLE_ALIGNMENT.CENTER
t_data = [
    ('Phase / Week', 'Tasks & Milestones', 'Deliverables'),
    ('Week 1', 'Requirements gathering, database schema design, setting up XAMPP & phpMyAdmin.', 'database.sql & ER design'),
    ('Week 2', 'Front-end development with HTML & CSS (Home, Menu, Contact, Navbar, Footer).', 'UI Templates & style.css'),
    ('Week 3', 'PHP integration, session-based shopping cart, and checkout order insertion.', 'cart.php & order_success.php'),
    ('Week 4', 'Admin dashboard creation, status updates, JavaScript search, and final testing.', 'admin.php & script.js')
]
for i, row in enumerate(t_data):
    for j, val in enumerate(row):
        c = tbl_time.cell(i, j)
        p = c.paragraphs[0]; r = p.add_run(val)
        if i == 0: r.bold = True; r.font.color.rgb = RGBColor(230, 57, 70)
        r.font.size = Pt(9.5)

doc.add_paragraph().paragraph_format.space_after = Pt(10)

add_h1('8. Expected Outcomes')
doc.add_paragraph(
    'Upon completion, "Khabi Naki?" will serve as a fully functional, localized web application that demonstrates '
    'core web development competencies: responsive UI design, dynamic client-side scripting, server-side data processing, '
    'session handling, and relational database management using standard XAMPP stack.'
)

docx_out = r'C:\Users\User\.gemini\antigravity\scratch\khabi_naki\Project_Proposal_Khabi_Naki.docx'
doc.save(docx_out)
print('DOCX saved successfully:', os.path.exists(docx_out))
