import type { MetadataRoute } from "next";

export default function manifest(): MetadataRoute.Manifest {
  return {
    name: "AMT Rental",
    short_name: "AMT Rental",
    description:
      "Аренда сервисных аккаунтов Android Multi Tool и других инструментов.",
    start_url: "/",
    display: "standalone",
    background_color: "#07111f",
    theme_color: "#5eead4",
    icons: [
      {
        src: "/icon.svg",
        sizes: "256x256",
        type: "image/svg+xml",
      },
    ],
  };
}
