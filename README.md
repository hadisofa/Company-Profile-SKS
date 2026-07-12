# SKS - Sistem Kebut Semalam

## Project Structure
```
sks-company-profile/
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── main.js
│   └── img/
│       └── admin/
│           ├── aufa.jpg
│           ├── hadi.jpg
│           └── selvy.jpg
├── config/
│   └── config.php
├── includes/
├── admin/
│   ├── dashboard.php
│   ├── users.php
│   ├── orders.php
│   └── testimonials.php
├── user/
│   └── dashboard.php
├── auth/
│   ├── contact_process.php
│   └── logout.php
├── database/
├── index.php
├── login.php
├── register.php
└── database.sql
```

## Installation Instructions

### 1. Running on Localhost (XAMPP)

1. Install XAMPP from https://www.apachefriends.org
2. Start Apache and MySQL services
3. Copy the `sks-company-profile` folder to `C:\xampp\htdocs\`
4. Open browser and go to `http://localhost/sks-company-profile`

### 2. Import Database

1. Open phpMyAdmin at `http://localhost/phpmyadmin`
2. Create a new database named `sks_db`
3. Import the `database.sql` file located in the project root

### 3. Replace Admin Photos

1. Place your admin photos in `assets/img/admin/` folder
2. Rename them as:
   - `aufa.jpg` - Aufa Hazimul Fikri
   - `hadi.jpg` - Mohammad Hadi Sofa
   - `selvy.jpg` - Selvy Ana Safara
3. Recommended size: 300x300px

## Login Credentials

### Admin Login
- URL: `http://localhost/sks-company-profile/login.php`
- Username: `aufa`, `hadi`, or `selvy`
- Password: `password`

### User Registration
- Register at `http://localhost/sks-company-profile/register.php`

## Features

- **Frontend**: Modern glassmorphism design with dark mode
- **Responsive**: Mobile-first design using Tailwind CSS
- **Login System**: Admin and User authentication with session management
- **Admin Dashboard**: Order statistics, user management, order tracking
- **Database**: MySQL with 5 tables (users, admins, orders, testimonials, contacts)

## Technologies Used

- HTML5
- Tailwind CSS (CDN)
- JavaScript
- PHP Native
- MySQL

## Colors
- Maroon: #6D071A
- Dark Burgundy: #3A0A12
- Gold Accent: #D4A373
- Soft Black: #0F0F10
- Soft White: #F5F5F5