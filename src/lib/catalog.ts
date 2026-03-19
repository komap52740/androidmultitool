import { cache } from "react";

import { fallbackProducts } from "@/lib/mock-data";
import { getPrismaClient } from "@/lib/prisma";
import { ProductView } from "@/lib/types";

function normalizeProducts(
  products: Array<{
    id: string;
    name: string;
    slug: string;
    description: string;
    longDesc: string | null;
    icon: string | null;
    category: string;
    isActive: boolean;
    sortOrder: number;
    updatedAt: Date;
    plans: Array<{
      id: string;
      name: string;
      hours: number;
      price: number;
      isPopular: boolean;
      isActive: boolean;
      sortOrder: number;
    }>;
  }>,
): ProductView[] {
  return products.map((product) => ({
    ...product,
    plans: product.plans
      .filter((plan) => plan.isActive)
      .sort((a, b) => a.sortOrder - b.sortOrder || a.price - b.price),
  }));
}

export const getProducts = cache(async () => {
  const prisma = getPrismaClient();

  if (!prisma) {
    return fallbackProducts;
  }

  try {
    const products = await prisma.product.findMany({
      where: { isActive: true },
      include: {
        plans: {
          where: { isActive: true },
          orderBy: [{ sortOrder: "asc" }, { price: "asc" }],
        },
      },
      orderBy: [{ sortOrder: "asc" }, { createdAt: "asc" }],
    });

    if (!products.length) {
      return fallbackProducts;
    }

    return normalizeProducts(products);
  } catch {
    return fallbackProducts;
  }
});

export async function getProductBySlug(slug: string) {
  const products = await getProducts();
  return products.find((product) => product.slug === slug) ?? null;
}

export async function getFeaturedProducts() {
  const products = await getProducts();
  return products.slice(0, 3);
}

export function getLowestPrice(products: ProductView[]) {
  const prices = products.flatMap((product) => product.plans.map((plan) => plan.price));
  return prices.length ? Math.min(...prices) : 0;
}
