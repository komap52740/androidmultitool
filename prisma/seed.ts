import { PrismaClient, Role } from "@prisma/client";
import bcrypt from "bcryptjs";

const prisma = new PrismaClient();

async function main() {
  const adminPassword = await bcrypt.hash("admin123", 10);
  const userPassword = await bcrypt.hash("user123", 10);

  await prisma.user.upsert({
    where: { email: "admin@androidmultitool.ru" },
    update: {},
    create: {
      email: "admin@androidmultitool.ru",
      name: "AMT Admin",
      role: Role.ADMIN,
      password: adminPassword,
    },
  });

  await prisma.user.upsert({
    where: { email: "test@example.com" },
    update: {},
    create: {
      email: "test@example.com",
      name: "Test User",
      role: Role.USER,
      password: userPassword,
    },
  });

  const products = [
    {
      name: "Android Multi Tool",
      slug: "android-multi-tool",
      description:
        "Флагманский доступ для сервисных центров: прошивки, FRP, восстановление и обслуживание устройств.",
      longDesc:
        "Быстрая аренда аккаунта для рабочих задач сервисных центров и мастерских. Доступ выдается после подтверждения оплаты.",
      icon: "AMT",
      category: "repair",
      sortOrder: 1,
      plans: [
        { name: "1 час", hours: 1, price: 150, isPopular: false, sortOrder: 1 },
        { name: "3 часа", hours: 3, price: 350, isPopular: false, sortOrder: 2 },
        { name: "1 день", hours: 24, price: 800, isPopular: true, sortOrder: 3 },
        { name: "3 дня", hours: 72, price: 1800, isPopular: false, sortOrder: 4 },
      ],
    },
    {
      name: "UnlockFRP",
      slug: "unlock-frp",
      description:
        "Инструмент для FRP-задач с поминутно-практичным доступом для мастерских.",
      longDesc:
        "Тарифы рассчитаны под короткие рабочие окна. Подходит для единичных заявок и быстрых операций.",
      icon: "FRP",
      category: "unlock",
      sortOrder: 2,
      plans: [
        { name: "1 час", hours: 1, price: 200, isPopular: false, sortOrder: 1 },
        { name: "1 день", hours: 24, price: 900, isPopular: true, sortOrder: 2 },
        { name: "7 дней", hours: 168, price: 3100, isPopular: false, sortOrder: 3 },
      ],
    },
    {
      name: "Chimera Tool",
      slug: "chimera-tool",
      description:
        "Гибкая аренда для задач по Samsung, Xiaomi, Huawei и другим брендам.",
      longDesc:
        "Удобный вариант, когда нужна широкая поддержка устройств, но без постоянной лицензии.",
      icon: "CHI",
      category: "unlock",
      sortOrder: 3,
      plans: [
        { name: "3 часа", hours: 3, price: 450, isPopular: false, sortOrder: 1 },
        { name: "1 день", hours: 24, price: 1100, isPopular: true, sortOrder: 2 },
        { name: "3 дня", hours: 72, price: 2500, isPopular: false, sortOrder: 3 },
      ],
    },
    {
      name: "UnlockTool",
      slug: "unlock-tool",
      description:
        "Популярный доступ для Xiaomi, Samsung, OPPO, Vivo и Huawei на нужный срок.",
      longDesc:
        "Практичный выбор для сервисов, которым нужен плотный рабочий слот без лишней подписки.",
      icon: "ULT",
      category: "repair",
      sortOrder: 4,
      plans: [
        { name: "1 час", hours: 1, price: 220, isPopular: false, sortOrder: 1 },
        { name: "6 часов", hours: 6, price: 790, isPopular: true, sortOrder: 2 },
        { name: "1 день", hours: 24, price: 1400, isPopular: false, sortOrder: 3 },
      ],
    },
  ];

  for (const product of products) {
    await prisma.product.upsert({
      where: { slug: product.slug },
      update: {
        name: product.name,
        description: product.description,
        longDesc: product.longDesc,
        icon: product.icon,
        category: product.category,
        sortOrder: product.sortOrder,
      },
      create: {
        name: product.name,
        slug: product.slug,
        description: product.description,
        longDesc: product.longDesc,
        icon: product.icon,
        category: product.category,
        sortOrder: product.sortOrder,
      },
    });

    const storedProduct = await prisma.product.findUniqueOrThrow({
      where: { slug: product.slug },
    });

    await prisma.plan.deleteMany({
      where: { productId: storedProduct.id },
    });

    await prisma.plan.createMany({
      data: product.plans.map((plan) => ({
        productId: storedProduct.id,
        ...plan,
        isActive: true,
      })),
    });
  }
}

main()
  .catch((error) => {
    console.error(error);
    process.exit(1);
  })
  .finally(async () => {
    await prisma.$disconnect();
  });
