# Vertaé

Vertaé is a web-based shopping hub built with Laravel 12 that allows clients to browse and purchase various products including clothes, jewelry, bracelets, shoes, and more.

The system features a multi-authentication structure with separate Admin and Client panels, ensuring secure and scalable role-based access.

---

## 🛒 Features

### 👤 Client Side
- Client registration and login
- Browse products (clothes, jewels, bracelets, shoes, etc.)
- View product details
- Add items to cart
- Secure session handling

### 👨‍💼 Admin Panel
- Separate admin authentication
- Admin dashboard
- Product/Post management
- Protected admin routes
- Secure password hashing

### 🔐 Authentication System
- Multi-guard authentication (`admin` and `client`)
- Role-based route protection
- CSRF protection
- Secure password encryption using Laravel Hash

---

## 🛠️ Tech Stack

- PHP 8.2
- Laravel 12
- MySQL
- Blade Templating Engine
- MVC Architecture

---

## 📂 Project Structure

- `app/Models` – Admin, Client, Post models
- `app/Http/Controllers/Admin` – Admin logic
- `app/Http/Controllers/Client` – Client logic
- `resources/views/admin` – Admin views
- `resources/views/client` – Client views
- `config/auth.php` – Multi-auth configuration

---

## 🎯 Project Purpose

Vertaé demonstrates a structured eCommerce architecture with proper separation of roles, secure authentication handling, and scalable route protection.

This project reflects real-world Laravel application structure suitable for modern web-based shopping systems.

---

