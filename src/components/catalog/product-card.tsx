import Link from "next/link";

import { ProductMark } from "@/components/site/product-mark";
import { ProductView } from "@/lib/types";
import { formatPrice } from "@/lib/utils";

type ProductCardProduct = Pick<
  ProductView,
  "id" | "name" | "slug" | "description" | "plans"
>;

type ProductCardProps = {
  product: ProductCardProduct;
};

export function ProductCard({ product }: ProductCardProps) {
  const lowestPrice = Math.min(...product.plans.map((plan) => plan.price));
  const previewPlans = product.plans.slice(0, 3);

  return (
    <article className="panel group h-full">
      <div className="flex h-full flex-col gap-6">
        <div className="flex items-start justify-between gap-4">
          <ProductMark slug={product.slug} label={product.name} />
          <div className="chip-strong">от {formatPrice(lowestPrice)} ₽</div>
        </div>

        <div className="space-y-3">
          <h3 className="font-display text-2xl font-semibold text-white">
            {product.name}
          </h3>
          <p className="text-sm leading-7 text-slate-300">{product.description}</p>
        </div>

        <div className="flex flex-wrap gap-2">
          {previewPlans.map((plan) => (
            <span key={plan.id} className="chip">
              {plan.name}
            </span>
          ))}
        </div>

        <div className="mt-auto grid gap-3 sm:grid-cols-2">
          <Link href={`/product/${product.slug}`} className="cta-secondary text-center">
            Подробнее
          </Link>
          <Link href={`/checkout/${product.slug}`} className="cta-primary text-center">
            Оформить
          </Link>
        </div>
      </div>
    </article>
  );
}
