# E-Pharmacy Store

A simple PHP/MySQL e-commerce web application for an online pharmacy. It lets customers browse categories and items, add items to a cart, and upload a prescription. An admin dashboard is included for managing categories and items.

## Tech Stack
- PHP (procedural)
- MySQL/MariaDB (via `mysqli`)
- Bootstrap 5 + jQuery (frontend)
- Material Dashboard (admin UI)
- XAMPP/LAMPP/WAMP friendly

## Features
- Public storefront
  - Browse categories and items
  - View item details
  - Add to cart, update quantities, remove items
  - Upload prescription file for orders
- Authentication
  - Session-based login/register (basic)
- Admin panel
  - CRUD for categories and items
  - Image upload for categories/items

## Project Structure (top-level)
- `admin/` Admin dashboard (add/edit/list categories and items)
- `assets/` Public CSS/JS/images
- `config/dbconfig.php` Database connection
- `functions/` Reusable functions (cart, queries, helpers)
- `includes/` Shared layout (header, navbar, footer)
- `middleware/` Auth checks for admin
- `sql/anish.sql` Database schema + seed data
- `uploads/` Uploaded images and prescriptions

## Local Setup (XAMPP on Windows)
1) Clone or copy the project into your web root, e.g.
   `C:\xampp\htdocs\E-Pharmacy-Store1`

2) Create the database and import sample data:
   - Start Apache and MySQL in XAMPP
   - Open phpMyAdmin: `http://localhost/phpmyadmin`
   - Create a database named `anish`
   - Import `sql/anish.sql`

3) Configure database connection:
   - Open `config/dbconfig.php`
   - Ensure it matches your local setup (default XAMPP):
     - host: `localhost`
     - username: `root`
     - password: `` (empty)
     - database: `anish`

4) Run the app:
   - Public site: `http://localhost/E-Pharmacy-Store1/`
   - Admin: `http://localhost/E-Pharmacy-Store1/admin/`

## Default Users (from sql/anish.sql)
- Admin: `admin@gmail.com` / `admin123`
- User: `anish@gmail.com` / `anish123`

Note: Passwords are stored in plaintext in this demo data and in the current code. Do NOT use this in production. Hash passwords before deployment.

## Key Files
- Public
  - `index.php` Home + prescription upload form
  - `items.php`, `item-view.php`, `categories.php` Browsing
  - `cart.php` Cart UI, uses `functions/handlecart.php`
  - `login.php`, `register.php`, `logout.php`
- Admin
  - `admin/index.php` Dashboard
  - `admin/category.php`, `admin/items.php` Listings
  - `admin/add-*.php`, `admin/edit-*.php`
  - `admin/code.php` Form handlers for admin CRUD
- Functions
  - `functions/userfunctions.php` Catalog/cart helpers
  - `functions/handlecart.php` AJAX endpoints for add/update/delete cart
  - `functions/myfunctions.php` Generic DB helpers + redirect

## Known Limitations
- Passwords are not hashed; add password hashing (e.g., `password_hash`) before real use
- Limited input validation and CSRF protection
- Basic authorization checks (session-based); expand for production

## How to Push This Project to GitHub
Replace `<your-username>` with your GitHub username and ensure the remote repo exists (recommended name: `E-Pharmacy-Store`). Run these in PowerShell:

```powershell
cd C:\xampp\htdocs\E-Pharmacy-Store1

# If this folder is not already a git repo
git init

# Optional: configure your identity (if not set globally)
# git config user.name "Your Name"
# git config user.email "you@example.com"

# Add and commit
git add .
git commit -m "Add initial README and project"

# Set default branch and remote (create the repo on GitHub first)
git branch -M main
git remote add origin https://github.com/<your-username>/E-Pharmacy-Store.git

# Push
git push -u origin main
```

If the remote already exists, update it instead:
```powershell
git remote set-url origin https://github.com/<your-username>/E-Pharmacy-Store.git
git push -u origin main
```

## License
Provide your preferred license (e.g., MIT) here.

## Credits
- Material Dashboard by Creative Tim
- Bootstrap, jQuery
