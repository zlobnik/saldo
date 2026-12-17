# Деплой «Сальдо» на Railway

Сайт — Laravel + SQLite. На GitHub Pages он не работает (там только статика). Railway берёт код из GitHub-репозитория, собирает по `Dockerfile` и даёт публичную ссылку.

Файлы для деплоя уже лежат в `src/`: `Dockerfile`, `.dockerignore`, `railway.json`. Трогать их не нужно.

---

## Шаг 1. Залить код на GitHub

Репозиторием должна быть **папка `src/`** (в ней `composer.json`, `artisan`, `Dockerfile`).

В терминале:

```
cd путь/к/Saldo/src
git init
git add .
git commit -m "Saldo: Laravel finance service"
git branch -M main
git remote add origin https://github.com/zlobnik-git/saldo.git
git push -u origin main
```

Перед `git remote add` создай пустой репозиторий `saldo` на github.com (New repository, без README).

> Если удобнее залить всю папку `Saldo`, а не `src` — тоже можно, но тогда на шаге 3 в Railway задай **Root Directory = `src`**.

`.env`, `vendor`, локальная база в репозиторий не попадут (исключены в `.gitignore`/`.dockerignore`) — это правильно.

---

## Шаг 2. Создать проект в Railway

1. Открой **railway.com** → **Login** → **Login with GitHub** (аккаунт создаётся в один клик через GitHub).
2. **New Project** → **Deploy from GitHub repo** → выбери репозиторий `saldo`.
3. Railway увидит `Dockerfile` и начнёт сборку сам.

---

## Шаг 3. Переменные окружения

В проекте → вкладка **Variables** → добавь (Raw Editor, вставь блок целиком):

```
APP_NAME=Saldo
APP_ENV=production
APP_KEY=base64:slYvTnJgispwHYiri2M/XaKkWVhyKnjFkezK483sD1c=
APP_DEBUG=false
APP_LOCALE=ru
APP_FALLBACK_LOCALE=ru
LOG_CHANNEL=stderr
DB_CONNECTION=sqlite
DB_DATABASE=/app/database/database.sqlite
DB_FOREIGN_KEYS=true
SESSION_DRIVER=file
SESSION_ENCRYPT=true
SESSION_SECURE_COOKIE=true
BCRYPT_ROUNDS=12
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

`APP_KEY` выше уже сгенерирован и валиден — можно оставить этот, можно сгенерировать свой (`php artisan key:generate --show`).

Сессии и кэш переведены на `file`, очередь на `sync` — чтобы не зависеть от таблиц в базе. Это надёжнее для демо.

---

## Шаг 4. Домен

Проект → **Settings** → **Networking** → **Generate Domain**. Получишь ссылку вида `saldo-production.up.railway.app`.

После этого добавь ещё одну переменную и передеплой:

```
APP_URL=https://твой-домен.up.railway.app
```

---

## Готово. Проверка

Открой домен. Учебный вход:

- Пользователь: `demo@finflow.test` / `DemoFinance2026!`
- Администратор: `admin@finflow.test` / `AdminFinance2026!`

---

## Что важно знать

- **База SQLite пересоздаётся при каждом передеплое.** Демо-данные засеиваются автоматически при старте, так что демо-вход и примеры всегда на месте, но операции, которые ты добавишь руками, после передеплоя пропадут. Для защиты это нормально.
- Хочешь, чтобы данные сохранялись между передеплоями: Railway → проект → **Volumes** → New Volume, mount path `/app/database`. Тогда файл базы живёт в томе.
- Нужен MySQL вместо SQLite — добавь в Railway плагин MySQL и поменяй переменные по образцу `src/.env.mysql.example` (`DB_CONNECTION=mysql`, host/port/user/password из Railway). Миграции уже умеют и SQLite, и MySQL.
- Бесплатный тариф Railway засыпает при простое — первый заход после паузы может грузиться несколько секунд. Для защиты открой сайт заранее.
