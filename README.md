# API бронирования служебных автомобилей

REST API для управления бронированием служебных автомобилей с учетом должности сотрудника и категории комфорта.

## Требования

- PHP 8.2+
- Composer
- SQLite / MySQL / PostgreSQL

## Установка

```bash
# Клонирование репозитория
git clone https://github.com/USERNAME/car-booking-api.git
cd car-booking-api

# Установка зависимостей
composer install

# Копирование конфигурации
cp .env.example .env

# Генерация ключа приложения
php artisan key:generate

# Запуск миграций
php artisan migrate
```

## Структура базы данных

```
comfort_categories    - Категории комфорта (первая, вторая, третья)
positions             - Должности сотрудников
position_comfort_category - Связь должностей с доступными категориями
car_models            - Модели автомобилей
cars                  - Автомобили (с привязкой к водителю)
car_bookings          - Бронирования
users                 - Пользователи (с привязкой к должности)
```

## API

### Получение доступных автомобилей

```
GET /api/cars/available
```

**Параметры запроса:**

| Параметр | Тип | Обязательный | Описание |
|----------|-----|--------------|----------|
| user_id | int | да | ID сотрудника |
| start_at | datetime | да | Начало поездки (Y-m-d H:i:s) |
| end_at | datetime | да | Конец поездки (Y-m-d H:i:s) |
| car_model_id | int | нет | Фильтр по модели |
| comfort_category_id | int | нет | Фильтр по категории комфорта |

**Пример запроса:**

```bash
curl "http://localhost:8000/api/cars/available?user_id=1&start_at=2026-01-20%2009:00:00&end_at=2026-01-20%2018:00:00"
```

**Пример ответа:**

```json
{
  "data": [
    {
      "id": 1,
      "license_plate": "А001АА777",
      "car_model": {
        "id": 1,
        "name": "Toyota Camry",
        "comfort_category": {
          "id": 2,
          "name": "Вторая",
          "level": 2
        }
      },
      "driver": {
        "id": 5,
        "name": "Иванов Иван"
      }
    }
  ]
}
```

## Архитектура

```
app/
├── Http/
│   ├── Controllers/Api/
│   │   └── CarController.php         # Тонкий контроллер
│   └── Requests/
│       └── AvailableCarsRequest.php  # Валидация
├── Models/                           # Eloquent модели
├── Repositories/
│   └── CarRepository.php             # Доступ к БД
├── Services/
│   └── CarService.php                # Бизнес-логика
└── helpers.php                       # Helper cars()
```

## Запуск

```bash
php artisan serve
```

Сервер будет доступен по адресу: http://localhost:8000

## Лицензия

MIT
