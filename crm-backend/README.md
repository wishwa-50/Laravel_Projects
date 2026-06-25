# 🌾 Hiru Jaya Plantation

This document describes the requirements and workflows for a Sandalwood Selling and Buyback Management System.The goal is to automate customer onboarding, plant purchase tracking, plant growth management, buyback processing, and sales commission calculation.

---

## 🚀 Tech Stack

- **Backend**: Laravel 12
- **Auth**: Laravel Sanctum
- **Routing**: Vue Router
- **Deployment**: Nginx (optional with Laradock)

---

## 🛠️ Installation Guide

### 1. Clone the Repository

```bash
git clone https://github.com/vitaloneglobal/Hiru-Jaya-Plantation-Back-End.git
cd Hiru-Jaya-Plantation-Back-End
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Setup Environment

```bash
cp .env.example .env
php artisan key:generate
```

Then update your `.env` file:

```env
APP_URL=http:your_host
DB_DATABASE=your_database
DB_USERNAME=root
DB_PASSWORD=secret
```

Then update your `corse.php` file:

```corse
'allowed_origins' => your_front_end_url,
```

### 4. Migrate and Seed the Database

```bash
php artisan migrate
php artisan db:seed
```

---

## 🧪 Run the App

### Start Laravel Backend

```bash
php artisan serve
```


## 🔐 Sanctum Auth Flow

- Request CSRF cookie: `GET /sanctum/csrf-cookie`
- Login/Register: `POST /login` or `POST /register`
- Axios is used for frontend HTTP requests


## 👤 Developed By

**R.M.S.N. Rathnayake** && 
**H.D.A.D.S Ariyasinghe**

---

## 📝 License

MIT License
