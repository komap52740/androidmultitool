import { siteConfig } from "@/lib/site-config";

const faqs = [
  {
    question: "Как получить доступ к Android Multi Tool?",
    answer:
      "Выберите тариф, оформите заказ, оплатите по реквизитам и дождитесь подтверждения. Данные для входа появятся на странице заказа и придут на почту.",
  },
  {
    question: "Какие способы оплаты доступны?",
    answer:
      "Оплата принимается через СБП, перевод на карту и USDT. Онлайн-эквайринг в эту поставку не включен.",
  },
  {
    question: "Можно ли взять доступ только на несколько часов?",
    answer:
      "Да, для части инструментов доступны почасовые и короткие суточные тарифы.",
  },
];

function renderSchema(schema: object) {
  return (
    <script
      type="application/ld+json"
      dangerouslySetInnerHTML={{ __html: JSON.stringify(schema) }}
    />
  );
}

export function OrganizationJsonLd() {
  return renderSchema({
    "@context": "https://schema.org",
    "@type": "Organization",
    name: siteConfig.name,
    alternateName: siteConfig.domain,
    url: siteConfig.baseUrl,
    email: siteConfig.supportEmail,
    sameAs: [siteConfig.telegramUrl],
  });
}

export function WebsiteJsonLd() {
  return renderSchema({
    "@context": "https://schema.org",
    "@type": "WebSite",
    name: siteConfig.name,
    url: siteConfig.baseUrl,
    inLanguage: "ru",
    potentialAction: {
      "@type": "SearchAction",
      target: {
        "@type": "EntryPoint",
        urlTemplate: `${siteConfig.baseUrl}/catalog?q={search_term_string}`,
      },
      "query-input": "required name=search_term_string",
    },
  });
}

export function ServiceJsonLd() {
  return renderSchema({
    "@context": "https://schema.org",
    "@type": "Service",
    name: "Аренда сервисных аккаунтов Android Multi Tool",
    provider: {
      "@type": "Organization",
      name: siteConfig.name,
      url: siteConfig.baseUrl,
    },
    serviceType: "Software Rental",
    areaServed: {
      "@type": "Country",
      name: "RU",
    },
  });
}

export function ProductJsonLd({
  name,
  slug,
  description,
  lowPrice,
  highPrice,
}: {
  name: string;
  slug: string;
  description: string;
  lowPrice: number;
  highPrice: number;
}) {
  return renderSchema({
    "@context": "https://schema.org",
    "@type": "SoftwareApplication",
    name,
    description,
    url: `${siteConfig.baseUrl}/product/${slug}`,
    applicationCategory: "UtilitiesApplication",
    operatingSystem: "Windows",
    offers: {
      "@type": "AggregateOffer",
      priceCurrency: "RUB",
      lowPrice,
      highPrice,
      seller: {
        "@type": "Organization",
        name: siteConfig.name,
      },
    },
  });
}

export function BreadcrumbJsonLd({
  items,
}: {
  items: Array<{ name: string; href: string }>;
}) {
  return renderSchema({
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    itemListElement: items.map((item, index) => ({
      "@type": "ListItem",
      position: index + 1,
      name: item.name,
      item: `${siteConfig.baseUrl}${item.href}`,
    })),
  });
}

export function FaqJsonLd() {
  return renderSchema({
    "@context": "https://schema.org",
    "@type": "FAQPage",
    mainEntity: faqs.map((faq) => ({
      "@type": "Question",
      name: faq.question,
      acceptedAnswer: {
        "@type": "Answer",
        text: faq.answer,
      },
    })),
  });
}
