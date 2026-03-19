import { ImageResponse } from "next/og";

import { getProductBySlug } from "@/lib/catalog";
export const size = {
  width: 1200,
  height: 630,
};
export const contentType = "image/png";

type ProductOgProps = {
  params: Promise<{ slug: string }>;
};

export default async function ProductOpenGraphImage({ params }: ProductOgProps) {
  const { slug } = await params;
  const product = await getProductBySlug(slug);

  return new ImageResponse(
    (
      <div
        style={{
          display: "flex",
          height: "100%",
          width: "100%",
          padding: "56px",
          background:
            "radial-gradient(circle at 15% 10%, rgba(94,234,212,0.3), transparent 22%), radial-gradient(circle at 80% 0%, rgba(251,191,36,0.22), transparent 22%), #07111f",
          color: "white",
          flexDirection: "column",
          justifyContent: "space-between",
        }}
      >
        <div
          style={{
            display: "inline-flex",
            padding: "12px 18px",
            border: "1px solid rgba(255,255,255,0.15)",
            borderRadius: "9999px",
            fontSize: 22,
            letterSpacing: "0.28em",
            textTransform: "uppercase",
            color: "#fde68a",
          }}
        >
          {product?.category || "service access"}
        </div>

        <div style={{ display: "flex", flexDirection: "column", gap: 18 }}>
          <div style={{ fontSize: 76, fontWeight: 700, lineHeight: 1 }}>
            {product?.name || "AMT Rental"}
          </div>
          <div style={{ fontSize: 28, color: "#cbd5e1", maxWidth: 860 }}>
            {product?.description ||
              "Аренда сервисных аккаунтов с checkout flow и выдачей доступа после подтверждения оплаты."}
          </div>
        </div>
      </div>
    ),
    size,
  );
}
