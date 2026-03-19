import { PageStub } from "@/components/site/page-stub";
import { buildPageMetadata } from "@/lib/metadata";

export const metadata = buildPageMetadata({
  title: "Личный кабинет",
  path: "/account",
  noIndex: true,
});

export default function AccountPage() {
  return (
    <PageStub
      title="Личный кабинет"
      description="Маршрут готов под последующую интеграцию авторизации и клиентского кабинета. В этой итерации он оставлен без security-изменений."
    />
  );
}
