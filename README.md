# DTR Management System

![Laravel](https://img.shields.io/badge/Laravel-13.x-red?logo=laravel)
![Filament](https://img.shields.io/badge/Filament-5.x-blue?logo=filament)
![TailwindCSS](https://img.shields.io/badge/TailwindCSS-4.x-38bdf8?logo=tailwindcss)
![Livewire](https://img.shields.io/badge/Livewire-3.x-4e56e6?logo=livewire)

A modern **Daily Time Record (DTR)** management system built with **Laravel** and **Filament**. Track your attendance, manage work schedules, and generate accurate reports — all in one place.

## 🚀 Features

### 📚 Training Management Module
- Track employee training progress
- Fields: training name, start/end dates, required hours, completed hours, remaining hours
- Search and filter by user or training name

**Screenshots:**

![Welcome Page](public/images/screenshots/welcome.png)
*Figure 1: Welcome Page with Auto Clock-Out Reminder Announcement*

![Create Training](public/images/screenshots/training-create.png)
*Figure 2: Create Training Form – Admin Panel*

![View Training](public/images/screenshots/training-view.png)
*Figure 3: View Training with Attendance Management*

---

## 🛠️ Tech Stack

| Layer          | Technology                                                                 |
|----------------|----------------------------------------------------------------------------|
| Backend        | Laravel 13.x, PHP 8.4                                                      |
| Admin Panel    | Filament 5.x (SPA mode with progress bar)                                  |
| Frontend       | Livewire 4.x, Alpine.js, Tailwind CSS 4.x                                  |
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