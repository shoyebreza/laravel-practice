# Laravel Essentials Cheat Sheet 🧰

A quick reference of useful Laravel Artisan commands to speed up development.

---

## 📦 Project Setup

### Create a New Laravel Project
```bash
composer create-project laravel/laravel my-app
```

### Start the Development Server
```bash
php artisan serve
```

---

## ⚙️ Application Maintenance

### Enable Maintenance Mode
```bash
php artisan down
```

### Disable Maintenance Mode
```bash
php artisan up
```

---

## 🔐 Application Key & Configuration

### Generate Application Key
```bash
php artisan key:generate
```

### Clear Config Cache
```bash
php artisan config:clear
```

### Clear Route Cache
```bash
php artisan route:clear
```

### Clear Compiled Views
```bash
php artisan view:clear
```

### Clear Cached Events
```bash
php artisan event:clear
```

### Clear Application Cache
```bash
php artisan cache:clear
```

---

## 🔁 Routing

### Show All Routes
```bash
php artisan route:list
```

---

## 🧱 Migrations & Models

### Create a New Migration
```bash
php artisan make:migration create_article_table
```

### Run Migrations
```bash
php artisan migrate
```

### Create a New Model
```bash
php artisan make:model Article
```

---

## 🎮 Controllers & Middleware

### Create a Controller
```bash
php artisan make:controller ArticleController
```

### Create Middleware
```bash
php artisan make:middleware CheckAge
```

---

## ✉️ Mailable Classes

### Create a New Mail Class
```bash
php artisan make:mail OrderShipped
```

---

## 🎨 Frontend Scaffolding

### Vue.js Scaffolding
```bash
php artisan ui vue
```

### React Scaffolding
```bash
php artisan ui react
```

### Bootstrap Scaffolding
```bash
php artisan ui bootstrap
```

### Remove Scaffolding
```bash
php artisan preset none
```

> Note: For Laravel 9+, frontend scaffolding is typically done with [Laravel Breeze](https://laravel.com/docs/starter-kits#laravel-breeze) or [Jetstream](https://jetstream.laravel.com/).

---

## 📋 Additional Helpful Commands

### Create a Seeder
```bash
php artisan make:seeder ArticleSeeder
```

### Run Seeders
```bash
php artisan db:seed
```

### Refresh Migrations & Seed
```bash
php artisan migrate:fresh --seed
```

### Tinker (REPL for Laravel)
```bash
php artisan tinker
```

---

## ✅ Recommended Next Steps

- Set up a `.env` file for environment variables.
- Configure database (`DB_CONNECTION`, `DB_DATABASE`, etc.).
- Use `php artisan storage:link` to link `storage` to `public`.

---

## 📚 Useful Links

- [Laravel Documentation](https://laravel.com/docs)
- [Laravel Artisan Console](https://laravel.com/docs/artisan)
- [Composer](https://getcomposer.org/)

---

Happy coding! 🚀
