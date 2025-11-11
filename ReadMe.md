# 🔍 Full Project Explanation

## 🧩 Overview

This project is a Warehouse and Inventory Management System built using HTML, CSS, JavaScript, and PHP, with a MySQL database connection via XAMPP.
It allows users to register, log in, manage product inventory, make purchases, view reports, and handle checkout processes - all within a modular and structured interface.

Each functional page is contained in its own folder, such as:

halamanLoginFixed -> Login & registration system

halamanInventoryFixed -> Inventory management (CRUD)

halamanPembelianFixed -> Product purchase module

halamanCheckoutFixed -> Checkout process

halamanLaporanFixed -> Reporting & analytics

halamanBarcodeFixed -> Barcode feature integration

halamanHomepageFixed -> Main dashboard or landing page

The project uses session-based authentication, secure password hashing, and prepared statements via PDO to prevent SQL injection.

## ⚙️ Core System Architecture

1. Database Connection (koneksi.php)

All PHP modules connect to a shared database using PDO (PHP Data Objects). This ensures secure, reliable database operations across the system.

2. User Authentication (Login & Register)

Located in halamanLoginFixed/:

- index.php -> Handles user login with session management and optional "Remember Me" cookies.

- register.php -> Allows new users to register with input validation and password hashing (password_hash()).

The login process verifies users from the users table and securely stores passwords.

3. Inventory Management

Located in halamanInventoryFixed/:

- index.php manages CRUD operations:

  - Add new items (name, category, stock, price)
  - Edit and delete existing items
  - Prevents duplicate entries using conditional checks in PHP before insertion.

- Assets/script.js handles front-end interactivity, such as:
  - Opening modals for adding/editing items
  - Real-time search and filtering functionality

This section uses SQL queries with prepared statements for safety.

4. Purchasing System

Located in halamanPembelianFixed/:

- index.html provides a user interface for selecting and purchasing items.

- get_inventory.php retrieves available items dynamically via AJAX.

- update_inventory.php updates stock levels after purchases are confirmed.

- validate_password.php provides an extra validation layer for certain operations.

This module allows users to purchase and update inventory seamlessly with real-time feedback.

5. Checkout Module

Located in halamanCheckoutFixed/:

- index.php and proses_checkout.php manage checkout confirmation, including user verification and purchase logging.

- Assets/script.js ensures smooth user interaction during checkout (form validation, alerts, etc.).

This simulates an e-commerce-like checkout system within the warehouse context.

6. Reports & Analytics

Located in halamanLaporanFixed/:

- index.php retrieves sales and stock data from the database.

- Displays inventory and transaction reports per user.

- Integrated export features:
  - Export to PDF via jsPDF
  - Export to Excel via SheetJS (XLSX)

Assets/script.js handles report generation and file downloads, providing a professional data analysis module.

7. Barcode Page

Located in halamanBarcodeFixed/:

- Appears to manage barcode viewing or generation.

- Likely intended to integrate with JS libraries for displaying barcodes related to products.

8. Homepage

Located in halamanHomepageFixed/:

- Acts as a dashboard with navigation links to Inventory, Reports, and other sections.

- Includes background images and responsive CSS styling.

## 🎨 Front-End Design

- Each page has its own CSS inside Assets/style.css, while shared elements (buttons, layout) are unified under global-style.css.

- The UI is structured and easy to navigate, with a modern and consistent layout.

- JavaScript adds interactivity through modals, validation, and search filters.

## 🔐 Security & Best Practices

✅ Uses PDO with prepared statements (prevents SQL injection).
✅ Password hashing using password_hash() and password_verify().
✅ Session-based authentication to protect restricted pages.
✅ User-based data separation, so each user only accesses their own inventory and reports.

## 🧠 How the System Works (User Flow)

1. User Registration/Login

   - Users create an account and log in securely.

2. Inventory Management

   - Logged-in users can add, edit, and remove products in their personal inventory.

3. Purchase Process

   - Users can select products and purchase them, which automatically adjusts stock in the database.

4. Checkout Confirmation

   - Completed purchases appear in the checkout system for final confirmation.

5. Reports & Analytics
   - Users can generate, view, and download reports in PDF/Excel format.

## 🧩 Tech Stack

- Front-End -> HTML5, CSS3, JavaScript
- Back-End -> PHP (PDO, Sessions)
- Database -> MySQL (via XAMPP)
- Tools -> jsPDF, SheetJS (XLSX), AJAX
- Environment -> Localhost (XAMPP / Apache + MySQL)

## 🏁 Summary

This project demonstrates a fully functional inventory and purchase management system, combining database operations, user authentication, interactive UI, and analytical reporting in one integrated web application.

It's a strong example of a complete full-stack web application built with PHP and MySQL - suitable for portfolio demonstration or real-world use in small retail or warehouse environments.
