import Link from "next/link";

import { ProductCard } from "@/components/catalog/product-card";
import { FaqJsonLd } from "@/components/seo/JsonLd";
import { getLowestPrice, getProducts } from "@/lib/catalog";
import { buildPageMetadata } from "@/lib/metadata";
import { formatPrice } from "@/lib/utils";

const highlights = [
  {
    title: "Оплата без онлайн-кассы",
    text: "После заказа клиент получает точную сумму и реквизиты. Подтверждение оплаты идет вручную, без интеграции с эквайрингом.",
  },
  {
    title: "Короткие и длинные тарифы",
    text: "Можно продавать доступ на час, день или несколько суток, не заставляя клиента переплачивать за месяц.",
  },
  {
    title: "Статус заказа в одном месте",
    text: "После оформления пользователь видит номер заказа, детали тарифа и дальнейшие шаги прямо на сайте.",
  },
];

export const metadata = buildPageMetadata({
  title: "Аренда Android Multi Tool и сервисных аккаунтов",
});

export default async function HomePage() {
  const products = await getProducts();
  const lowestPrice = getLowestPrice(products);
  const plansCount = products.reduce((sum, product) => sum + product.plans.length, 0);

  return (
    <>
      <FaqJsonLd />

      <section className="section-shell py-16 lg:py-24">
        <div className="grid gap-10 lg:grid-cols-[1.1fr_.9fr] lg:items-center">
          <div className="space-y-8">
            <div className="space-y-5">
              <span className="eyebrow">Продакшен storefront</span>
              <h1 className="hero-title">
                Аренда сервисных аккаунтов без перегруза для клиента и команды.
              </h1>
              <p className="section-copy max-w-2xl">
                Проект переведен на рабочий Next.js-baseline: каталог, product
                pages, checkout, order tracking, sitemap, robots, health-check и
                готовые файлы для деплоя.
              </p>
            </div>

            <div className="flex flex-wrap gap-3">
              <Link href="/catalog" className="cta-primary">
                Перейти в каталог
              </Link>
              <Link href="/checkout/android-multi-tool" className="cta-secondary">
                Протестировать checkout
              </Link>
            </div>

            <div className="grid gap-4 sm:grid-cols-3">
              <div className="stat-card">
                <div className="text-sm text-slate-400">Позиции</div>
                <div className="mt-3 font-display text-4xl text-white">
                  {products.length}
                </div>
              </div>
              <div className="stat-card">
                <div className="text-sm text-slate-400">Тарифы</div>
                <div className="mt-3 font-display text-4xl text-white">
                  {plansCount}
                </div>
              </div>
              <div className="stat-card">
                <div className="text-sm text-slate-400">Цена от</div>
                <div className="mt-3 font-display text-4xl text-white">
                  {formatPrice(lowestPrice)} ₽
                </div>
              </div>
            </div>
          </div>

          <div className="panel-highlight">
            <div className="space-y-6">
              <div>
                <p className="text-xs uppercase tracking-[0.24em] text-cyan-100/80">
                  Как это работает
                </p>
                <h2 className="mt-3 font-display text-3xl text-white">
                  Путь клиента укладывается в 3 шага
                </h2>
              </div>

              <div className="space-y-4">
                {[
                  "Клиент выбирает инструмент и срок аренды.",
                  "Оформляет заказ и получает реквизиты на странице заказа.",
                  "Команда подтверждает платеж и выдает доступ вручную.",
                ].map((step, index) => (
                  <div key={step} className="panel-muted p-5">
                    <div className="text-sm uppercase tracking-[0.24em] text-amber-100">
                      Шаг {index + 1}
                    </div>
                    <p className="mt-3 text-sm leading-7 text-slate-200">{step}</p>
                  </div>
                ))}
              </div>
            </div>
          </div>
        </div>
      </section>

      <section className="section-shell pb-16">
        <div className="grid gap-6 lg:grid-cols-3">
          {highlights.map((item) => (
            <article key={item.title} className="panel-muted">
              <h2 className="font-display text-2xl text-white">{item.title}</h2>
              <p className="mt-4 text-sm leading-7 text-slate-300">{item.text}</p>
            </article>
          ))}
        </div>
      </section>

      <section className="section-shell pb-20">
        <div className="mb-8 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
          <div>
            <span className="eyebrow">Каталог</span>
            <h2 className="section-title mt-4">Готовые продукты для аренды</h2>
            <p className="section-copy mt-4 max-w-2xl">
              Каждая карточка ведет на product page и checkout flow. В проекте
              также настроены sitemap, OG-изображения и JSON-LD для индексации.
            </p>
          </div>
          <Link href="/catalog" className="cta-secondary">
            Смотреть все
          </Link>
        </div>

        <div className="grid gap-6 lg:grid-cols-2 xl:grid-cols-4">
          {products.map((product) => (
            <ProductCard key={product.id} product={product} />
          ))}
        </div>
      </section>
    </>
  );
}
