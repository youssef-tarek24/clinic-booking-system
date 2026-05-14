# Clinic Booking System (Healthcare Platform)

A comprehensive **Full-Stack Healthcare Management System** designed to streamline patient bookings and administrative workflows. This project emphasizes **Security (RBAC)**, **Data Isolation**, and **Cross-Platform Synchronization**.

## 🛠️ Tech Stack
* **Framework:** Laravel (PHP 8.x)
* **Frontend:** Blade Engine, JavaScript (ES6+), AdminLTE Dashboard
* **CSS Framework:** Bootstrap / Tailwind CSS
* **Database:** MySQL (Relational Design & Normalization)
* **Communication:** Mailtrap (Email Testing), Laravel Events & Listeners

## 🚀 Key Engineering Features
* **RBAC (Role-Based Access Control):** Implemented strict data isolation between Admins, Doctors, and Patients to ensure privacy and security.
* **Unified RESTful API:** Developed a centralized API layer to ensure seamless data synchronization between the web dashboard and mobile clients.
* **Automated Notification System:** Leveraged **Laravel Events** and **Mailtrap** to trigger real-time booking confirmations and system alerts.
* **Admin Dashboard:** Integrated **AdminLTE** for a high-performance, responsive management interface for clinic staff.

## 🏗️ System Architecture
The project follows a modular **MVC Architecture**:
1. **Model:** Complex relationships (One-to-Many, Many-to-Many) for Doctors, Appointments, and Patient Records.
2. **View:** Responsive Blade templates optimized for clinical environments.
3. **Controller:** Clean business logic handling appointment scheduling and validation.

## 📥 Installation & Setup
1. `git clone https://github.com/youssef-tarek24/clinic-booking-system.git`
2. `composer install && npm install`
3. `cp .env.example .env && php artisan key:generate`
4. `php artisan migrate --seed` (Includes sample roles and permissions)