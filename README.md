# Filfoods Kamoi

**Filfoods Kamoi** is a web-based, mobile-first e-commerce platform designed for distributing regional food products and niche groceries. The application features a dynamic, asynchronous shopping cart engine, relational order-processing pipelines, and a custom client-side internationalization system handling multilingual data rendering natively without database-query overhead.

**Live Demo:** [https://gict.xsrv.jp/rk_web/filfoods](https://gict.xsrv.jp/rk_web/filfoods)

---

## Core Features

* **Asynchronous Shopping Cart Engine:** Powered by the JavaScript Fetch API, allowing users to add, mutate, or flush cart items in real-time without reloading the webpage.
* **Dual-Language Localization (i18n):** Client-side localization handling instant toggling between English and Japanese text structures across all UI layouts.
* **Relational Checkout Pipeline:** Converts transient session-based cart states into permanent, relational database transactions across historical ledger tables upon final checkout.
* **Modern Mobile-First UI:** Responsive interface layout built using modern CSS styling paradigms and glassmorphic design principles optimized for mobile web browsers.

---

## Tech Stack

| Layer | Technology | Implementation Details |
| :--- | :--- | :--- |
| **Frontend** | HTML5, CSS3, JavaScript (ES6+) | Mobile-first responsive layout, asynchronous Fetch API transactions, custom UI DOM injection routines. |
| **Backend** | PHP 8.2 (Vanilla / PDO) | Object-oriented session state handling, parametric SQL execution, database abstraction layer. |
| **Database** | MySQL (MariaDB) | Relational database management engine storing structured user accounts, inventory schemas, and order logs. |
| **Localization** | Structured JSON Data | Client-side Internationalization (i18n) layer decoupling UI text copy from static backend code templates. |
| **Dev Environment**| XAMPP | Apache server runtime module paired with a localized phpMyAdmin administrative dashboard. |

---

## Technical Deep Dive & CRUD Architecture

The platform separates volatile application data (temporary shopping configurations cached in server sessions) from persistent transaction records (user registries, inventory logs, and order receipts mapped inside MySQL).


```

[Client UI Browser]
│
├── (Fetch API / JSON) ──► [cart_action.php] ──► [Server Session Registry]
│                                                   (Temporary Storage)
└── (HTTP Post Checkout) ──► [checkout.php]
│
▼ (PDO Prepared Transactions)
+---------------------------------+
|         MySQL Database          |
|  [orders table]                 |
|     └── [order_items table]     |
+---------------------------------+

```

### Create Operations
* **Account Provisioning:** Registration inputs trigger secure SQL insertion actions inside the `users` database table. Passwords undergo native one-way cryptographic hashing operations using `password_hash()` prior to row insertion.
* **Relational Order Generation:** When a checkout action completes, `checkout.php` initiates a relational database transaction. It generates a single base entry within the `orders` table to log customer meta-data, captures the auto-incremented `order_id`, and runs a looping query injecting individual product line-items directly into the dependent child table (`order_items`).

### Read Operations
* **Dynamic Inventory Lookups:** Inventory loading routines utilize PHP Data Objects (PDO) passing parametric queries through to the `products` table. This allows fast, low-overhead keyword searches, category filtering (e.g., Frozen Goods, Snacks), and dynamic card sorting.
* **Client-Side Translation Mapping:** Instead of querying the database for simple language strings, translation variables are stored in lightweight, localized JSON files. The application loads the selected language schema on entry, reading context keys instantly in memory.

### Update Operations
* **Stateless Cart Synchronization:** Changing item volumes within the shopping basket issues non-blocking requests back to the backend processing layer (`cart_update.php`) via the JavaScript Fetch API. The server recalculates pricing values and alters the active `$_SESSION['cart']` matrix, returning updated values in a raw JSON payload back to the browser UI.

### Delete Operations
* **Session Memory Flushing:** Selecting a line-item teardown target prompts an array-splice routine within the current cart session context, stripping specific product IDs from memory instantly and re-calculating application ledger metrics dynamically.

---

## Local Setup & Installation

Follow these instructions to configure and run the project locally using a standard XAMPP stack.

### Prerequisites
* **PHP:** Version 8.1 or higher.
* **Database:** MySQL / MariaDB engine.
* **Web Server:** Apache server environment.

### Deployment Instructions

1. **Clone the Project Repository**
   Move into your server distribution root directory (e.g., `XAMPP/htdocs/`) and clone the codebase:
   ```bash
   git clone [https://github.com/helloreese1217/FilFoods-Kamoi_EC-Site.git](https://github.com/helloreese1217/FilFoods-Kamoi_EC-Site.git)
   cd FilFoods-Kamoi_EC-Site

```

2. **Initialize Database Relational Schema**
* Access your local database administrator interface (e.g., `phpMyAdmin`).
* Create an empty target database schema labeled `filfoodskamoi_db`.
* Open the SQL execution window and run the relational schema script:


```sql
CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    order_status VARCHAR(50) DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS order_items (
    item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE
);

```


3. **Establish Environment Database Credentials**
Ensure your centralized database runtime connector configuration file mirrors standard local parameters to connect seamlessly to your local database engine:
```php
<?php
$host = 'localhost';
$db   = 'filfoodskamoi_db';
$user = 'root';
$pass = ''; // Modify if your local database instance uses an authenticated password
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

```


4. **Boot the Application Runtime**
Start your Apache web server and MariaDB database engines from your XAMPP control panel. Launch the client deployment path via:
`http://localhost/FilFoods-Kamoi_EC-Site/index.php`

---

## Technical Refactoring Roadmap

* **Architecture Re-engineering to Laravel Framework:** Future updates involve moving the procedural core base toward a formal Model-View-Controller pattern using Laravel. This will migrate manual PDO calls into an Eloquent ORM abstraction layer, integrate built-in request sanitization pipelines, and automate authentication and state management via native framework middleware.
* **Type-Safe UI Layer (TypeScript):** Migration plans include converting raw JavaScript operations into explicit TypeScript structures. This will enforce static typing models over client data structures, secure payload typing on Fetch API requests, and eliminate client-side state handling bugs during runtime.
* **External Gateway Integration (Stripe API Integration):** Moving away from basic dummy checkout flows by implementing the Stripe payment gateway platform API. This setup will implement secure card tokenize handlers, execute secure webhooks to track remote settlement notifications, and issue encrypted receipts back to client components securely.

---

## Contact

* **Maintainer:** Ryo Koga
* **Email:** ryokoga2004@gmail.com
* **Project Repository:** [https://github.com/helloreese1217/FilFoods-Kamoi_EC-Site](https://github.com/helloreese1217/FilFoods-Kamoi_EC-Site)

```

```