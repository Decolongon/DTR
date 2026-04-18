# DTR Management System

![Laravel](https://img.shields.io/badge/Laravel-13.x-red?logo=laravel)
![Filament](https://img.shields.io/badge/Filament-3.x-blue?logo=filament)
![TailwindCSS](https://img.shields.io/badge/TailwindCSS-4.x-38bdf8?logo=tailwindcss)
![Livewire](https://img.shields.io/badge/Livewire-3.x-4e56e6?logo=livewire)

A modern **Daily Time Record (DTR)** management system built with **Laravel** and **Filament**. Track employee attendance, manage work schedules, and generate accurate reports — all in one place.

![Welcome Page](https://via.placeholder.com/800x400?text=Welcome+Page+Preview)
*Welcome page with auto clock-out reminder announcement*

---

## 🚀 Features

### 🔐 Authentication & Access
- Secure login/register pages powered by Filament
- Role-based access control (admin/employee)
- Session management and "remember me" functionality

### ⏱️ Time Tracking
- Clock in / clock out with automatic timestamps
- Daily, weekly, and monthly attendance summaries
- Auto clock-out reminders (new feature)

### 📊 Dashboard & Reporting
- Overview of today's attendance
- Charts for hours worked, overtime, and late arrivals
- Export reports to PDF/Excel

### 📚 Training Management (Module)
- Track employee training progress
- Fields: training name, start/end dates, required hours, completed hours, remaining hours
- Search and filter by user or training name

### 🎨 UI/UX
- Indigo color scheme matching Filament's primary theme
- Dark mode support
- Responsive design for mobile and desktop

---

## 🛠️ Tech Stack

| Layer          | Technology                                                                 |
|----------------|----------------------------------------------------------------------------|
| Backend        | Laravel 13.x, PHP 8.4                                                      |
| Admin Panel    | Filament 3.x (SPA mode with progress bar)                                  |
| Frontend       | Livewire 3.x, Alpine.js, Tailwind CSS 4.x                                  |
| Database       | MySQL (or any relational database)                                         |
| Authentication | Laravel Breeze / Filament's built-in auth                                  |
| Icons          | Heroicons, Preline UI                                                      |

---

## 📦 Installation

Follow these steps to run the project locally.

### Prerequisites
- PHP >= 8.4
- Composer
- Node.js & NPM
- MySQL database

### Steps

```bash
# 1. Clone the repository
git clone https://github.com/Decolongon/DTR.git
cd DTR

# 2. Install PHP dependencies
composer install

# 3. Copy environment file and generate key
cp .env.example .env
php artisan key:generate

# 4. Configure database in .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dtr_db
DB_USERNAME=root
DB_PASSWORD=

# 5. Run migrations and seeders (if any)
php artisan migrate --seed

# 6. Install and build frontend assets
npm install
npm run build

# 7. Start the development server
php artisan serve
