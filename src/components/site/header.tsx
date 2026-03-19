import Link from "next/link";

const navItems = [
  { href: "/", label: "Главная" },
  { href: "/catalog", label: "Каталог" },
  { href: "/checkout/android-multi-tool", label: "Заказать" },
  { href: "/order/AMT-DEMO", label: "Статус заказа" },
];

export function SiteHeader() {
  return (
    <header className="sticky top-0 z-40 border-b border-white/10 bg-slate-950/75 backdrop-blur-xl">
      <div className="section-shell flex h-20 items-center justify-between gap-6">
        <Link href="/" className="flex items-center gap-3">
          <div className="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-cyan-300 to-amber-200 text-sm font-bold text-slate-950">
            AMT
          </div>
          <div>
            <div className="font-display text-lg font-semibold text-white">
              AMT Rental
            </div>
            <div className="text-xs uppercase tracking-[0.24em] text-slate-400">
              androidmultitool.ru
            </div>
          </div>
        </Link>

        <nav className="hidden items-center gap-6 text-sm text-slate-300 md:flex">
          {navItems.map((item) => (
            <Link
              key={item.href}
              href={item.href}
              className="transition hover:text-white"
            >
              {item.label}
            </Link>
          ))}
        </nav>

        <Link href="/catalog" className="cta-primary hidden md:inline-flex">
          Открыть каталог
        </Link>
      </div>
    </header>
  );
}
