import Link from "next/link";

type PageStubProps = {
  title: string;
  description: string;
};

export function PageStub({ title, description }: PageStubProps) {
  return (
    <section className="section-shell py-16">
      <div className="panel-highlight mx-auto max-w-3xl text-center">
        <span className="eyebrow">Сервисный раздел</span>
        <h1 className="hero-title mt-6 text-4xl md:text-5xl">{title}</h1>
        <p className="section-copy mx-auto mt-5 max-w-2xl">{description}</p>
        <div className="mt-8 flex flex-wrap justify-center gap-3">
          <Link href="/catalog" className="cta-primary">
            Перейти в каталог
          </Link>
          <Link href="/" className="cta-secondary">
            На главную
          </Link>
        </div>
      </div>
    </section>
  );
}
