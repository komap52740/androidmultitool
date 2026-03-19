import { ProductView } from "@/lib/types";

export const fallbackProducts: ProductView[] = [
  {
    id: "android-multi-tool",
    name: "Android Multi Tool",
    slug: "android-multi-tool",
    description:
      "Флагманский доступ для сервисных центров: прошивки, сбросы, FRP и восстановление устройств в одном аккаунте.",
    longDesc:
      "Подходит, когда нужен быстрый доступ к основным операциям без долгой подписки. После подтверждения оплаты данные для входа открываются на странице заказа и дублируются на почту.",
    icon: "AMT",
    category: "repair",
    isActive: true,
    sortOrder: 1,
    updatedAt: new Date("2026-03-18T08:00:00.000Z"),
    plans: [
      { id: "amt-1h", name: "1 час", hours: 1, price: 150, isPopular: false, isActive: true, sortOrder: 1 },
      { id: "amt-3h", name: "3 часа", hours: 3, price: 350, isPopular: false, isActive: true, sortOrder: 2 },
      { id: "amt-1d", name: "1 день", hours: 24, price: 800, isPopular: true, isActive: true, sortOrder: 3 },
      { id: "amt-3d", name: "3 дня", hours: 72, price: 1800, isPopular: false, isActive: true, sortOrder: 4 },
      { id: "amt-7d", name: "7 дней", hours: 168, price: 3900, isPopular: false, isActive: true, sortOrder: 5 },
    ],
  },
  {
    id: "unlock-frp",
    name: "UnlockFRP",
    slug: "unlock-frp",
    description:
      "Быстрый доступ к инструменту для обхода FRP и сопутствующих операций по актуальным брендам.",
    longDesc:
      "Хороший выбор для разовых заявок и коротких окон работы. Сразу видны тарифы, а получение доступа не требует долгой подписки.",
    icon: "FRP",
    category: "unlock",
    isActive: true,
    sortOrder: 2,
    updatedAt: new Date("2026-03-18T08:00:00.000Z"),
    plans: [
      { id: "frp-1h", name: "1 час", hours: 1, price: 200, isPopular: false, isActive: true, sortOrder: 1 },
      { id: "frp-1d", name: "1 день", hours: 24, price: 900, isPopular: true, isActive: true, sortOrder: 2 },
      { id: "frp-7d", name: "7 дней", hours: 168, price: 3100, isPopular: false, isActive: true, sortOrder: 3 },
    ],
  },
  {
    id: "chimera-tool",
    name: "Chimera Tool",
    slug: "chimera-tool",
    description:
      "Аренда аккаунта Chimera Tool для задач по Samsung, Xiaomi, Huawei и другим брендам.",
    longDesc:
      "Когда нужен брендовый набор операций без отдельной месячной лицензии, Chimera закрывает типовые кейсы сервисных мастерских.",
    icon: "CHI",
    category: "unlock",
    isActive: true,
    sortOrder: 3,
    updatedAt: new Date("2026-03-18T08:00:00.000Z"),
    plans: [
      { id: "chimera-3h", name: "3 часа", hours: 3, price: 450, isPopular: false, isActive: true, sortOrder: 1 },
      { id: "chimera-1d", name: "1 день", hours: 24, price: 1100, isPopular: true, isActive: true, sortOrder: 2 },
      { id: "chimera-3d", name: "3 дня", hours: 72, price: 2500, isPopular: false, isActive: true, sortOrder: 3 },
    ],
  },
  {
    id: "unlock-tool",
    name: "UnlockTool",
    slug: "unlock-tool",
    description:
      "Подписка по времени для популярных операций с Xiaomi, Samsung, OPPO, Vivo и Huawei.",
    longDesc:
      "Подходит мастерским, которым нужен плотный рабочий слот без переплаты за длинную лицензию. В каталоге сразу видны сроки и итоговая сумма.",
    icon: "ULT",
    category: "repair",
    isActive: true,
    sortOrder: 4,
    updatedAt: new Date("2026-03-18T08:00:00.000Z"),
    plans: [
      { id: "unlock-1h", name: "1 час", hours: 1, price: 220, isPopular: false, isActive: true, sortOrder: 1 },
      { id: "unlock-6h", name: "6 часов", hours: 6, price: 790, isPopular: true, isActive: true, sortOrder: 2 },
      { id: "unlock-1d", name: "1 день", hours: 24, price: 1400, isPopular: false, isActive: true, sortOrder: 3 },
      { id: "unlock-7d", name: "7 дней", hours: 168, price: 4600, isPopular: false, isActive: true, sortOrder: 4 },
    ],
  },
];
