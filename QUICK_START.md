# 🚀 Быстрый старт - Локальный запуск проекта

## Шаг 1: Проверка требований

Убедитесь, что у вас установлено:
- ✅ PHP 8.2 или выше
- ✅ PostgreSQL 14+ (или любая версия)
- ✅ Composer
- ✅ Веб-сервер (или просто откройте HTML файлы в браузере)

Проверка:
```powershell
php -v
psql --version
composer --version
```

## Шаг 2: Настройка PostgreSQL

### Вариант A: Если PostgreSQL уже установлен

1. Откройте pgAdmin или используйте командную строку
2. Создайте базу данных:
```sql
CREATE DATABASE virtual_world;
```

Или через командную строку:
```powershell
psql -U postgres -c "CREATE DATABASE virtual_world;"
```

### Вариант B: Если PostgreSQL не установлен

1. Скачайте PostgreSQL: https://www.postgresql.org/download/windows/
2. Установите (запомните пароль для пользователя postgres)
3. Создайте базу данных через pgAdmin или командную строку

## Шаг 3: Настройка Backend

1. Перейдите в папку backend:
```powershell
cd C:\Users\night\backend
```

2. Обновите `.env` файл с вашими данными PostgreSQL:
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=virtual_world
DB_USERNAME=postgres
DB_PASSWORD=ваш_пароль_от_postgres
```

3. Проверьте подключение к базе данных:
```powershell
php artisan migrate:status
```

Если видите ошибку подключения - проверьте пароль и что база данных создана.

## Шаг 4: Запуск миграций и заполнение данными

```powershell
# Запустить миграции (создать таблицы)
php artisan migrate

# Заполнить тестовыми данными
php artisan db:seed
```

После этого будут созданы:
- 5 стран
- 15 городов
- 1 админ пользователь: `admin@virtualworld.com` / `password`
- 10 тестовых пользователей: `user1@test.com` до `user10@test.com` / `password`

## Шаг 5: Запуск Laravel сервера

```powershell
php artisan serve
```

Сервер запустится на: **http://localhost:8000**

Оставьте это окно открытым!

## Шаг 6: Настройка Frontend

1. Откройте файл `C:\Users\night\frontend\js\api.js`
2. Убедитесь, что API_BASE_URL правильный:
```javascript
const API_BASE_URL = 'http://localhost:8000/api';
```

3. Откройте `C:\Users\night\frontend\index.html` в браузере

**Важно:** Откройте через файловую систему (file://) или используйте простой HTTP сервер:

### Вариант A: Просто открыть в браузере
- Правой кнопкой на `index.html` → "Открыть с помощью" → ваш браузер

### Вариант B: Использовать Python HTTP сервер (если установлен Python)
```powershell
cd C:\Users\night\frontend
python -m http.server 8080
```
Затем откройте: http://localhost:8080

### Вариант C: Использовать PHP встроенный сервер
```powershell
cd C:\Users\night\frontend
php -S localhost:8080
```
Затем откройте: http://localhost:8080

## Шаг 7: Тестирование

1. **Откройте приветственную страницу:**
   - http://localhost:8080/index.html (или просто index.html)

2. **Попробуйте зарегистрироваться:**
   - Нажмите "Register"
   - Заполните форму (выберите страну из списка)
   - После регистрации вы автоматически войдете

3. **Или войдите как админ:**
   - Email: `admin@virtualworld.com`
   - Password: `password`

4. **Проверьте админ-панель:**
   - http://localhost:8000/admin/dashboard
   - (Нужно войти через API сначала, чтобы получить токен)

## 🔧 Решение проблем

### Ошибка подключения к PostgreSQL

**Проблема:** `SQLSTATE[08006] [7] could not connect to server`

**Решение:**
1. Проверьте, что PostgreSQL запущен
2. Проверьте пароль в `.env`
3. Попробуйте подключиться через pgAdmin

### CORS ошибки в браузере

**Проблема:** `Access to fetch at 'http://localhost:8000/api/...' from origin 'null' has been blocked by CORS policy`

**Решение:**
- Уже настроено в `bootstrap/app.php`
- Если все еще есть проблемы, используйте HTTP сервер для frontend (вариант B или C выше)

### Страница не загружается

**Проблема:** Frontend не может подключиться к API

**Решение:**
1. Убедитесь, что Laravel сервер запущен (`php artisan serve`)
2. Проверьте URL в `frontend/js/api.js`
3. Откройте консоль браузера (F12) и посмотрите ошибки

### Миграции не запускаются

**Проблема:** Ошибки при `php artisan migrate`

**Решение:**
```powershell
# Очистить и пересоздать все таблицы
php artisan migrate:fresh --seed
```

## 📝 Полезные команды

```powershell
# Очистить кэш
php artisan cache:clear
php artisan config:clear

# Посмотреть все маршруты
php artisan route:list

# Создать нового пользователя через tinker
php artisan tinker
>>> User::create(['name' => 'Test', 'email' => 'test@test.com', 'password' => Hash::make('password'), 'country_id' => 1]);
```

## 🎯 Что можно проверить

1. ✅ Регистрация нового пользователя
2. ✅ Вход в систему
3. ✅ Просмотр списка стран при регистрации
4. ✅ Просмотр новостей (после создания через админку или API)
5. ✅ Создание обсуждения
6. ✅ Админ-панель (после входа)

## 💡 Следующие шаги

1. **Добавить Groq API ключ** (опционально, для AI генерации):
   - Получите ключ на https://console.groq.com/
   - Добавьте в `.env`: `GROQ_API_KEY=your_key`

2. **Создать тестовые новости:**
   - Через админ-панель
   - Или через API: `POST http://localhost:8000/api/news`

3. **Настроить ежедневное обновление мира через AI:**
   - Создать scheduled task в Laravel
   - Или запускать вручную через команду

Готово! 🎉 Проект должен работать локально.


