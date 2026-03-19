import Link from "next/link";
import { notFound } from "next/navigation";

import { ProductCard } from "@/components/catalog/product-card";
import {
  BreadcrumbJsonLd,
  ProductJsonLd,
} from "@/components/seo/JsonLd";
import { ProductMark } from "@/components/site/product-mark";
import { getProductBySlug, getProducts } from "@/lib/catalog";
import { buildPageMetadata } from "@/lib/metadata";
import { formatPrice } from "@/lib/utils";

type ProductPageProps = {
  params: Promise<{ slug: string }>;
};

export async function generateStaticParams() {
  const products = await getProducts();
  return products.map((product) => ({ slug: product.slug }));
}

export async function generateMetadata({ params }: ProductPageProps) {
  const { slug } = await params;
  const product = await getProductBySlug(slug);

  if (!product) {
    return buildPageMetadata({
      title: "Продукт не найден",
      path: `/product/${slug}`,
      noIndex: true,
    });
  }

  return buildPageMetadata({
    title: product.name,
    path: `/product/${slug}`,
    description: product.description,
  });
}

export default async function ProductPage({ params }: ProductPageProps) {
  const { slug } = await params;
  const product = await getProductBySlug(slug);
  const products = await getProducts();

  if (!product) {
    notFound();
  }

  const relatedProducts = products
    .filter((item) => item.slug !== product.slug)
    .slice(0, 3);
  const prices = product.plans.map((plan) => plan.price);

  return (
    <>
      <BreadcrumbJsonLd
        items={[
          { name: "Главная", href: "/" },
          { name: "Каталог", href: "/catalog" },
          { name: product.name, href: `/product/${product.slug}` },
        ]}
      />
      <ProductJsonLd
        name={product.name}
        slug={product.slug}
        description={product.description}
        lowPrice={Math.min(...prices)}
        highPrice={Math.max(...prices)}
      />

      <section className="section-shell py-16">
        <div className="grid gap-8 lg:grid-cols-[1.05fr_.95fr]">
          <div className="panel-highlight">
            <div className="flex items-start justify-between gap-4">
              <ProductMark
                slug={product.slug}
                label={product.name}
                className="h-20 w-20 rounded-[1.75rem]"
              />
              <div className="chip-strong">
                от {formatPrice(Math.min(...prices))} ₽
              </div>
            </div>

            <h1 className="hero-title mt-8 text-4xl md:text-5xl">
              {product.name}
            </h1>
            <p className="section-copy mt-5">{product.description}</p>

            <div className="mt-8 grid gap-3 sm:grid-cols-3">
              <div className="stat-card">
                <div className="text-sm text-slate-400">Тарифы</div>
                <div className="mt-2 font-display text-3xl text-white">
                  {product.plans.length}
                </div>
              </div>
              <div className="stat-card">
                <div className="text-sm text-slate-400">Категория</div>
                <div className="mt-2 font-display text-3xl text-white">
                  {product.category}
                </div>
              </div>
              <div className="stat-card">
                <div className="text-sm text-slate-400">Выдача</div>
                <div className="mt-2 font-display text-3xl text-white">
                  вручную
                </div>
              </div>
            </div>
          </div>

          <div className="panel">
            <span className="eyebrow">Доступные тарифы</span>
            <div className="mt-6 space-y-4">
              {product.plans.map((plan) => (
                <div
                  key={plan.id}
                  className="rounded-[1.5rem] border border-white/10 bg-white/[0.04] p-5"
                >
                  <div className="flex items-start justify-between gap-4">
                    <div>
                      <div className="font-display text-2xl text-white">
                        {plan.name}
                      </div>
                      <div className="mt-2 text-sm text-slate-400">
                        Подойдет для быстрых сервисных задач и коротких рабочих
                        окон.
                      </div>
                    </div>
                    {plan.isPopular ? <span className="chip-strong">Хит</span> : null}
                  </div>

                  <div className="mt-4 flex items-end justify-between gap-4">
                    <div className="font-display text-3xl text-white">
                      {formatPrice(plan.price)} ₽
                    </div>
                    <Link
                      href={`/checkout/${product.slug}?plan=${plan.id}`}
                      className="cta-primary"
                    >
                      Выбрать тариф
                    </Link>
                  </div>
                </div>
              ))}
            </div>
          </div>
        </div>

        <div className="mt-10 grid gap-8 lg:grid-cols-[1.05fr_.95fr]">
          <article className="panel-muted">
            <h2 className="font-display text-3xl text-white">Что получает клиент</h2>
            <div className="mt-6 space-y-4 text-sm leading-7 text-slate-300">
              <p>{product.longDesc || product.description}</p>
              <p>
                После оформления заказа пользователю показываются сумма,
                реквизиты и номер заказа. Подтверждение оплаты и выдача доступа
                остаются за менеджером.
              </p>
            </div>
          </article>

          <article className="panel-muted">
            <h2 className="font-display text-3xl text-white">Готовность к продакшену</h2>
            <div className="mt-6 grid gap-3 text-sm text-slate-300">
              {[
                "Next.js App Router и типизированные страницы.",
                "SEO-метаданные, JSON-LD, sitemap и robots.",
                "Order tracking page и health-check endpoint.",
                "Dockerfile, CI workflow и .env.example.",
              ].map((item) => (
                <div
                  key={item}
                  className="rounded-[1.25rem] border border-white/10 bg-white/[0.04] px-4 py-3"
                >
                  {item}
                </div>
              ))}
            </div>
          </article>
        </div>

        {relatedProducts.length ? (
          <div className="mt-14">
            <div className="mb-6 flex items-end justify-between gap-4">
              <h2 className="section-title">Соседние продукты</h2>
              <Link href="/catalog" className="cta-secondary">
                В каталог
              </Link>
            </div>
            <div className="grid gap-6 lg:grid-cols-3">
              {relatedProducts.map((item) => (
                <ProductCard key={item.id} product={item} />
              ))}
            </div>
          </div>
        ) : null}
      </section>
    </>
  );
}
