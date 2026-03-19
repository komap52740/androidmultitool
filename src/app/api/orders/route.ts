import { NextResponse } from "next/server";

import { createOrder, createOrderSchema } from "@/lib/orders";
import { isDatabaseConfigured } from "@/lib/prisma";
import { getSiteOrigin } from "@/lib/site-config";

export async function POST(request: Request) {
  const formData = await request.formData();
  const productSlug = String(formData.get("productSlug") || "");
  const siteOrigin = getSiteOrigin();
  const fallbackUrl = new URL(productSlug ? `/checkout/${productSlug}` : "/catalog", siteOrigin);

  if (!isDatabaseConfigured) {
    fallbackUrl.searchParams.set("error", "storage-disabled");
    return NextResponse.redirect(fallbackUrl, { status: 303 });
  }

  const parsed = createOrderSchema.safeParse({
    productId: String(formData.get("productId") || ""),
    planId: String(formData.get("planId") || ""),
    email: String(formData.get("email") || ""),
    telegram: String(formData.get("telegram") || ""),
    comment: String(formData.get("comment") || ""),
  });

  if (!parsed.success) {
    fallbackUrl.searchParams.set("error", "invalid-form");
    return NextResponse.redirect(fallbackUrl, { status: 303 });
  }

  try {
    const order = await createOrder(parsed.data);
    return NextResponse.redirect(new URL(`/order/${order.orderNumber}`, siteOrigin), {
      status: 303,
    });
  } catch (error) {
    fallbackUrl.searchParams.set(
      "error",
      error instanceof Error && /not found/i.test(error.message)
        ? "product-not-found"
        : "unknown",
    );
    return NextResponse.redirect(fallbackUrl, { status: 303 });
  }
}
