# AMT Rental

Next.js storefront для аренды сервисных аккаунтов Android Multi Tool, UnlockFRP, Chimera Tool и UnlockTool.

## Что уже доведено до production-baseline

- Публичные страницы: главная, каталог, страница продукта, checkout, страница заказа.
- SEO-контур: `metadata`, `robots`, `sitemap`, `manifest`, Open Graph images, JSON-LD.
- Data layer на Prisma с fallback на демо-каталог, чтобы проект собирался даже без БД.
- `api/health` для smoke-check после деплоя.
- `Dockerfile`, `.env.example`, CI workflow и standalone build.
- Seed для продуктов, тарифов и тестовых пользователей.

## Что сознательно не трогалось

- Безопасность, hardening и auth-flow.
- RBAC, rate limiting, CSP, загрузка чеков, защита админки.
- Полноценный кабинет и backoffice: маршруты оставлены как точки расширения.

## Стек

- Next.js 15 + App Router + TypeScript
- Tailwind CSS
- Prisma + PostgreSQL
- Zod
- Lucide React

## Быстрый старт

```bash
npm install
cp .env.example .env
```

Заполните минимум:

- `NEXT_PUBLIC_APP_URL`
- `DATABASE_URL`
- `NEXT_PUBLIC_SBP_PHONE`
- `NEXT_PUBLIC_CARD_NUMBER`
- `NEXT_PUBLIC_CARD_HOLDER`
- `NEXT_PUBLIC_BANK_NAME`
- `NEXT_PUBLIC_USDT_ADDRESS`

Опционально:

- `NEXT_PUBLIC_TELEGRAM_URL`
- `NEXT_PUBLIC_SUPPORT_EMAIL`
- `NEXT_PUBLIC_YANDEX_METRIKA_ID`
- `NEXT_PUBLIC_GA_ID`

## Локальный запуск

```bash
npm run dev
```

Приложение поднимется на `http://localhost:3000`.

## Подготовка базы

```bash
npm run db:push
npm run db:seed
```

Seed создает:

- продукты: Android Multi Tool, UnlockFRP, Chimera Tool, UnlockTool
- тарифы для каждого продукта
- admin: `admin@androidmultitool.ru` / `admin123`
- test user: `test@example.com` / `user123`

## Проверки перед деплоем

```bash
npm run lint
npm run typecheck
npm run build
```

## Production запуск

Через Node:

```bash
npm run build
npm run start
```

Через Docker:

```bash
docker build -t amt-rental .
docker run --env-file .env -p 3000:3000 amt-rental
```

## Полезные маршруты

- `/` — главная
- `/catalog` — каталог
- `/product/[slug]` — карточка продукта
- `/checkout/[slug]` — оформление заказа
- `/order/[orderNumber]` — статус заказа
- `/api/health` — health-check
- `/sitemap.xml` — sitemap
- `/robots.txt` — robots

## Статус текущего scope

Эта итерация делает проект сборочным, деплоимым и пригодным для индексации. Если следующий шаг нужен именно "до полного продакшена", логично продолжать уже по слоям:

1. авторизация и закрытие сервисных разделов
2. админский workflow для заказов
3. загрузка чеков и файловое хранилище
4. операционное логирование и мониторинг
