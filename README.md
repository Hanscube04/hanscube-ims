# Hanscube IMS — Small Business Inventory & Sales System
**College of Business Education (CBE) — BIT 2 Assignment**
PHP OOP + MySQL | No Frameworks | AES-256 Encryption | PDO

---

## Quick Setup (XAMPP)

### 1. Copy project to XAMPP
```
C:\xampp\htdocs\hanscube_ims\
```

### 2. Create database
- Open **phpMyAdmin** → `http://localhost/phpmyadmin`
- Click **Import** → choose `database/schema.sql` → click **Go**

### 3. Configure database (if needed)
Edit `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'hanscube_ims');
define('DB_USER', 'root');
define('DB_PASS', '');       // your XAMPP MySQL password if set
```

### 4. Generate admin password hash
Open: `http://localhost/hanscube_ims/public/generate_admin_hash.php`
Copy the hash, update `database/schema.sql` (line ~35), re-import, then **delete that file**.

### 5. Enable mod_rewrite in XAMPP
Edit `C:\xampp\apache\conf\httpd.conf`:
- Find `AllowOverride None` (under `<Directory "C:/xampp/htdocs">`) → change to `AllowOverride All`
- Ensure `LoadModule rewrite_module modules/mod_rewrite.so` is uncommented

Restart Apache.

### 6. Open the app
```
http://localhost/hanscube_ims/public/
```

---

## Default Login
| Role  | Email                   | Password    |
|-------|-------------------------|-------------|
| Admin | admin@hanscube.co.tz   | Admin@1234  |

---

## Project Structure
```
hanscube_ims/
├── config/
│   ├── config.php          # App settings, AES-256 key
│   └── database.php        # DB credentials
├── classes/
│   ├── core/
│   │   ├── Database.php    # PDO Singleton
│   │   ├── Model.php       # Abstract base model (CRUD + encryption)
│   │   ├── Controller.php  # Abstract base controller
│   │   └── View.php        # Template renderer
│   ├── models/
│   │   ├── User.php        # Auth + bcrypt
│   │   ├── Product.php     # Inventory
│   │   ├── Category.php
│   │   └── Sale.php        # POS + reports
│   ├── controllers/
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── ProductController.php
│   │   ├── SaleController.php
│   │   ├── CategoryController.php
│   │   └── ReportController.php
│   └── helpers/
│       └── EncryptionHelper.php  # AES-256-CBC
├── views/
│   ├── layouts/
│   │   ├── main.php        # Sidebar layout
│   │   └── auth.php        # Login/register layout
│   ├── auth/login.php
│   ├── auth/register.php
│   ├── dashboard/index.php
│   ├── products/           # CRUD views
│   ├── sales/              # POS + history + receipt
│   ├── categories/
│   ├── reports/
│   └── errors/404.php
├── public/
│   ├── index.php           # Entry point (web root)
│   └── .htaccess           # URL rewriting
├── database/
│   └── schema.sql          # DB schema (3NF) + seed data
└── Router.php              # Front controller / route table
```

---

## OOP Concepts Implemented
| Concept         | Where |
|----------------|-------|
| Classes & Objects | All classes instantiated as objects |
| Constructors    | Every class has `__construct()` |
| Encapsulation   | `private`/`protected` properties + getters |
| Inheritance     | `Product`, `User`, `Sale` extend `Model`; all controllers extend `Controller` |
| Polymorphism    | Each controller overrides `index()`, `create()` etc. differently |
| Abstraction     | `abstract class Model`, `abstract class Controller` |
| Singleton       | `Database::getInstance()` |

## Security Features
- AES-256-CBC encryption on sensitive DB fields (supplier_name, customer_name/phone, user full_name/phone/address)
- bcrypt password hashing (not reversible)
- PDO prepared statements (SQL injection prevention)
- Session fixation prevention (`session_regenerate_id`)
- Role-based access control (admin / user)
- `htmlspecialchars()` on all output (XSS prevention)
- HTTPOnly session cookies
