# SEO Notes

Краткая карта того, что уже настроено в текущей Next.js-версии проекта.

## Реализовано

### Metadata

- `src/app/layout.tsx` — базовые title/description, Open Graph, Twitter card, canonical
- `src/app/page.tsx` — metadata главной
- `src/app/catalog/page.tsx` — metadata каталога
- `src/app/product/[slug]/page.tsx` — metadata карточек продукта
- `src/app/checkout/[slug]/page.tsx` — `noindex`
- `src/app/order/[orderNumber]/page.tsx` — `noindex`
- `src/app/login/page.tsx`, `src/app/register/page.tsx`, `src/app/account/page.tsx`, `src/app/admin/page.tsx` — `noindex`

### Structured Data

- `src/components/seo/JsonLd.tsx`
- `OrganizationJsonLd`
- `WebsiteJsonLd`
- `ServiceJsonLd`
- `FaqJsonLd`
- `ProductJsonLd`
- `BreadcrumbJsonLd`

### Technical SEO routes

- `src/app/sitemap.ts`
- `src/app/robots.ts`
- `src/app/manifest.ts`
- `src/app/opengraph-image.tsx`
- `src/app/product/[slug]/opengraph-image.tsx`

### Internal linking

- сквозная навигация в header/footer
- переходы `главная -> каталог -> продукт -> checkout`
- блок related products на карточке продукта

## После деплоя проверить

```bash
curl https://your-domain/sitemap.xml
curl https://your-domain/robots.txt
curl -I https://your-domain/opengraph-image
curl https://your-domain/api/health
```

## Что еще можно добавить позже

- верификацию Google Search Console и Яндекс.Вебмастера через `metadata.verification`
- richer product schema с отзывами и availability
- server-side search pages под long-tail запросы
- отдельные лендинги под бренды и категории

## Важно по scope

В этой итерации SEO доведен до рабочего production-baseline, но security-related headers и hardening намеренно не добавлялись, потому что это было вне текущего запроса.
