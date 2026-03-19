const fallbackUrl = "https://androidmultitool.ru";

export const siteConfig = {
  name: "AMT Rental",
  domain: "androidmultitool.ru",
  baseUrl: process.env.NEXT_PUBLIC_APP_URL || fallbackUrl,
  description:
    "Аренда предзагруженных аккаунтов Android Multi Tool и других инструментов для ремонта смартфонов.",
  supportEmail:
    process.env.NEXT_PUBLIC_SUPPORT_EMAIL || "support@androidmultitool.ru",
  telegramUrl:
    process.env.NEXT_PUBLIC_TELEGRAM_URL || "https://t.me/amtrental_support",
  payment: {
    sbpPhone: process.env.NEXT_PUBLIC_SBP_PHONE || "+7 (999) 123-45-67",
    cardNumber:
      process.env.NEXT_PUBLIC_CARD_NUMBER || "4276 1234 5678 9012",
    cardHolder: process.env.NEXT_PUBLIC_CARD_HOLDER || "IGOR I.",
    bankName: process.env.NEXT_PUBLIC_BANK_NAME || "T-Bank",
    usdtAddress:
      process.env.NEXT_PUBLIC_USDT_ADDRESS || "TRxxxxxxxxxxxxxxxxxxxxxxxxxxxxx",
  },
  analytics: {
    yandexMetrikaId: process.env.NEXT_PUBLIC_YANDEX_METRIKA_ID || "",
    gaId: process.env.NEXT_PUBLIC_GA_ID || "",
  },
};

export function getSiteOrigin() {
  return new URL(siteConfig.baseUrl);
}
