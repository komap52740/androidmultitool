"use client";

import { startTransition, useDeferredValue, useState } from "react";

import { ProductCard } from "@/components/catalog/product-card";
import { ProductView } from "@/lib/types";

type SerializableProduct = Omit<ProductView, "updatedAt"> & {
  updatedAt: string;
};

type CatalogExplorerProps = {
  initialQuery: string;
  products: SerializableProduct[];
};

export function CatalogExplorer({
  initialQuery,
  products,
}: CatalogExplorerProps) {
  const [query, setQuery] = useState(initialQuery);
  const deferredQuery = useDeferredValue(query.trim().toLowerCase());

  const filteredProducts = products.filter((product) => {
    if (!deferredQuery) {
      return true;
    }

    const haystack = [
      product.name,
      product.description,
      product.category,
      ...product.plans.map((plan) => plan.name),
    ]
      .join(" ")
      .toLowerCase();

    return haystack.includes(deferredQuery);
  });

  return (
    <div className="space-y-8">
      <div className="panel-muted grid gap-6 lg:grid-cols-[1fr_auto] lg:items-end">
        <div className="space-y-3">
          <label htmlFor="catalog-search" className="field-label">
            Поиск по каталогу
          </label>
          <input
            id="catalog-search"
            value={query}
            onChange={(event) => {
              const nextValue = event.target.value;
              startTransition(() => setQuery(nextValue));
            }}
            placeholder="Например, Xiaomi, Samsung, FRP"
            className="field-input"
          />
          <p className="text-sm text-slate-400">
            Поиск идет по названиям, краткому описанию и тарифам.
          </p>
        </div>

        <div className="flex flex-col gap-3 text-left lg:text-right">
          <span className="text-sm uppercase tracking-[0.24em] text-cyan-200/80">
            Позиции
          </span>
          <strong className="font-display text-4xl text-white">
            {filteredProducts.length}
          </strong>
          <span className="text-sm text-slate-400">
            подходят под текущий запрос
          </span>
        </div>
      </div>

      {filteredProducts.length ? (
        <div className="grid gap-6 lg:grid-cols-2 xl:grid-cols-3">
          {filteredProducts.map((product, index) => (
            <div
              key={product.id}
              className="animate-float-in"
              style={{ animationDelay: `${index * 70}ms` }}
            >
              <ProductCard product={product} />
            </div>
          ))}
        </div>
      ) : (
        <div className="panel-muted text-center">
          <h2 className="font-display text-2xl text-white">
            Ничего не нашли
          </h2>
          <p className="mt-3 text-sm leading-7 text-slate-300">
            Попробуйте убрать часть запроса или введите бренд, например Xiaomi,
            Samsung или Chimera.
          </p>
        </div>
      )}
    </div>
  );
}
