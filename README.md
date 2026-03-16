# User Balance

Тестовое задание: система управления балансами пользователей.

## Стек
- PHP 8 / Laravel 11, PostgreSQL 15, Vue 3 + Vite, Bootstrap 5, Redis

## Запуск
```bash
cp .env.example .env
docker-compose up -d
docker-compose exec app php artisan migrate
docker-compose exec app php artisan balance:create-user admin Admin admin@example.com secret
```

## Команды
```bash
# Создать пользователя
php artisan balance:create-user {login} {name} {email} {password}

# Провести операцию (синхронно)
php artisan balance:process-operation {login} credit 100.00 "Пополнение"
php artisan balance:process-operation {login} debit  50.00  "Списание"

# Через очередь (Redis)
php artisan balance:process-operation {login} credit 100.00 "Пополнение" --queued
```

## Тесты
```bash
docker-compose exec app php artisan test
```
