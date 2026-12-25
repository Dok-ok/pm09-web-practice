# ПМ.09 · Проектирование, разработка и оптимизация веб-приложений

Учебная практика по профессиональному модулю **ПМ.09**, вариант **7**.
Выполнил: **Долгов Доминик Романович**, группа 405, ГАПОУ «Тетюшский государственный колледж гражданской защиты».

## Проекты

| Проект | Тема (вариант 7) | Технологии | Исходники |
|---|---|---|---|
| **Информационная система компьютерного клуба** | Веб-сайт на CMS | PHP 8, MySQL (PDO), HTML5, CSS3, JavaScript | [`site/`](site/) |
| **Приложение для отслеживания веса** | Веб-приложение | PHP 8, MySQL (PDO), HTML5, CSS3, JavaScript (SVG-график) | [`app/`](app/) |

🔗 **Онлайн-демо (Vercel):** https://pm09-web-practice.vercel.app/
🔗 **Репозиторий (GitHub):** https://github.com/Dok-ok/pm09-web-practice

| Раздел онлайн-демо | Ссылка |
|---|---|
| Лендинг с обзором проектов | https://pm09-web-practice.vercel.app/ |
| Демо сайта компьютерного клуба | https://pm09-web-practice.vercel.app/site/index.html |
| Демо CMS (панель администратора) | https://pm09-web-practice.vercel.app/site/admin.html |
| Демо приложения «Трекер веса» | https://pm09-web-practice.vercel.app/app/index.html |
| Вход в демо приложения | https://pm09-web-practice.vercel.app/app/login.html |

> На Vercel размещена демонстрационная версия интерфейсов: сайт и CMS работают в браузере
> (данные — в `localStorage`), приложение «Трекер веса» полностью интерактивно в браузере
> (`localStorage`). Полные версии проектов на **PHP 8 + MySQL** находятся в папках
> `site/` и `app/` и разворачиваются на любом хостинге с поддержкой PHP 8 и MySQL
> (Beget, Timeweb, InfinityFree и др.).

## Возможности

### Сайт компьютерного клуба CYBER ARENA (`site/`)
- публичные страницы: главная, тарифы, новости, бронирование, контакты;
- собственная CMS (`site/admin/`): авторизация администратора, дашборд,
  CRUD тарифов и новостей, обработка заявок на бронирование;
- адаптивная тёмная «неоновая» вёрстка;
- защита: подготовленные PDO-запросы, CSRF-токены, экранирование вывода, хеширование пароля.

Демо-вход в CMS: `admin` / `admin12345` (в PHP-версии).

### Приложение «Трекер веса» (`app/`)
- регистрация и авторизация пользователей;
- несколько объектов наблюдения (человек, питомец и т. д.);
- внесение измерений веса (значение, дата, комментарий);
- SVG-график динамики на чистом JavaScript без внешних библиотек;
- история измерений, удаление измерений и объектов, редактирование профиля;
- защита: PDO-препроцессинг, CSRF, `password_hash`/`password_verify`, проверка прав доступа.

Демо-вход (в онлайн-демо): `demo@example.com` / `demo1234`.

## Структура репозитория

```
.
├── site/                  # PHP-код сайта компьютерного клуба (CMS)
│   ├── admin/             # панель администратора
│   ├── assets/            # CSS, JS
│   ├── config/            # настройки подключения к БД
│   ├── includes/          # шаблоны header/footer, функции
│   ├── preview/           # статические HTML-макеты страниц
│   ├── sql/database.sql   # дамп базы данных club_db
│   └── README.md
├── app/                   # PHP-код приложения «Трекер веса»
│   ├── assets/            # CSS, JS (SVG-график)
│   ├── config/            # настройки подключения к БД
│   ├── includes/          # шаблоны и функции
│   ├── preview/           # статические HTML-макеты экранов
│   ├── sql/database.sql   # дамп базы данных weight_tracker
│   └── README.md
├── demo/                  # статическое демо для Vercel (index + site/ + app/)
└── README.md
```

## Локальный запуск PHP-версий

1. Установить XAMPP (PHP 8.2+, MySQL/MariaDB, phpMyAdmin).
2. Скопировать папки `site/` и `app/` в `C:\xampp\htdocs\` (например, `htdocs/cyberarena` и `htdocs/weight-tracker`).
3. В phpMyAdmin создать базы данных `club_db` и `weight_tracker` и импортировать соответствующие `sql/database.sql`.
4. При необходимости поправить доступы к БД в `config/config.php`.
5. Открыть:
   - сайт: `http://localhost/cyberarena/`
   - панель администратора: `http://localhost/cyberarena/admin/`
   - приложение: `http://localhost/weight-tracker/`

## Демо для Vercel

Папка `demo/` — статический сайт без серверной части (HTML5 + CSS3 + JavaScript, без сборки и зависимостей).
Опубликовано на Vercel: **https://pm09-web-practice.vercel.app/**.

Повторный деплой после изменений:

```bash
npm install -g vercel   # если Vercel CLI ещё не установлен
cd demo
vercel login
vercel deploy --prod --yes --project pm09-web-practice
```

Демо-данные:
- сайт и CMS — хранятся в `localStorage` браузера (демо-вход в CMS не требуется);
- приложение — `demo@example.com` / `demo1234` (также можно зарегистрировать новый аккаунт).

## Проверка валидности

HTML-страницы проверены валидатором W3C Markup Validation Service, CSS — Jigsaw CSS Validator
(скриншоты проверок приведены в отчёте по учебной практике).

## Технологии

HTML5 · CSS3 · JavaScript · PHP 8 · MySQL · PDO · phpMyAdmin · SVG · Git · GitHub · Vercel

---

© 2025 Долгов Доминик Романович, группа 405. Учебная практика ПМ.09, вариант 7.
