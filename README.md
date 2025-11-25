# 🍽️ Multi-Restaurant Ordering System

A comprehensive, full-stack multi-restaurant ordering and management platform built with **Laravel 12**, **Inertia.js**, and **Vue 3**. The system enables customers to browse multiple restaurants, place orders, track order status, and manage notifications in real-time.

<p align="center">
  <strong>Built with Laravel • Vue 3 • Inertia.js • Tailwind CSS</strong>
</p>

---

## 📋 Table of Contents

-   [Overview](#overview)
-   [Features](#features)
-   [Technology Stack](#technology-stack)
-   [Project Architecture](#project-architecture)
-   [Major Components](#major-components)
-   [Installation & Setup](#installation--setup)
-   [API Endpoints](#api-endpoints)
-   [Database Schema](#database-schema)
-   [Project Workflow](#project-workflow)
-   [Contributing](#contributing)
-   [License](#license)

---

## 🎯 Overview

This is a **modern multi-restaurant ordering system** that streamlines the order management process between customers and restaurants. The application handles:

-   **Customer Management**: Registration, authentication, profile management
-   **Restaurant Management**: Menu management, order handling, status tracking
-   **Order Processing**: Multi-restaurant order placement, payment tracking
-   **Notifications**: Real-time order status updates and notifications
-   **Email Verification**: Secure customer registration with email verification

The system is designed for scalability and follows REST API best practices with a Vue 3 frontend powered by Inertia.js for seamless SPA experience.

---

## ✨ Features

### 🛍️ Customer Features

-   **User Registration & Authentication** - Secure signup with email verification
-   **Browse Restaurants** - View all available restaurants and their menus
-   **Multi-Restaurant Orders** - Place orders from multiple restaurants in one session
-   **Order History** - Track all past orders and their status
-   **Payment Management** - Mark orders as paid and track payment status
-   **Real-time Notifications** - Receive instant updates on order status changes
-   **Order Tracking** - Monitor order progress from placement to delivery

### 🏪 Restaurant Features

-   **Order Management** - View and manage incoming orders
-   **Status Updates** - Update order status (pending → preparing → ready → completed)
-   **Menu Management** - Manage restaurant menu items, pricing, and availability
-   **Table Management** - Manage restaurant tables and seating status
-   **Order History** - Access complete order history and analytics

### 🔒 Security Features

-   **Authentication Guards** - Separate authentication for customers and restaurants
-   **Email Verification** - Secure email verification for new accounts
-   **Authorization Middleware** - Role-based access control
-   **Signed URL Verification** - Secure email verification links
-   **API Token Authentication** - Sanctum/Passport token-based auth

---

## 🛠️ Technology Stack

### Backend

-   **Laravel 12** - Modern PHP web framework
-   **PHP 8.2+** - Server-side language
-   **Laravel Sanctum** - API token authentication
-   **Laravel Passport** - OAuth2 server
-   **Eloquent ORM** - Database abstraction
-   **Laravel Migrations** - Database versioning

### Frontend

-   **Vue 3** - Progressive JavaScript framework
-   **Inertia.js** - Server-driven SPA framework
-   **Tailwind CSS** - Utility-first CSS framework
-   **Vite** - Next-generation build tool
-   **Axios** - HTTP client
-   **Vue-Toastify** - Toast notifications

### Database

-   **MySQL/PostgreSQL** - Relational database
-   **Laravel Migrations** - Schema management
-   **Eloquent Relationships** - ORM relationships

### Tools & Services

-   **Composer** - PHP package manager
-   **npm/Yarn** - JavaScript dependency management
-   **Pest** - Testing framework
-   **Laravel Pint** - Code style formatter
-   **Laravel Breeze** - Authentication scaffolding

---

## 🏗️ Project Architecture

```
crudapp/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── API/
│   │   │   │   ├── AuthController.php        # Customer auth
│   │   │   │   └── RestaurantController.php  # Restaurant menus
│   │   │   ├── OrderController.php           # Order management
│   │   │   ├── RestaurantController.php      # Restaurant listing
│   │   │   ├── TableController.php           # Table management
│   │   │   └── ProfileController.php         # User profiles
│   │   ├── Middleware/
│   │   ├── Requests/                         # Form validation
│   │   └── Resources/                        # API resources
│   │
│   ├── Models/
│   │   ├── User.php                          # Customer & Restaurant
│   │   ├── Order.php                         # Orders
│   │   ├── OrderItem.php                     # Order line items
│   │   ├── Menu.php                          # Menu items
│   │   ├── Restaurant.php                    # Restaurant details
│   │   ├── Table.php                         # Table management
│   │   └── Customer.php                      # Customer profiles
│   │
│   ├── Notifications/
│   │   ├── NewOrderNotification.php           # New order alerts
│   │   ├── OrderStatusNotification.php        # Status updates
│   │   └── PaymentReceivedNotification.php   # Payment alerts
│   │
│   ├── Mail/
│   │   └── VerifyEmail.php                   # Email verification
│   │
│   └── Providers/
│       ├── AppServiceProvider.php
│       ├── AuthServiceProvider.php
│       └── TitleWordsProvider.php
│
├── routes/
│   ├── api.php                                # API routes
│   ├── web.php                                # Web routes
│   ├── auth.php                               # Auth routes
│   └── console.php                            # Artisan commands
│
├── database/
│   ├── migrations/                            # Schema definitions
│   ├── factories/                             # Test factories
│   └── seeders/                               # Database seeders
│
├── resources/
│   ├── views/                                 # Inertia components
│   ├── js/                                    # Vue components
│   └── css/                                   # Tailwind styles
│
├── config/
│   ├── app.php                                # App configuration
│   ├── auth.php                               # Auth configuration
│   ├── database.php                           # Database config
│   └── ...                                    # Other configs
│
└── storage/                                   # File uploads & cache
```

---

## 🧩 Major Components

### 1. **Authentication System** 🔐

-   **Location**: `app/Http/Controllers/API/AuthController.php`
-   **Features**:
    -   Customer signup with email verification
    -   Secure login with token generation
    -   Logout functionality
    -   User profile retrieval
    -   Email verification resend

### 2. **Order Management** 📦

-   **Location**: `app/Http/Controllers/OrderController.php`
-   **Key Methods**:
    -   `store()` - Create new orders (supports multiple restaurants)
    -   `index()` - Fetch orders (customer-specific or restaurant-specific)
    -   `updateStatus()` - Update order status
    -   `paymentDone()` - Mark payment as received
    -   `userOrders()` - Get customer's order history
    -   `notifications()` - Real-time order notifications

### 3. **Restaurant Management** 🏪

-   **Location**: `app/Http/Controllers/RestaurantController.php`
-   **Features**:
    -   List all restaurants with active menus
    -   Menu item management (create, update, delete)
    -   Table management and availability
    -   Restaurant profile management
    -   Order fulfillment tracking

### 4. **Models & Relationships** 🔗

#### User Model

```php
// Can be both customer and restaurant
User::restaurant()    // Restaurant details
User::menus()         // Restaurant menus
User::tables()        // Restaurant tables
User::orders()        // For customers
User::notifications() // Notifications
```

#### Order Model

```php
Order::items()        // OrderItem relationship
Order::user()         // Customer
Order::restaurant()   // Restaurant
Order::menu()         // Menu items
```

#### Menu Model

```php
Menu::restaurant()    // Belongs to restaurant
Menu::orders()        // Through OrderItem
Menu::table()         // Assigned to table
```

### 5. **Notifications** 📨

-   **Location**: `app/Notifications/`
-   **Types**:
    -   `NewOrderNotification` - Alert restaurant of new order
    -   `OrderStatusNotification` - Notify customer of status change
    -   `PaymentReceivedNotification` - Notify restaurant of payment

### 6. **Email Verification** ✉️

-   Secure signed URL verification
-   Resend verification email functionality
-   Automatic email notification on registration

---

## 📦 Installation & Setup

### Prerequisites

-   PHP 8.2 or higher
-   Node.js 18+ and npm/Yarn
-   MySQL 8.0+ or PostgreSQL
-   Composer

### Step 1: Clone Repository

```bash
git clone https://github.com/usamasansi/multi-restaurant-ordering-system.git
cd multi-restaurant-ordering-system
```

### Step 2: Install Dependencies

**PHP Dependencies:**

```bash
composer install
```

**JavaScript Dependencies:**

```bash
npm install
```

### Step 3: Environment Setup

```bash
cp .env.example .env
php artisan key:generate
```

Configure your `.env` file:

```env
APP_NAME="Multi-Restaurant Ordering System"
APP_ENV=local
APP_KEY=<generated-by-key:generate>
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=restaurant_ordering
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=<your-username>
MAIL_PASSWORD=<your-password>
MAIL_FROM_ADDRESS=noreply@restaurant.local
```

### Step 4: Database Setup

```bash
php artisan migrate
php artisan db:seed
```

### Step 5: Run Development Server

```bash
npm run dev
```

This will start:

-   **Laravel Server**: http://localhost:8000
-   **Vite Dev Server**: http://localhost:5173

---

## 🔌 API Endpoints

### Authentication

```
POST   /api/signup              # Customer registration
POST   /api/login               # Customer login
POST   /api/logout              # Customer logout
GET    /api/user                # Get current user
GET    /api/me                  # Get profile info
```

### Restaurants & Menus

```
GET    /api/restaurants         # List all restaurants with menus
GET    /api/restaurants/{id}    # Get restaurant details
```

### Orders

```
POST   /api/orders              # Create new order
GET    /api/orders              # Fetch orders (context-dependent)
GET    /api/my-orders           # Get customer's orders
PUT    /api/orders/{id}/status  # Update order status
GET    /api/orders/{id}/payment-done  # Mark payment complete
```

### Notifications & Email

```
GET    /api/notifications       # Get user notifications
POST   /api/email/verify/resend # Resend verification email
GET    /api/email/verify/{id}/{hash}  # Verify email
```

---

## 🗄️ Database Schema

### Key Tables

**users** - Customers and restaurants

```
id, name, email, password, email_verified_at, user_type, created_at
```

**orders** - Customer orders

```
id, user_id, restaurant_id, status, total, created_at, updated_at
```

**order_items** - Order line items

```
id, order_id, menu_id, quantity, price, created_at
```

**menus** - Restaurant menu items

```
id, restaurant_id, table_id, name, description, price, image, status, created_at
```

**restaurants** - Restaurant details

```
id, user_id, name, address, phone, status, created_at
```

**tables** - Restaurant tables

```
id, restaurant_id, name, status, seats, created_at
```

---

## 🔄 Project Workflow

### Customer Workflow

1. **Registration** → Signup with email verification
2. **Browse** → View restaurants and menus
3. **Order** → Select items and place order
4. **Payment** → Complete payment
5. **Track** → Monitor order status
6. **Receive** → Get notifications on status changes

### Restaurant Workflow

1. **Setup** → Configure menus, tables, and availability
2. **Receive** → Get notifications of new orders
3. **Prepare** → Update order status
4. **Complete** → Mark order as complete
5. **Track** → View order history and analytics

### Order Lifecycle

```
pending → preparing → ready → completed → paid
```

---

## 🧪 Testing

Run tests using Pest:

```bash
php artisan test
npm run test
```

---

## 🚀 Deployment

### Production Build

```bash
npm run build
php artisan config:cache
php artisan route:cache
```

### Environment Configuration

Update `.env` for production:

-   Set `APP_DEBUG=false`
-   Set `APP_ENV=production`
-   Configure proper database
-   Setup email service (Mailtrap, SendGrid, etc.)
-   Configure file storage

---

## 📝 Contributing

Contributions are welcome! Please follow these guidelines:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

Please ensure:

-   Code follows PSR-12 standards
-   Tests pass before submitting PR
-   Documentation is updated
-   Commit messages are clear and descriptive

---

## 📞 Support

For issues and questions:

-   Open an issue on GitHub
-   Check existing documentation
-   Review API documentation

---

## 🎉 Acknowledgments

-   **Laravel** - The PHP framework used
-   **Vue 3** - Frontend framework
-   **Inertia.js** - Server-driven SPA
-   **Tailwind CSS** - Styling framework
-   Community contributors and testers

---

**Happy Coding! 🚀**
