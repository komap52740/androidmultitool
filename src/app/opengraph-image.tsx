import { ImageResponse } from "next/og";

export const runtime = "edge";
export const size = {
  width: 1200,
  height: 630,
};
export const contentType = "image/png";

export default function OpenGraphImage() {
  return new ImageResponse(
    (
      <div
        style={{
          display: "flex",
          height: "100%",
          width: "100%",
          padding: "56px",
          background:
            "radial-gradient(circle at top left, rgba(94,234,212,0.35), transparent 24%), radial-gradient(circle at bottom right, rgba(251,191,36,0.25), transparent 24%), #07111f",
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
            color: "#ccfbf1",
          }}
        >
          AMT Rental
        </div>

        <div style={{ display: "flex", flexDirection: "column", gap: 20 }}>
          <div style={{ fontSize: 74, fontWeight: 700, lineHeight: 1 }}>
            Аренда Android Multi Tool и сервисных аккаунтов
          </div>
          <div style={{ fontSize: 30, color: "#cbd5e1", maxWidth: 860 }}>
            Storefront на Next.js 15 с каталогом, checkout flow, SEO-маршрутами и
            готовностью к деплою.
          </div>
        </div>
      </div>
    ),
    size,
  );
}
