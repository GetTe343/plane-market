# Plane Market — Oddity Bazaar Sprint 3

This is a PHP online shop project for Sprint 3. The old CSV version was changed to a database version.

## How to open the project

1. Copy the `planemarket` folder into the XAMPP `htdocs` folder.
2. Start Apache in XAMPP.
3. Open: `http://localhost/planemarket/index.php`

The project uses a MySQL database named `planemarket_db`. In XAMPP, make sure Apache and MySQL are both started. The database and tables are created automatically by `db.php`. I also included `database.sql` if your teacher wants to import it manually in phpMyAdmin.

## Test accounts

| Role | Username | Password |
|---|---|---|
| Admin | admin | admin123 |
| Customer | Tedy | 1234 |
| Customer | student | 1234 |

## Sprint 3 requirements completed

### 1. GitHub / version control
The project includes this `README.md` file. To put it on GitHub:

```bash
git init
git add .
git commit -m "Sprint 3 plane market project"
git branch -M main
git remote add origin YOUR_GITHUB_REPOSITORY_LINK
git push -u origin main
```

### 2. Login system with PHP sessions
The website uses `session_start()` and stores important user information:

```php
$_SESSION['user_id']
$_SESSION['username']
$_SESSION['role']
```

After login, the website displays:

```text
Welcome, username!
```

### 3. Cart navigation after login
When the user is logged in, the navigation menu shows the `Cart` link. A user can add products, update quantities, and delete products from the cart.

### 4. Database migration
The project uses a database instead of only CSV. It has:

- `users` table: id, username, password, role
- `products` table: id, name, category, price, quantity

When a purchase is confirmed, the product quantity is reduced in the database.

### 5. Admin CRUD page
The admin page is `admin.php`. Only users with role `admin` can access it.

The admin can:

- Add a new product
- Edit an existing product
- Delete a product

## Important files

| File | Purpose |
|---|---|
| `db.php` | Connects to MySQL and creates the database/tables |
| `auth.php` | Contains login/admin protection functions |
| `header.php` | Navigation menu |
| `index.php` | Product list / shop homepage |
| `login.php` | Login with sessions |
| `register.php` | Create customer account |
| `cart.php` | Show and edit cart |
| `checkout.php` | Confirms purchase and updates quantity |
| `admin.php` | Admin CRUD page |
| `style.css` | Website design |

## Oral defence: questions your teacher may ask

### What is a PHP session?
A PHP session is a way to remember information about a user while they move between pages. In my project, I use it to remember the user ID, username, role, and cart.

### Where do you start the session?
I start the session with `session_start()` at the top of pages that need session information, for example `login.php`, `index.php`, `cart.php`, and `admin.php`.

### What session variables do you store?
I store `user_id`, `username`, `role`, and `cart`.

### How does the website know if the user is admin?
In `auth.php`, I created the function `is_admin()`. It checks if `$_SESSION['role']` is equal to `admin`.

### Why is the Cart link visible only after login?
In `header.php`, I use an `if` condition. If the user is logged in, the menu shows `Cart`. If not, it shows `Login` and `Register`.

### What is CRUD?
CRUD means Create, Read, Update, Delete. In my admin page, the admin can create a product, read the product list, update a product, and delete a product.

### Where is the database created?
The MySQL database is created in `db.php`. The file creates `planemarket_db`, then creates the `users` table and the `products` table automatically.

### Which tables did you create?
I created `users` and `products`. The `products` table includes name, category, price, and quantity.

### How is the product quantity changed after purchase?
In `checkout.php`, after the user confirms the purchase, an SQL `UPDATE` reduces the product quantity.

### How did you protect the admin page?
The page `admin.php` calls `require_admin()`. If the user is not logged in or is not admin, the user is redirected away.

### Why did you use prepared statements?
Prepared statements make SQL queries safer because user input is not directly placed inside the SQL string.

### How can you demonstrate the project?
First I login with `Tedy / 1234`, add a product to the cart, update quantity, and checkout. Then I login with `admin / admin123` and show add, edit, and delete product.
