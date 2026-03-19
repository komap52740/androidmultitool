import Link from "next/link";

export default function NotFound() {
  return (
    <section className="section-shell py-20">
      <div className="panel-highlight mx-auto max-w-3xl text-center">
        <span className="eyebrow">404</span>
        <h1 className="hero-title mt-6 text-4xl md:text-5xl">
          Такой страницы нет
        </h1>
        <p className="section-copy mt-5">
          Проверьте адрес или вернитесь в каталог. SEO-маршруты и страницы
          продуктов уже настроены, так что основная навигация должна работать.
        </p>
        <div className="mt-8 flex flex-wrap justify-center gap-3">
          <Link href="/" className="cta-secondary">
            На главную
          </Link>
          <Link href="/catalog" className="cta-primary">
            В каталог
          </Link>
        </div>
      </div>
    </section>
  );
}
