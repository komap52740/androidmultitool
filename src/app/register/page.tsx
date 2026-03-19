import { PageStub } from "@/components/site/page-stub";
import { buildPageMetadata } from "@/lib/metadata";

export const metadata = buildPageMetadata({
  title: "Регистрация",
  path: "/register",
  noIndex: true,
});

export default function RegisterPage() {
  return (
    <PageStub
      title="Регистрация"
      description="Страница сохранена как маршрут для будущего расширения. Продакшен-базис сейчас сосредоточен на storefront, checkout и деплой-инфраструктуре."
    />
  );
}
