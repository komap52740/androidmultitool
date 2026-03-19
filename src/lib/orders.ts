import { z } from "zod";

import { getPrismaClient } from "@/lib/prisma";
import { OrderView, ProductView } from "@/lib/types";

export const createOrderSchema = z.object({
  productId: z.string().min(1),
  planId: z.string().min(1),
  email: z.string().email("Укажите корректный email"),
  telegram: z.string().min(2, "Укажите Telegram для связи"),
  comment: z.string().max(500).optional().or(z.literal("")),
});

function mapOrder(
  order: {
    id: string;
    orderNumber: string;
    email: string;
    telegram: string;
    comment: string | null;
    status: string;
    totalPrice: number;
    paidAt: Date | null;
    createdAt: Date;
    product: ProductView;
    plan: ProductView["plans"][number];
  },
): OrderView {
  return {
    id: order.id,
    orderNumber: order.orderNumber,
    email: order.email,
    telegram: order.telegram,
    comment: order.comment,
    status: order.status,
    totalPrice: order.totalPrice,
    paidAt: order.paidAt,
    createdAt: order.createdAt,
    product: order.product,
    plan: order.plan,
  };
}

function createOrderNumber() {
  const random = Math.random().toString(36).slice(2, 8).toUpperCase();
  return `AMT-${random}`;
}

export async function createOrder(input: z.infer<typeof createOrderSchema>) {
  const prisma = getPrismaClient();

  if (!prisma) {
    throw new Error("Database is not configured");
  }

  const product = await prisma.product.findUnique({
    where: { id: input.productId },
    include: {
      plans: true,
    },
  });

  if (!product) {
    throw new Error("Product not found");
  }

  const plan = product.plans.find((item) => item.id === input.planId);

  if (!plan) {
    throw new Error("Plan not found");
  }

  const order = await prisma.order.create({
    data: {
      orderNumber: createOrderNumber(),
      email: input.email,
      telegram: input.telegram,
      comment: input.comment || null,
      productId: product.id,
      planId: plan.id,
      totalPrice: plan.price,
    },
    include: {
      product: {
        include: {
          plans: {
            where: { isActive: true },
            orderBy: [{ sortOrder: "asc" }, { price: "asc" }],
          },
        },
      },
      plan: true,
    },
  });

  return mapOrder(order as never);
}

export async function getOrderByNumber(orderNumber: string) {
  const prisma = getPrismaClient();

  if (!prisma) {
    return null;
  }

  const order = await prisma.order.findUnique({
    where: { orderNumber },
    include: {
      product: {
        include: {
          plans: {
            where: { isActive: true },
            orderBy: [{ sortOrder: "asc" }, { price: "asc" }],
          },
        },
      },
      plan: true,
    },
  });

  if (!order) {
    return null;
  }

  return mapOrder(order as never);
}

export const orderStatusLabels: Record<string, string> = {
  PENDING: "Ожидает оплаты",
  PAID: "Оплачен",
  CONFIRMED: "Подтвержден",
  ACCESS_GRANTED: "Доступ выдан",
  CANCELLED: "Отменен",
  EXPIRED: "Истек",
};
