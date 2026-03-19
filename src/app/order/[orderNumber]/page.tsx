import Link from "next/link";
import { notFound } from "next/navigation";

import { buildPageMetadata } from "@/lib/metadata";
import { getOrderByNumber, orderStatusLabels } from "@/lib/orders";
import { isDatabaseConfigured } from "@/lib/prisma";
import { siteConfig } from "@/lib/site-config";
import { formatDateTime, formatPrice } from "@/lib/utils";

type OrderPageProps = {
  params: Promise<{ orderNumber: string }>;
};

export async function generateMetadata({ params }: OrderPageProps) {
  const { orderNumber } = await params;

  return buildPageMetadata({
    title: `Заказ ${orderNumber}`,
    path: `/order/${orderNumber}`,
    noIndex: true,
  });
}

export default async function OrderPage({ params }: OrderPageProps) {
  const { orderNumber } = await params;

  if (orderNumber === "AMT-DEMO") {
    return (
      <section className="section-shell py-16">
        <div className="panel-highlight mx-auto max-w-4xl">
          <span className="eyebrow">Демо страница</span>
          <h1 className="hero-title mt-6 text-4xl md:text-5xl">Статус заказа</h1>
          <p className="section-copy mt-5 max-w-2xl">
            Реальные заказы появятся здесь после настройки базы данных. В
            текущей поставке страница уже готова к продакшен-потоку и SEO не
            индексирует ее благодаря noindex.
          </p>
          <div className="mt-8 flex flex-wrap gap-3">
            <Link href="/checkout/android-multi-tool" className="cta-primary">
              Открыть checkout
            </Link>
            <Link href="/api/health" className="cta-secondary">
              Проверить health
            </Link>
          </div>
        </div>
      </section>
    );
  }

  if (!isDatabaseConfigured) {
    return (
      <section className="section-shell py-16">
        <div className="panel-muted mx-auto max-w-3xl text-center">
          <h1 className="section-title">Страница заказа недоступна</h1>
          <p className="section-copy mt-4">
            В этой среде база данных не настроена, поэтому реальные заказы пока
            не загружаются.
          </p>
        </div>
      </section>
    );
  }

  const order = await getOrderByNumber(orderNumber);

  if (!order) {
    notFound();
  }

  return (
    <section className="section-shell py-16">
      <div className="grid gap-8 lg:grid-cols-[1fr_.95fr]">
        <div className="space-y-6">
          <div className="panel-highlight">
            <span className="eyebrow">Заказ {order.orderNumber}</span>
            <h1 className="hero-title mt-6 text-4xl md:text-5xl">
              {order.product.name}
            </h1>
            <p className="section-copy mt-5">
              Статус: {orderStatusLabels[order.status] || order.status}. Как
              только оплата будет подтверждена, можно перевести заказ в следующий
              этап без изменений в публичном интерфейсе.
            </p>
          </div>

          <div className="panel">
            <h2 className="font-display text-3xl text-white">Сводка</h2>
            <div className="mt-6">
              <div className="summary-row">
                <span className="text-slate-400">Email</span>
                <span>{order.email}</span>
              </div>
              <div className="summary-row">
                <span className="text-slate-400">Telegram</span>
                <span>{order.telegram}</span>
              </div>
              <div className="summary-row">
                <span className="text-slate-400">Тариф</span>
                <span>{order.plan.name}</span>
              </div>
              <div className="summary-row">
                <span className="text-slate-400">Сумма</span>
                <span>{formatPrice(order.totalPrice)} ₽</span>
              </div>
              <div className="summary-row border-b-0">
                <span className="text-slate-400">Создан</span>
                <span>{formatDateTime(order.createdAt)}</span>
              </div>
            </div>
          </div>
        </div>

        <div className="space-y-6">
          <div className="panel-muted">
            <h2 className="font-display text-3xl text-white">Реквизиты</h2>
            <div className="mt-6 space-y-4 text-sm leading-7 text-slate-300">
              <p>СБП: {siteConfig.payment.sbpPhone}</p>
              <p>Карта: {siteConfig.payment.cardNumber}</p>
              <p>Получатель: {siteConfig.payment.cardHolder}</p>
              <p>Банк: {siteConfig.payment.bankName}</p>
              <p>USDT: {siteConfig.payment.usdtAddress}</p>
            </div>
          </div>

          <div className="panel-muted">
            <h2 className="font-display text-3xl text-white">Подтверждение оплаты</h2>
            <p className="mt-4 text-sm leading-7 text-slate-300">
              В этой поставке подтверждение оплаты остается ручным. Для
              продакшена страница уже подготовлена: статусы, сумма, заказ и
              контактные данные собраны в одном месте.
            </p>
            <a
              href={siteConfig.telegramUrl}
              target="_blank"
              rel="noreferrer"
              className="cta-primary mt-6"
            >
              Написать в Telegram
            </a>
          </div>
        </div>
      </div>
    </section>
  );
}
