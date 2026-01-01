# E-Book Store (Bookland)

![Logo](/images/logo.png)

A full-featured, responsive PHP/MySQL e-commerce website for selling books (digital/physical). This project includes a customer-facing storefront and a back-office admin panel for managing books, categories, FAQs, users, reviews and orders.

---

## Project Summary

- Language: PHP (compatible with PHP 8+)
- Database: MySQL / MariaDB (dump provided at `SQL/e_project.sql`)
- Frontend: HTML, CSS, Bootstrap, Swiper.js, Font Awesome, jQuery
- Libraries/vendors: See `vendor/` (swiper, animate, bootstrap-select, owl-carousel, etc.)
- Admin panel: `AdminPanel/` — product/category/user/faq management and reviews

---

## Live Features

- User authentication (registration, login)
- Product listing with categories and filters
- Product detail pages with description, author, publisher and downloadable file fields
- Shopping cart: add/remove/update quantity
- Checkout and order management (payments table + orders_items)
- User profile and order history
- Contact form and FAQ page
- Product reviews and admin moderation
- Admin panel with CRUD for books, categories, FAQs, users, and reviews
- Image/file uploads for products and user avatars

---

## Technology Stack & Third‑Party Packages

- PHP (server-side logic)
- MySQL / MariaDB (database) — import `SQL/e_project.sql`
- Bootstrap (responsive layout)
- jQuery (DOM interactions)
- Swiper.js (homepage carousel)
- Font Awesome (icons)
- Additional vendor plugins under `vendor/` and `plugins/`

---

## Database & Configuration

- Database name in project: `e project` (note the space). The SQL dump is at: [SQL/e_project.sql](SQL/e_project.sql)
- Connection files:
  - Frontend: [connection.php](connection.php)
  - Admin panel: [AdminPanel/Connection.php](AdminPanel/Connection.php)

If you prefer a DB name without a space (recommended), rename the database and update the DB name in the two connection files.

Default admin in the SQL dump (for quick login/testing):
- Email: `admin@gmail.com`
- Password: `admin123` (stored plainly in dump)

---

## Quick Setup (Local - XAMPP / WAMP)

1. Copy project folder to your server document root (e.g., `C:\xampp\htdocs\bookstore`)
2. Start Apache and MySQL services
3. Create a new database named exactly `e project` (or modify connection files to use your preferred name)
4. Import `SQL/e_project.sql` into MySQL (phpMyAdmin or CLI)

   CLI example:

   ```bash
   mysql -u root -p "e project" < "SQL/e_project.sql"
   ```

5. Ensure `connection.php` and `AdminPanel/Connection.php` have the correct MySQL credentials (host, user, password, dbname)
6. Open `http://localhost/<your-folder>/` in your browser

---

## Folder Overview (high level)

- Root files: main public pages (`index.php`, `products.php`, `books-detail.php`, `shop-cart.php`, `shop-checkout.php`, `shop-login.php`, `shop-registration.php`, `contact-us.php`, etc.)
- `AdminPanel/`: admin interface (add/update/delete products, categories, users, FAQ, reviews)
- `ActionFiles/` and `AdminPanel/ActionFiles/`: server-side action scripts
- `SQL/`: `e_project.sql` database dump
- `uploads/`, `uploaded_img/`, `Book Images/`: images and uploaded assets
- `vendor/`, `plugins/`, `js/`, `css/`: frontend libraries and assets

---

## Notes & Recommendations

- The DB name contains a space (`e project`). For portability, consider renaming to `e_project` and update both connection files.
- Password hashing: production should use secure hashing (bcrypt/Argon2). The SQL dump includes unhashed admin password. Migrate to hashed passwords using `password_hash()`.
- Input sanitization: Review all form inputs for SQL injection and XSS; prefer prepared statements (PDO or mysqli prepared statements).
- File uploads: Validate file types and store uploads outside webroot or defend via .htaccess rules.

---

## Where to look next

- Frontend entry: [index.php](index.php)
- Header & nav: [header.php](header.php)
- DB dump: [SQL/e_project.sql](SQL/e_project.sql)
- Admin panel: [AdminPanel/index.php](AdminPanel/index.php)

---

## Attribution

Originally based on a Bookstore template (theme assets and structure present). Vendor libraries remain in `vendor/` and `plugins/`.

---

If you'd like, I can:
- Replace the database name with `e_project` across the project and update connections.
- Harden security (password hashing, prepared statements) and open a PR with those changes.
- Enhance the README with screenshots or a demo GIF (I can generate placeholders).

