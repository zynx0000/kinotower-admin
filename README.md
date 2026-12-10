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

## REST API v1

Базовый адрес: `/api/v1`. Ответы API возвращаются в JSON. Открытые запросы не требуют токена; для закрытых запросов передавайте заголовок `Authorization: Bearer <token>`.

Открытые маршруты:

- `GET /films` — каталог с параметрами `page`, `size`, `sortBy` (`name`, `year`, `rating`), `sortDir` (`asc`, `desc`), `category`, `country` и `search`.
- `GET /films/{filmId}` и `GET /films/{filmId}/reviews`.
- `GET /categories`, `GET /countries`, `GET /genders`.
- `POST /auth/signup` и `POST /auth/signin` — регистрация и вход; оба возвращают токен Sanctum.

Закрытые маршруты (Sanctum Bearer token):

- `POST /auth/signout`.
- `GET /users/{userId}`, `PUT /users/{userId}`, `DELETE /users/{userId}` — свой профиль и свой аккаунт.
- `POST /users/{userId}/reviews`, `GET /users/{userId}/reviews`, `DELETE /users/{userId}/reviews/{reviewId}`.
- `POST /users/{userId}/ratings`, `GET /users/{userId}/ratings`, `DELETE /users/{userId}/ratings/{ratingId}`.

Вложенные действия доступны только владельцу аккаунта. Новые отзывы сохраняются до одобрения администратором; в публичном списке фильмов возвращаются только одобренные отзывы. Пользователь может поставить фильму одну оценку от 1 до 5.

При обновлении уже существующей локальной базы обновите демонстрационные оценки командой `php artisan db:seed --class=Database\Seeders\DemoCatalogSeeder`.

Проверка API: `php artisan test --compact`. Тесты API находятся в `tests/Feature/Api/V1/RestApiTest.php`.
