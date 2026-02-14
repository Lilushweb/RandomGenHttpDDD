# Random Number Generator API

PHP API для генерации случайных чисел в заданном диапазоне с сохранением в PostgreSQL.

## Требования

- PHP >= 8.2
- PostgreSQL 15 (или через Docker)
- Composer

## Установка

```bash
composer install
cp .env.example .env
```

Отредактируйте `.env` при необходимости (параметры подключения к БД).

## База данных

Запуск PostgreSQL через Docker Compose:

```bash
docker-compose up -d
```

Применение миграций (создание таблицы `random_numbers`):

```bash
php database/Migration/2026_02_14_create_random_numbers.php
```

## Запуск

Точка входа — `public/index.php`. Запустите встроенный PHP-сервер:

```bash
php -S localhost:8080 -t public
```

API будет доступно по адресу `http://localhost:8080`.

## API

### Создать случайное число

**POST** `/random`

Тело запроса (JSON):

```json
{
  "min": 1,
  "max": 100
}
```

Ответ `201`:

```json
{
  "id": 1,
  "value": 42
}
```

Ошибка валидации `400`:

```json
{
  "error": "min and max required"
}
```

### Получить число по ID

**GET** `/random/{id}`

Ответ `200`:

```json
{
  "id": 1,
  "value": 42
}
```

Ответ `404`:

```json
{
  "error": "Not Found"
}
```

## Примеры запросов

```bash
# Создать случайное число от 1 до 100
curl -X POST http://localhost:8080/random \
  -H "Content-Type: application/json" \
  -d '{"min": 1, "max": 100}'

# Получить число по ID
curl http://localhost:8080/random/1
```

## Структура проекта

- `Bootstrap/` — инициализация приложения, контейнер, маршруты
- `public/` — точка входа (`index.php`)
- `src/Application/` — сценарии (Use Cases), DTO
- `src/Domain/` — сущности, интерфейсы генератора и репозитория
- `src/Infrastructure/` — конфигурация, репозиторий PostgreSQL
- `src/Presentation/` — HTTP-контроллеры, роутер, запросы
- `database/Migration/` — миграции БД

---

## Архитектура и DDD

Проект построен как **Clean Architecture** и по сути является **DDD** (Domain-Driven Design): домен в центре, слой приложения оркестрирует сценарии, инфраструктура и презентация — снаружи.

### Схема слоёв и потока данных

```
                    HTTP (POST /random, GET /random/{id})
                                    │
                                    ▼
┌─────────────────────────────────────────────────────────────────────────┐
│  PRESENTATION (Presentation\Http)                                        │
│  • Router — маршрутизация                                                │
│  • RandomController — парсинг запроса, вызов Use Case, формирование JSON │
│  • CreateRandomRequest — валидация входящих данных (min, max)             │
└─────────────────────────────────────────────────────────────────────────┘
                                    │
                                    ▼
┌─────────────────────────────────────────────────────────────────────────┐
│  APPLICATION (Application\Random)                                        │
│  • GenerateRandomNumber — сценарий «сгенерировать и сохранить»            │
│  • GetRandomNumberById — сценарий «получить по ID»                        │
│  • DTO: CreateRandomInput, RandomOutput                                  │
└─────────────────────────────────────────────────────────────────────────┘
                                    │
                    ┌───────────────┴───────────────┐
                    ▼                               ▼
┌───────────────────────────────────┐  ┌───────────────────────────────────┐
│  DOMAIN (Domain\Random)           │  │  DOMAIN (интерфейсы)               │
│  • Entity: RandomNumber           │  │  • RandomNumberRepository          │
│  • Value Object: Range            │  │  • RandomNumberGeneratorInterface  │
└───────────────────────────────────┘  └───────────────────────────────────┘
                    ▲                               ▲
                    │                               │
┌─────────────────────────────────────────────────────────────────────────┐
│  INFRASTRUCTURE (Infrastructure)                                         │
│  • PgsqlRandomNumberRepository — реализация репозитория (БД)             │
│  • PhpRandomNumberGenerator — реализация генератора (rand)               │
│  • DatabaseConfig — конфигурация из .env                                 │
└─────────────────────────────────────────────────────────────────────────┘
```

Правило зависимостей: **Domain** не зависит ни от кого. **Application** зависит только от **Domain**. **Infrastructure** и **Presentation** реализуют/используют интерфейсы из Domain и Application.

### Соответствие DDD

| Концепция DDD | В проекте |
|---------------|-----------|
| **Bounded Context** | Контекст «Random» — генерация и хранение случайных чисел. Вся логика в `Domain\Random`, `Application\Random`. |
| **Entity** | `RandomNumber` — идентичность по `id`, жизнь в БД. |
| **Value Object** | `Range` — min/max, без идентичности, неизменяемый. |
| **Repository** | `RandomNumberRepository` — абстракция доступа к агрегату (сохранение/поиск по ID). Реализация в Infrastructure. |
| **Domain Service / порт** | `RandomNumberGeneratorInterface` — способ генерации числа; домен не знает, PHP это или внешний API. |
| **Application Service (Use Case)** | `GenerateRandomNumber`, `GetRandomNumberById` — один сценарий на кейс, оркестрация домена и репозитория. |

### Поток запроса (POST /random)

1. **Presentation**: роутер вызывает `RandomController::create()`, контроллер читает JSON, валидирует через `CreateRandomRequest`, строит `CreateRandomInput`.
2. **Application**: вызывается `GenerateRandomNumber::execute(CreateRandomInput)`.
3. **Domain**: создаётся `Range(min, max)`, генератор (через интерфейс) возвращает число, создаётся `RandomNumber::create(value)`.
4. **Infrastructure**: репозиторий сохраняет сущность в PostgreSQL; генератор (реализация интерфейса) вызывает `rand()`.
5. **Application**: возвращает `RandomOutput(id, value)`.
6. **Presentation**: контроллер отдаёт JSON и код 201.

Домен не знает про HTTP, JSON и PostgreSQL — только про сущности, value objects и интерфейсы репозитория/генератора. Это и есть сочетание Clean Architecture и DDD.
