<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo">
</p>

# 🛒 Inventory Management System

This is a **Laravel-based Inventory Management System** created as part of our project.  
It allows **admins** and **staff** to manage products, sales, and reports while ensuring data security and role-based access.

---

## 👥 Team Members
- Alice — Backend Developer  
- Bob — Frontend Developer  
- Carol — Database Designer  
- Dave — QA / Documentation  

---

## 🚀 Features
- **Authentication**: Login for Admin and Staff with role-based access.  
- **Admin Dashboard**: User management, product inventory, reports, and settings.  
- **Staff Dashboard**: POS (Point of Sale), inventory view, sales history, and reports.  
- **Product Management**: Add, edit, delete, and search products.  
- **Sales Tracking**: Record and view transactions with date/time.  
- **Reports**: Daily/Monthly sales reports and stock monitoring.  

---

## 🔐 Security (CIA Triad)
- **Confidentiality**: Role-based access (staff cannot access admin-only pages).  
- **Integrity**: Database migrations, form validation, and Laravel CSRF protection.  
- **Availability**: Local Laravel server ensures access during development; session handling for active users.  

---

## ⚠️ Possible Threats & Mitigations
- **SQL Injection** → Prevented via Eloquent ORM.  
- **Cross-Site Request Forgery (CSRF)** → Laravel includes CSRF tokens by default.  
- **Unauthorized Access** → Role-based middleware (`role:admin`, `role:staff`).  

---

## ⚙️ Installation
1. Clone the repo:
   ```bash
   git clone https://github.com/yourusername/inventory-management-system.git


2. 
    composer install
    npm install
    npm run dev

3. Run migrations:   php artisan migrate

4.                   php artisan serve
                  