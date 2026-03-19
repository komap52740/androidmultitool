import { PageStub } from "@/components/site/page-stub";
import { buildPageMetadata } from "@/lib/metadata";

export const metadata = buildPageMetadata({
  title: "Админ-панель",
  path: "/admin",
  noIndex: true,
});

export default function AdminPage() {
  return (
    <PageStub
      title="Админ-панель"
      description="Публичный маршрут-заглушка оставлен как точка входа для будущего backoffice. Безопасность и RBAC в этой итерации сознательно не поднимались."
    />
  );
}
