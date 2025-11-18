# Virtual World Web App

Веб-приложение виртуального мира, где каждый пользователь - житель той или иной страны.

## Технологический стек

- **Backend**: Laravel 12+ (PHP 8.2+)
- **Frontend**: Vanilla JavaScript, HTML5, CSS3
- **База данных**: PostgreSQL 14+
- **AI**: Groq API (бесплатный tier)
- **Мультиязычность**: Русский, Английский

## Структура проекта

```
project/
├── backend/              # Laravel приложение
│   ├── app/
│   │   ├── Http/Controllers/
│   │   ├── Models/
│   │   └── Services/     # AI сервисы
│   ├── database/migrations/
│   └── routes/
├── frontend/             # Vanilla JS приложение
│   ├── index.html
│   ├── js/
│   ├── css/
│   └── locales/
└── README.md
```

## Установка

### Backend

1. Перейти в директорию backend:
```bash
cd backend
```

2. Установить зависимости:
```bash
composer install
```

3. Настроить `.env` файл:
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=virtual_world
DB_USERNAME=postgres
DB_PASSWORD=your_password

GROQ_API_KEY=your_groq_api_key
```

4. Создать базу данных PostgreSQL:
```sql
CREATE DATABASE virtual_world;
```

5. Запустить миграции:
```bash
php artisan migrate
```

6. Запустить seeders:
```bash
php artisan db:seed
```

7. Запустить сервер:
```bash
php artisan serve
```

Backend будет доступен по адресу: `http://localhost:8000`

### Frontend

1. Открыть `frontend/index.html` в браузере или использовать веб-сервер

2. Настроить API URL в `frontend/js/api.js`:
```javascript
const API_BASE_URL = 'http://localhost:8000/api';
```

## Функционал

### Пользовательский интерфейс

- **Приветственная страница** - описание проекта
- **Регистрация/Вход** - с выбором страны при регистрации
- **Главная** - просмотр карты мира и мировых событий
- **Вид города** - просмотр новостей конкретного города
- **Обсуждения** - обсуждение новостей
- **Профиль** - информация о пользователе

### Админ-панель

Доступна по адресу: `http://localhost:8000/admin/dashboard`

- Dashboard с аналитикой
- Управление новостями
- Просмотр пользователей
- Аналитика активности

### API Endpoints

**Публичные:**
- `POST /api/register` - регистрация
- `POST /api/login` - авторизация
- `GET /api/countries` - список стран
- `GET /api/countries/{id}/cities` - города страны

**Защищенные (требуют токен):**
- `POST /api/logout` - выход
- `GET /api/user/profile` - профиль пользователя
- `GET /api/news` - список новостей
- `GET /api/news/{id}` - новость
- `GET /api/events` - список событий
- `GET /api/discussions` - обсуждения
- `POST /api/discussions` - создать обсуждение
- `GET /api/posts` - посты
- `POST /api/posts` - создать пост

## AI Интеграция

Проект использует Groq API для генерации новостей и событий. Для работы необходимо:

1. Получить API ключ на https://console.groq.com/
2. Добавить ключ в `.env` файл: `GROQ_API_KEY=your_key`

AI сервисы:
- `NewsGeneratorService` - генерация новостей на основе состояния региона
- `EventGeneratorService` - создание связанных событий

## Мультиязычность

Поддерживаются языки:
- Английский (en)
- Русский (ru)

Переключение языка доступно через выпадающее меню в навигации.

## База данных

### Основные таблицы:

- `world_states` - глобальное состояние мира (обновляется раз в день AI)
- `region_states` - состояние регионов (страны/города/районы)
- `region_sentiments` - настроения и опросы по регионам (обновляется в реальном времени)
- `sentiment_snapshots` - снимки настроений для истории
- `users` - пользователи
- `countries`, `cities`, `districts` - справочники локаций
- `news` - новости
- `discussions` - обсуждения
- `posts` - посты в обсуждениях
- `events` - события

## Тестовые данные

После запуска seeders будут созданы:
- 5 стран
- 15 городов (по 3 на страну)
- 1 админ пользователь (admin@virtualworld.com / password)
- 10 тестовых пользователей

## Разработка

### Запуск миграций заново:
```bash
php artisan migrate:fresh --seed
```

### Создание нового API endpoint:
```bash
php artisan make:controller Api/YourController
```

### Создание новой миграции:
```bash
php artisan make:migration create_your_table
```

## Лицензия

MIT


