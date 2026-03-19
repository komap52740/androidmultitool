import { PageStub } from "@/components/site/page-stub";
import { buildPageMetadata } from "@/lib/metadata";

export const metadata = buildPageMetadata({
  title: "Вход",
  path: "/login",
  noIndex: true,
});

export default function LoginPage() {
  return (
    <PageStub
      title="Вход в аккаунт"
      description="Страница оставлена как точка расширения под будущий auth flow. В рамках этой итерации мы не трогали безопасность и не встраивали авторизацию."
    />
  );
}
