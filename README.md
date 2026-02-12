# Laravel Blog Application

A simple blog system built with **Laravel 11** as a test assignment / portfolio project.

## Features

- User registration and authentication (Laravel Breeze)
- CRUD operations for blog posts
- Users can edit and delete **only their own posts**
- Comments on posts (only for authenticated users)
- Users can delete **only their own comments**
- Categories with many-to-many relationship
- Keyword search by post title and body
- Optional filtering by category
- Form Request validation
- Authorization via middleware and policies
- XSS protection via Blade escaping
- Blade templates with Tailwind CSS

## Tech Stack

- PHP 8.1
- Laravel 11
- MySQL
- Eloquent ORM
- Blade + Tailwind CSS

## Installation

### 1. Clone the repository

git clone https://github.com/your-username/laravel-blog.git
cd laravel-blog

### 2. Install dependencies

composer install
npm install
npm run build

### 3. Environment setup

cp .env.example .env
php artisan key:generate
Configure your database connection in the .env file.

### 4. Run migrations and seeders

php artisan migrate --seed

### 5. Start the application

php artisan serve
Open in browser:
http://127.0.0.1:8000

Database Seeders
Categories are seeded using CategorySeeder

Can be re-run with:

php artisan db:seed
