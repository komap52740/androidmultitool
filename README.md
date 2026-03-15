# UnlockRental

MVP веб-сайта для аренды сервисных программ по ремонту телефонов. Проект собран на `Laravel 11`, `FilamentPHP 3`, `MySQL`, `Tailwind CSS`, `Alpine.js` и `Laravel Breeze`.

## Что реализовано

- Публичная витрина на русском языке: главная, каталог, карточка товара, оформление заказа, страница заказа.
- Ручная оплата по реквизитам: карта, ФИО, банк, СБП и комментарий редактируются в админке.
- Предзагруженные аккаунты в базе: `Product -> Account -> Order`.
- Автоматическая выдача аккаунта после подтверждения оплаты в Filament.
- Email-уведомления покупателю: письмо о создании заказа и письмо с логином/паролем.
- CSV bulk import аккаунтов через `Filament ImportAction`.
- API проверки лицензии: `GET /api/license/check`.
- Статистика в админке: активные аккаунты, заказы за сегодня/неделю, ожидающие оплату.
- Сидеры с 3 тестовыми продуктами, 10 аккаунтами и администратором.

## Основные сущности

- `Product`: название, slug, описание, скриншоты, цены на 4 периода.
- `Account`: логин, пароль, статус, срок действия, связь с заказом.
- `Order`: номер заказа, email клиента, период, сумма, статус, выданный аккаунт.
- `Setting`: платежные реквизиты, Telegram, support email, параметры уведомлений.

## Структура проекта

```text
app/
  Enums/
  Filament/
    Imports/
    Pages/
    Resources/
    Widgets/
  Http/Controllers/
  Mail/
  Models/
  Services/
database/
  factories/
  migrations/
  seeders/
public/
  products/
resources/views/
  auth/
  components/
  emails/
  filament/
  orders/
  products/
routes/
  web.php
  api.php
```

## Установка и запуск

1. Установите зависимости:

```bash
composer install
npm install
```

2. Подготовьте окружение:

```bash
cp .env.example .env
php artisan key:generate
```

3. Укажите в `.env` MySQL-доступы:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=unlockrental
DB_USERNAME=unlockrental
DB_PASSWORD=secret
```

4. Создайте симлинк для публичных файлов и накатите базу:

```bash
php artisan storage:link
php artisan migrate --seed
```

5. Соберите фронтенд и запустите проект:

```bash
npm run build
php artisan serve
```

6. Для `Filament ImportAction` запустите worker:

```bash
php artisan queue:work
```

## Тестовые доступы

- Админка: `/admin`
- Email: `admin@unlockrental.ru`
- Пароль: `Admin12345!`

## CSV импорт аккаунтов

В админке откройте `Аккаунты -> Импорт CSV`, выберите продукт и загрузите CSV-файл.

Минимальный формат:

```csv
username,password
unlock_demo_1,Secret123!
unlock_demo_2,Secret123!
```

## Ручная выдача после оплаты

1. Клиент создаёт заказ на сайте.
2. Сайт показывает сумму и реквизиты.
3. Клиент отправляет чек в Telegram.
4. Админ в `Заказы` нажимает `Подтвердить оплату`.
5. Система находит первый свободный аккаунт, выставляет `expires_at`, меняет статус и отправляет письмо клиенту.

## API проверки лицензии

```http
GET /api/license/check?username=unlock_demo_1&password=Secret123!
```

Ответ:

```json
{
  "active": true,
  "expires_at": "2026-04-01 15:00",
  "product": "UnlockTool Xiaomi"
}
```

Дополнительно можно передавать `email`, чтобы сверять аккаунт с email покупателя:

```http
GET /api/license/check?username=unlock_demo_1&password=Secret123!&email=client@example.com
```

## Полезные команды

```bash
php artisan migrate:fresh --seed
php artisan test
php artisan queue:work
php artisan serve
```

## Что проверить после деплоя

- Настроить SMTP в `.env`.
- Проверить сохранение скриншотов и работу `storage:link`.
- Открыть `/admin`, обновить реквизиты и Telegram.
- Протестировать создание заказа, подтверждение оплаты и письмо с доступом.
