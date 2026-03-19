import Link from "next/link";
import { notFound } from "next/navigation";

import { BreadcrumbJsonLd } from "@/components/seo/JsonLd";
import { getProductBySlug } from "@/lib/catalog";
import { buildPageMetadata } from "@/lib/metadata";
import { isDatabaseConfigured } from "@/lib/prisma";
import { siteConfig } from "@/lib/site-config";
import { formatPrice } from "@/lib/utils";

type CheckoutPageProps = {
  params: Promise<{ slug: string }>;
  searchParams: Promise<{ plan?: string; error?: string }>;
};

const errorMessages: Record<string, string> = {
  "storage-disabled": "Создание заказов временно недоступно: база данных не настроена.",
  "invalid-form": "Проверьте email, Telegram и выбранный тариф.",
  "product-not-found": "Продукт или тариф больше не доступны.",
  unknown: "Не удалось создать заказ. Попробуйте еще раз.",
};

export async function generateMetadata({ params }: CheckoutPageProps) {
  const { slug } = await params;
  const product = await getProductBySlug(slug);

  return buildPageMetadata({
    title: product ? `Оформление заказа: ${product.name}` : "Оформление заказа",
    path: `/checkout/${slug}`,
    description:
      "Checkout flow для ручной оплаты: выбор тарифа, email, Telegram и создание заказа.",
    noIndex: true,
  });
}

export default async function CheckoutPage({
  params,
  searchParams,
}: CheckoutPageProps) {
  const { slug } = await params;
  const { error, plan } = await searchParams;
  const product = await getProductBySlug(slug);

  if (!product) {
    notFound();
  }

  const selectedPlan =
    product.plans.find((item) => item.id === plan) || product.plans[0];

  return (
    <>
      <BreadcrumbJsonLd
        items={[
          { name: "Главная", href: "/" },
          { name: "Каталог", href: "/catalog" },
          { name: product.name, href: `/product/${product.slug}` },
          { name: "Оформление заказа", href: `/checkout/${product.slug}` },
        ]}
      />

      <section className="section-shell py-16">
        <div className="mb-6">
          <Link href={`/product/${product.slug}`} className="cta-secondary">
            Назад к продукту
          </Link>
        </div>

        <div className="grid gap-8 lg:grid-cols-[.95fr_1.05fr]">
          <div className="space-y-6">
            <div className="panel-highlight">
              <span className="eyebrow">Checkout</span>
              <h1 className="hero-title mt-6 text-4xl md:text-5xl">
                {product.name}
              </h1>
              <p className="section-copy mt-5">{product.description}</p>

              <div className="mt-8 grid gap-4 sm:grid-cols-2">
                <div className="stat-card">
                  <div className="text-sm text-slate-400">СБП</div>
                  <div className="mt-2 text-lg text-white">
                    {siteConfig.payment.sbpPhone}
                  </div>
                </div>
                <div className="stat-card">
                  <div className="text-sm text-slate-400">Карта</div>
                  <div className="mt-2 text-lg text-white">
                    {siteConfig.payment.cardNumber}
                  </div>
                </div>
              </div>
            </div>

            <div className="panel-muted">
              <h2 className="font-display text-2xl text-white">Что происходит дальше</h2>
              <div className="mt-5 space-y-3">
                {[
                  "Создается заказ и фиксируется тариф.",
                  "Клиент видит номер заказа и реквизиты для оплаты.",
                  "Команда подтверждает платеж и выдает доступ вручную.",
                ].map((step, index) => (
                  <div
                    key={step}
                    className="rounded-[1.25rem] border border-white/10 bg-white/[0.04] p-4"
                  >
                    <div className="text-xs uppercase tracking-[0.24em] text-cyan-100/80">
                      Этап {index + 1}
                    </div>
                    <p className="mt-2 text-sm leading-7 text-slate-300">{step}</p>
                  </div>
                ))}
              </div>
            </div>
          </div>

          <div className="panel">
            <div className="flex items-start justify-between gap-4">
              <div>
                <span className="eyebrow">Форма заказа</span>
                <h2 className="mt-4 font-display text-3xl text-white">
                  Создать заказ
                </h2>
              </div>
              <div className="chip-strong">
                {formatPrice(selectedPlan.price)} ₽
              </div>
            </div>

            {error ? (
              <div className="mt-6 rounded-[1.25rem] border border-rose-300/20 bg-rose-300/10 px-4 py-3 text-sm text-rose-100">
                {errorMessages[error] || errorMessages.unknown}
              </div>
            ) : null}

            {!isDatabaseConfigured ? (
              <div className="mt-6 rounded-[1.25rem] border border-amber-300/20 bg-amber-300/10 px-4 py-3 text-sm text-amber-100">
                База данных не настроена, поэтому в этой среде форма работает как
                продакшен-шаблон без фактического сохранения заказа.
              </div>
            ) : null}

            <form action="/api/orders" method="post" className="mt-8 space-y-6">
              <input type="hidden" name="productId" value={product.id} />
              <input type="hidden" name="productSlug" value={product.slug} />

              <div>
                <label htmlFor="email" className="field-label">
                  Email
                </label>
                <input
                  id="email"
                  name="email"
                  type="email"
                  placeholder="name@example.com"
                  className="field-input"
                  required
                />
              </div>

              <div>
                <label htmlFor="telegram" className="field-label">
                  Telegram
                </label>
                <input
                  id="telegram"
                  name="telegram"
                  type="text"
                  placeholder="@username"
                  className="field-input"
                  required
                />
              </div>

              <div>
                <label htmlFor="comment" className="field-label">
                  Комментарий
                </label>
                <textarea
                  id="comment"
                  name="comment"
                  placeholder="Например, нужен доступ сегодня до конца дня"
                  className="field-input min-h-28 resize-y"
                />
              </div>

              <div className="space-y-3">
                <div className="field-label">Тариф</div>
                {product.plans.map((item) => (
                  <label
                    key={item.id}
                    className="flex cursor-pointer items-start justify-between gap-4 rounded-[1.25rem] border border-white/10 bg-white/[0.04] p-4"
                  >
                    <div>
                      <div className="font-display text-2xl text-white">
                        {item.name}
                      </div>
                      <div className="mt-1 text-sm text-slate-400">
                        Подтверждение оплаты и выдача доступа вручную.
                      </div>
                    </div>
                    <div className="flex items-center gap-3">
                      <div className="text-right">
                        <div className="text-lg font-semibold text-white">
                          {formatPrice(item.price)} ₽
                        </div>
                        {item.isPopular ? (
                          <div className="mt-1 text-xs uppercase tracking-[0.2em] text-amber-100">
                            Популярный
                          </div>
                        ) : null}
                      </div>
                      <input
                        type="radio"
                        name="planId"
                        value={item.id}
                        defaultChecked={selectedPlan.id === item.id}
                        className="mt-1 h-4 w-4 accent-cyan-300"
                      />
                    </div>
                  </label>
                ))}
              </div>

              <button
                type="submit"
                className="cta-primary w-full disabled:cursor-not-allowed disabled:opacity-50"
                disabled={!isDatabaseConfigured}
              >
                {isDatabaseConfigured
                  ? "Создать заказ"
                  : "Создание отключено в этой среде"}
              </button>
            </form>
          </div>
        </div>
      </section>
    </>
  );
}
