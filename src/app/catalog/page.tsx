import { CatalogExplorer } from "@/components/catalog/catalog-explorer";
import { BreadcrumbJsonLd } from "@/components/seo/JsonLd";
import { getProducts } from "@/lib/catalog";
import { buildPageMetadata } from "@/lib/metadata";

export const metadata = buildPageMetadata({
  title: "Каталог сервисных программ",
  path: "/catalog",
  description:
    "Каталог аренды Android Multi Tool, UnlockFRP, Chimera Tool и UnlockTool с короткими и длинными тарифами.",
});

type CatalogPageProps = {
  searchParams: Promise<{ q?: string }>;
};

export default async function CatalogPage({
  searchParams,
}: CatalogPageProps) {
  const { q = "" } = await searchParams;
  const products = await getProducts();

  return (
    <>
      <BreadcrumbJsonLd
        items={[
          { name: "Главная", href: "/" },
          { name: "Каталог", href: "/catalog" },
        ]}
      />

      <section className="section-shell py-16">
        <div className="mb-10 max-w-3xl space-y-5">
          <span className="eyebrow">Каталог</span>
          <h1 className="section-title">Программы и аккаунты в аренду</h1>
          <p className="section-copy">
            Страница готова для индексации и продаж: есть быстрый поиск,
            технические метаданные и понятный переход в checkout.
          </p>
        </div>

        <CatalogExplorer
          initialQuery={q}
          products={products.map((product) => ({
            ...product,
            updatedAt: product.updatedAt.toISOString(),
          }))}
        />
      </section>
    </>
  );
}
