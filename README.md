# Kinotower Admin

Учебная панель управления онлайн-кинотеатром на Laravel 12.

## Запуск

1. Установите зависимости: `composer install`.
2. Скопируйте `.env.example` в `.env`, укажите параметры MySQL и задайте собственный `ADMIN_PASSWORD`.
3. Создайте базу данных `laravel12` и запустите MySQL 8.4 с адресом `mysql-8.4` (или измените `DB_HOST`).
4. Сгенерируйте ключ и установите схему со справочниками: `php artisan key:generate` и `php artisan migrate --seed`.
5. Запустите сайт: `php artisan serve` и откройте `/admin/login`.

Пользователь администратора задаётся переменными `ADMIN_NAME`, `ADMIN_EMAIL` и `ADMIN_PASSWORD`. Значения по умолчанию предназначены только для локальной учебной среды; установите свой пароль перед публикацией приложения.

## Состав

Миграции описывают genders, countries, categories, users, films, category_films, reviews, ratings и admins. Сиды заполняют справочники и создают администратора. Вход в панель работает через отдельный `admin` guard.
