# ☕ Cafe Menu – Coffee Shop Management System

A dynamic coffee shop menu and management system built with **Laravel 9, PHP, and MySQL**.

## 📸 Screenshots

### Homepage

![Cafe Menu Homepage](screenshots/homepage.png)

## 📖 Overview

Cafe Menu is a web-based coffee shop application designed to display products and categories through a modern and user-friendly interface.

The system includes an admin dashboard that allows administrators to manage menu categories and products dynamically through a MySQL database.

## ✨ Features

- Dynamic menu categories and products.
- Database-driven menu content.
- Product images and descriptions.
- Responsive frontend interface.
- Admin dashboard.
- Category management (Create, Read, Update, Delete).
- Product management (Create, Read, Update, Delete).
- Product image upload and management.
- Organized Laravel application structure.

## 🛠️ Technologies Used

| Technology | Purpose |
|---|---|
| PHP | Backend programming |
| Laravel 9 | Backend framework |
| MySQL | Database |
| HTML5 | Page structure |
| CSS3 | Styling |
| JavaScript | Frontend interactions |
| Tailwind CSS | UI styling |
| Vite | Frontend asset management |

## ⚙️ Installation

### 1. Clone the repository

```bash
git clone https://github.com/hamadelmalik/caffe-menu.git
```

### 2. Navigate to the project directory

```bash
cd caffe-menu
```

### 3. Install PHP dependencies

```bash
composer install
```

### 4. Create the environment file

```bash
cp .env.example .env
```

On Windows PowerShell, you can use:

```powershell
Copy-Item .env.example .env
```

### 5. Generate the application key

```bash
php artisan key:generate
```

### 6. Configure the database

Create a MySQL database and update the database settings in your `.env` file.

### 7. Run database migrations

```bash
php artisan migrate
```

### 8. Install frontend dependencies

```bash
npm install
npm run build
```

### 9. Start the Laravel development server

```bash
php artisan serve
```

Open your browser:

```text
http://127.0.0.1:8000
```

## 📂 Project Repository

[GitHub – Cafe Menu](https://github.com/hamadelmalik/caffe-menu)

## 👨‍💻 Developer

**Hamad Abdallah Elzebair**

Laravel Backend Developer | Flutter Developer | UI/UX Designer

- GitHub: [@hamadelmalik](https://github.com/hamadelmalik)

---

*Built with Laravel and MySQL.*
