# Rolex Ni Mossing — Simple Commerce App

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge\&logo=php\&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge\&logo=mysql\&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge\&logo=javascript\&logoColor=black)
![HTML](https://img.shields.io/badge/HTML-ff6600?style=for-the-badge\&logo=html5\&logoColor=white)
![CSS](https://img.shields.io/badge/CSS-1572B6?style=for-the-badge\&logo=css3\&logoColor=white)
![XML](https://img.shields.io/badge/XML-3776AB?style=for-the-badge\&logo=xml\&logoColor=white)

<img width="1920" height="1080" alt="Landing_Page" src="https://github.com/user-attachments/assets/2acf405c-9cfb-4a8c-ab68-c158e4ab6364" />


> A simple e-commerce demo for watches — secure login/logout with email verification, product browsing, add/remove from cart with running totals, admin dashboard, responsive homepage with dark mode, product search & filtering, and PHPMailer-powered verification/password-reset emails. **Demo items only** (example names like “Rolex”) — for learning and testing only.

---

## ✨ Features

* Secure **Login / Logout** (sessions, password hashing)
* **Email Verification Before Login** — signup sends a verification link via PHPMailer; `verify.php` activates the account and `login.php` blocks unverified users
* **Google reCAPTCHA v2 on Signup** — widget in the signup modal, verified server-side in `signup.php`
* **Forgot / Reset Password Flow** — expiring (1-hour) reset tokens via `forgot_password.php` → `send_reset.php` → `reset_password.php` → `update_password.php`
* **Add to Cart / Remove Item** — persistent cart in browser localStorage (`pfrolex_cart`), with running cart totals
* **Product Details Modal** — loaded on demand via AJAX (`get_product_details.php`), no page reload
* **AJAX Pagination + Gallery/List Toggle** — 6 products per page (`filter_products.php`, `pagination.js`) with a Gallery / List view switch (`filter.js`)
* **Search & Filtering** — by product name, category, and tags
* **New Arrivals Carousel** — Swiper 8 (`new-swiper` in `index.php`, initialized in `main.js`)
* **Beautiful Homepage** — hero, featured products, mobile-first layout
* **Dark Mode** toggle (preference persisted in localStorage)
* **Mobile View / Responsive** — works well on phones & tablets
* **Admin — Order Management** — complete pending orders (`done_order.php` moves them from `orders.xml` to `sold.xml`) and a total payments summary (₱) of completed sales on the dashboard
* **Admin — Product CRUD with Image Uploads** — add/edit/delete products including image uploads (`products.php`, `upload_product.php`, `update_product.php`, AJAX delete)
* **Admin — Category Management** — create and delete categories and assign products to categories (`add_category.php`, `delete_category.php`, `ajax_*` endpoints)
* **Admin — User Management** — view and delete registered accounts (`users.php`, `delete_user.php`)

---

## 🚀 Tech Stack

* **Backend:** PHP (native)
* **Database:** MySQL / MariaDB + XML files + browser localStorage (hybrid — see below)
* **XML:** SimpleXML / DOMDocument for the catalog, categories, and orders files
* **Frontend:** HTML, CSS (responsive + dark mode), JavaScript
* **Libraries (CDN):** jQuery, Swiper 8, Boxicons
* **Security:** Google reCAPTCHA v2 on signup
* **Email:** PHPMailer (account verification + password reset)

---

## 🗄️ Data Storage — Hybrid Architecture

Data is deliberately split across three layers. MySQL/MariaDB does **not** hold the shop catalog or orders:

| Layer | What lives there |
|---|---|
| **MySQL / MariaDB** (`rolex_ng_mahirap`) | **Accounts only**: `users` and `admins` tables (schema in `docker/init.sql`) |
| **XML files** | `data.xml` — product catalog · `categories.xml` — product categories · `database/orders.xml` — pending orders (written by `placeorder.php`) · `database/sold.xml` — completed sales (an admin marking an order done moves it from `orders.xml` to `sold.xml`) |
| **Browser localStorage** | Shopping cart (`pfrolex_cart`) and dark/light theme preference (`selected-theme`, `selected-icon`) — never sent to the server until checkout |

---
<p align="center">
<img width="1694" height="4207" alt="WholePage" src="https://github.com/user-attachments/assets/a5dfd00a-9d51-45a0-a37d-f28bc2269361" />


  <img src="https://media.giphy.com/media/v1.Y2lkPTc5MGI3NjExcmh5MWhzN2kzMmo4Zmt2MDl6eDNrdzE2dWw3dXV2emM5c2dyeWM2bCZlcD12MV9naWZzX3NlYXJjaCZjdD1n/bPXKfpvkn9tQc/giphy.gif" alt="Demo GIF" />
</p>
