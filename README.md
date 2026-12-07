# Лабораторна робота №3
## Створення RestFull API за допомогою Laravel

**Виконав:** Фесенко Владислав Юрійович
**Група:** 6.1213-2пі

### Мета
Опанування основних концепцій та паттернів розробки вебдодатків на прикладі фреймворку Laravel.

### Технології
- Laravel 12 + PHP 8.2
- Eloquent ORM + MySQL
- Laravel Paginate - пагінація
- Form Request - валідація
- Docker + Docker Compose
- 【entity-Faker¦canonical_name=Faker】 - сидер для тестових даних

### Сутності
**Subscriber** - id, email, name, created_at, updated_at
**Subscription** - id, subscriber_id, service, topic, payload, expired_at, created_at, updated_at

Зв'язок: `Subscriber 1:N Subscription`

### Структура проєкту
- `app/Http/Controllers/Api` - контролери
- `app/Services` - сервіси з бізнес-логікою
- `app/Http/Requests` - валідація
- `app/Models` - моделі
- `database/migrations` - міграції
- `database/factories` + `database/seeders` - тестові дані

### Як запустити проєкт

```bash
composer install
cp .env.example .env
docker compose up -d
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve --port=8081
