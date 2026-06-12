# Ayn Accessories

A focused e-commerce website for selling elegant women's accessories for special occasions — graduation, engagement, Eid, weddings, university events, and meaningful gifts.

---

## Project Description

Ayn Accessories is a complete Laravel e-commerce application where:
- **Customers** can browse accessories by occasion, add items to cart, and place orders
- **Admins** can manage products and orders through a dedicated admin panel

**Tagline:** *Details for every occasion.*

---

## Main Features

### Customer Features
- Browse and filter accessories by occasion
- Product detail pages
- User registration and login
- Shopping cart (add, update quantity, remove)
- Checkout with delivery information and order notes
- View order history and order details

### Admin Features
- Admin dashboard with stats (orders, revenue, products, customers)
- Create, edit, and delete products
- View all customer orders with full details
- Read customer order notes
- Update order status (Pending → Processing → Completed / Cancelled)

---

## Technologies Used

- **PHP 8.2**
- **Laravel 11**
- **Blade Templates** — server-side rendering
- **SQLite** — file-based database (no external DB server needed)
- **Bootstrap 5.3** — responsive UI
- **Google Fonts** — Playfair Display + Inter

---

## How to Run Locally

1. cd into the `ayn-accessories` directory
2. Install PHP dependencies: `composer install`
3. Copy `.env.example` to `.env` and run `php artisan key:generate`
4. Run migrations: `php artisan migrate --force`
5. Seed the database: `php artisan db:seed --force`
6. Start the dev server: `php artisan serve --host=0.0.0.0 --port=8000`

---

## Setup Commands

### Run Migrations (fresh start)
```bash
cd ayn-accessories
php artisan migrate:fresh --force
```

### Run Seeders
```bash
php artisan db:seed --force
```

### Run both together
```bash
php artisan migrate:fresh --seed --force
```

### Start the server manually
```bash
php artisan serve --host=0.0.0.0 --port=8000
```

---

## Test Accounts

### Admin Account
- **Email:** admin@example.com
- **Password:** password
- **Access:** /admin (full dashboard)

### Normal User Account
- **Email:** customer@example.com
- **Password:** password
- **Access:** Store, cart, orders

---

## Database Tables

| Table | Description |
|---|---|
| `users` | Customers and admins (is_admin flag) |
| `occasions` | Occasion categories (Graduation, Eid, etc.) |
| `products` | Accessory products with occasion, price, stock |
| `cart_items` | Items in user shopping carts |
| `orders` | Customer orders with delivery info and notes |
| `order_items` | Individual products within each order |

---

## Routes Overview

| Route | Description |
|---|---|
| `/` | Home page |
| `/products` | All accessories, filterable by occasion |
| `/products/{id}` | Product detail page |
| `/cart` | Shopping cart |
| `/checkout` | Checkout form |
| `/my-orders` | Customer order history |
| `/admin` | Admin dashboard |
| `/admin/products` | Admin product management |
| `/admin/orders` | Admin order management |

---

## GitHub Preparation

- `.gitignore` is configured to exclude `.env`, `vendor/`, `node_modules/`, `database/database.sqlite`
- Never commit secrets or the `.env` file
- Run `composer install` after cloning to restore vendor dependencies
- Run `cp .env.example .env && php artisan key:generate` after cloning

---

*Built with Laravel 11, PHP 8.2, SQLite and Bootstrap 5*

## Project Updates
- Improved project structure
- Enhanced documentation clarity

## Project Updates
