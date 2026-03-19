import Link from "next/link";

import { siteConfig } from "@/lib/site-config";

const footerLinks = [
  { href: "/", label: "Главная" },
  { href: "/catalog", label: "Каталог" },
  { href: "/login", label: "Вход" },
  { href: "/register", label: "Регистрация" },
];

export function SiteFooter() {
  return (
    <footer className="border-t border-white/10 py-12">
      <div className="section-shell grid gap-8 lg:grid-cols-[1.1fr_.9fr]">
        <div className="space-y-4">
          <p className="font-display text-2xl text-white">AMT Rental</p>
          <p className="max-w-2xl text-sm leading-7 text-slate-300">
            Продакшен-базис для аренды сервисных аккаунтов: каталог, SEO,
            checkout flow, health-check и готовность к деплою.
          </p>
        </div>

        <div className="grid gap-8 sm:grid-cols-2">
          <div className="space-y-3">
            <p className="text-xs uppercase tracking-[0.24em] text-cyan-200/80">
              Навигация
            </p>
            <div className="flex flex-col gap-2 text-sm text-slate-300">
              {footerLinks.map((item) => (
                <Link key={item.href} href={item.href} className="hover:text-white">
                  {item.label}
                </Link>
              ))}
            </div>
          </div>

          <div className="space-y-3">
            <p className="text-xs uppercase tracking-[0.24em] text-cyan-200/80">
              Поддержка
            </p>
            <a
              href={siteConfig.telegramUrl}
              target="_blank"
              rel="noreferrer"
              className="block text-sm text-slate-300 hover:text-white"
            >
              Telegram
            </a>
            <a
              href={`mailto:${siteConfig.supportEmail}`}
              className="block text-sm text-slate-300 hover:text-white"
            >
              {siteConfig.supportEmail}
            </a>
          </div>
        </div>
      </div>
    </footer>
  );
}
