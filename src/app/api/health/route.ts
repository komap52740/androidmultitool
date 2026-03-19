import { NextResponse } from "next/server";

import { checkDatabaseConnection } from "@/lib/prisma";

export async function GET() {
  const database = await checkDatabaseConnection();
  const ok = database.state === "connected" || database.state === "unconfigured";

  return NextResponse.json(
    {
      status: ok ? "ok" : "error",
      timestamp: new Date().toISOString(),
      database,
    },
    { status: ok ? 200 : 503 },
  );
}
