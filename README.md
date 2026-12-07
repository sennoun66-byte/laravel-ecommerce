# 🛍️ Shopping: Laravel E-commerce Mini Project

A small e-commerce web application built with **Laravel**. Customers can browse products by category, search and filter them, and manage a shopping cart. Administrators can manage the catalog. The project also exposes a **REST API secured with Laravel Sanctum**.

> Mini project for the Full Stack course.

---

## ✨ Features

**Shop (web)**
- Home page with featured categories and latest products
- Product catalog with **search**, **category filter**, **sorting** (price, name) and **pagination**
- Product details page
- Categories page and products-by-category page
- Shopping cart (add, update quantity, remove, clear) with a live item counter in the navbar
- Responsive design built with Bootstrap 5

**Authentication and roles**
- Registration, login and logout (web sessions)
- Login rate limiting: **5 attempts per minute** (`throttle:5,1`)
- Two roles: **admin** and **customer**
- Authorization with a **Gate** (`access-admin`) and a **Policy** (`ProductPolicy`)
- Admin-only dashboard with statistics, recent products, low-stock alerts and recent users

**REST API (Laravel Sanctum)**
- Token-based authentication (register, login, logout)
- Products CRUD, categories list, order creation

**Extras**
- Custom error pages (403, 404, 419, 429, 500, 503)
- Product and category images generated locally (SVG with emoji), so no external image service is needed
- Database seeder with realistic categories, products and test accounts

---

## 🧰 Tech stack

- PHP 8.3 and Laravel
- MySQL
- Blade templates and Bootstrap 5 (loaded from a CDN)
- Laravel Sanctum
- Pest (test runner included with the project)

---

## ⚙️ Requirements

- PHP 8.2 or higher
- Composer
- MySQL (or another database supported by Laravel)
- Internet access for the Bootstrap CDN (styles and scripts)

---

## 🚀 Installation

```bash
# 1. Clone the repository
git clone https://github.com/sennoun66-byte/laravel-ecommerce.git
cd laravel-ecommerce

# 2. Install PHP dependencies
composer install

# 3. Create the environment file and the app key
copy .env.example .env        # on macOS/Linux: cp .env.example .env
php artisan key:generate

# 4. Configure your database in .env
#    DB_CONNECTION=mysql
#    DB_HOST=127.0.0.1
#    DB_PORT=3306
#    DB_DATABASE=ecommerce
#    DB_USERNAME=root
#    DB_PASSWORD=

# 5. Create the tables and fill them with sample data
php artisan migrate:fresh --seed

# 6. Start the development server
php artisan serve
```

Then open **http://127.0.0.1:8000**.

> Create the empty database (for example `ecommerce`) in MySQL before running the migrations.

---

## 👤 Test accounts

Created by the seeder (`database/seeders/ShopSeeder.php`, where you can change them):

| Role     | Email               | Password   |
|----------|---------------------|------------|
| Admin    | sennoun66@gmail.com   | `marwan44` |
| Customer | customer@gmail.com  | `marwan44` |

- **Admin**: can access `/admin`, and create, edit and delete products and categories.
- **Customer**: can browse, use the cart, and sees no admin buttons.

---

## 🗺️ Main web routes

| URL                           | Description                         | Access        |
|-------------------------------|-------------------------------------|---------------|
| `/`                           | Home page                           | Everyone      |
| `/products`                   | Catalog (search, filter, sort)      | Everyone      |
| `/products/{id}`              | Product details                     | Everyone      |
| `/categories`                 | Categories                          | Everyone      |
| `/categories/{id}/products`   | Products of one category            | Everyone      |
| `/cart`                       | Shopping cart                       | Logged in     |
| `/dashboard`                  | User dashboard                      | Logged in     |
| `/admin`                      | Administration dashboard            | Admin only    |
| `/login`, `/register`         | Authentication                      | Guests        |

---

## 🔌 REST API

Base URL: `http://127.0.0.1:8000/api`

| Method | Endpoint             | Description                    | Auth    |
|--------|----------------------|--------------------------------|---------|
| POST   | `/register`          | Create an account              | No      |
| POST   | `/login`             | Log in and get a token         | No (5 requests per minute) |
| POST   | `/logout`            | Revoke the current token       | Token   |
| GET    | `/user`              | Current user                   | Token   |
| GET    | `/products`          | List products                  | Token   |
| POST   | `/products`          | Create a product               | Token   |
| GET    | `/products/{id}`     | Show a product                 | Token   |
| PUT    | `/products/{id}`     | Update a product               | Token   |
| DELETE | `/products/{id}`     | Delete a product               | Token   |
| GET    | `/categories`        | List categories                | Token   |
| POST   | `/orders`            | Create an order                | Token   |

Send the token in the header: `Authorization: Bearer <token>`.

---

## 📁 Project structure (main parts)

```
app/
├── Http/Controllers/        Web controllers (products, categories, cart, auth)
│   └── Api/                 API controllers (Sanctum)
├── Models/                  Product, Category, Cart, CartItem, Order, OrderItem, User
│   └── Concerns/            HasImageUrl trait (generated images)
└── Policies/                ProductPolicy
database/
├── migrations/              Table definitions
└── seeders/                 ShopSeeder (sample data and test accounts)
resources/views/
├── layouts/                 app (main), guest (login/register)
├── products/, categories/, cart/, admin/, auth/, errors/
routes/
├── web.php                  Web routes
└── api.php                  API routes
```

---

## 📝 Notes

- Orders are created through the API (`POST /api/orders`). The web cart does not yet include a checkout page.
- Remote image URLs are not required: the default product images are generated by the application itself.

---

## 👨‍💻 Author

- **Name:** _Marouane Sennoun_
- **Registration number:** _SMI0034/22_
- **Repository:** https://github.com/sennoun66-byte/laravel-ecommerce