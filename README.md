<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# LOWERS


 Описание проекта
LOWERS — каталог цветов с карточками товаров и возможностью добавления в корзину. Данные хранятся в БД, изображения — в image/public (или public). Интерфейс минималистичный, акцент на карточках товаров.

 Технологии
- PHP 8.0+
- Laravel 9/10 (или ваша версия)
- Composer
- MySQL / MariaDB или SQLite
- Node.js & npm (для сборки фронтенд-ассетов)
- Git
- Опционально: Redis, Supervisor, nginx, php-fpm, Docker

 Функциональные возможности
- Просмотр каталога 
- Добавление товара в корзину (POST форма с CSRF)
- Загрузка/отображение изображений (image/public или public/)
- Миграции и сиды для начальных данных

---

# Инструкция по локальному развёртыванию

Требования (локально)
- PHP 8.0+
- Composer
- MySQL 
- Node.js 16+ и npm
- Git


1) Установка PHP‑зависимостей
composer install --no-interaction --prefer-dist


2) Установка JS‑зависимостей (при наличии ассетов)
npm install
# разработка
npm run dev
# production
npm run build


3) Создание и настройка .env
cp .env.example .env
php artisan key:generate
Пример минимальных переменных в .env:env
APP_NAME="LOWERS"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=flowers_db
DB_USERNAME=root
DB_PASSWORD=root

FILESYSTEM_DISK=public


4) Создание базы данных
- MySQL (пример):
CREATE DATABASE flowers_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
Созданы три основные таблицы: flowers, orders, users.

 Таблица: flowers
Поля:
- id (bigInteger, PK, auto-increment)
- name (string)
- price (decimal)
- description (text, nullable)
- image_path (string, nullable)
- category_id (unsignedBigInteger, nullable) — внешняя связь на категории (опционально)
- created_at, updated_at (timestamps)

Schema::create('flowers', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->decimal('price', 10, 2);
    $table->text('description')->nullable();
    $table->string('image_path')->nullable();
    $table->unsignedBigInteger('category_id')->nullable();
    $table->timestamps();
    // $table->foreign('category_id')->references('id')->on('categories')->onDelete('set null');
});


 Таблица: orders
Поля:
- id (bigInteger, PK, auto-increment)
- user_id (unsignedBigInteger, nullable) — покупатель (может быть null для гостя)
- name (string) — имя получателя
- email (string)
- items (json) — список товаров (id, qty, price и т.п.)
- total (decimal)
- status (string) — статус заказа (например: pending, paid, shipped)
- created_at, updated_at (timestamps)


Schema::create('orders', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('user_id')->nullable();
    $table->string('name');
    $table->string('email');
    $table->json('items');
    $table->decimal('total', 12, 2);
    $table->string('status')->default('pending');
    $table->timestamps();

    // $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
});


аблица: users
Поля (стандартная таблица пользователей Laravel + is_admin):
- id (bigInteger, PK, auto-increment)
- name (string)
- email (string, unique)
- email_verified_at (timestamp, nullable)
- password (string)
- is_admin (boolean, default false)
- remember_token (string, nullable)
- created_at, updated_at (timestamps)


Schema::create('users', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('email')->unique();
    $table->timestamp('email_verified_at')->nullable();
    $table->string('password');
    $table->boolean('is_admin')->default(false);
    $table->rememberToken();
    $table->timestamps();
});

 Тестовые / админские данные

Если вы хотите войти как админ в локальной среде, используйте следующие учетные данные на форме входа (только для разработки):
- Email: ruslan32r26663r2r@gmail.com
- Пароль: Fazalia16
 
5) Выполнение миграций и сидов
php artisan migrate
# при наличии сидов
php artisan db:seed

# при необходимости полностью пересоздать БД (удаляет данные)
php artisan migrate:fresh --seed


6) Символьная ссылка для публичных файлов
php artisan storage:link


7) Кеши (опционально)
php artisan config:cache
php artisan route:cache
php artisan view:cache


8) Запуск приложения локально
php artisan serve --host=127.0.0.1 --port=8000
# Откройте: http://127.0.0.1:8000
