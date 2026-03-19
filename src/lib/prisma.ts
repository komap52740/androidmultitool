import { PrismaClient } from "@prisma/client";

declare global {
  // eslint-disable-next-line no-var
  var __amtPrisma__: PrismaClient | undefined;
}

export const isDatabaseConfigured = Boolean(process.env.DATABASE_URL);

export function getPrismaClient() {
  if (!isDatabaseConfigured) {
    return null;
  }

  if (!globalThis.__amtPrisma__) {
    globalThis.__amtPrisma__ = new PrismaClient({
      log: process.env.NODE_ENV === "development" ? ["error", "warn"] : ["error"],
    });
  }

  return globalThis.__amtPrisma__;
}

export async function checkDatabaseConnection() {
  const prisma = getPrismaClient();

  if (!prisma) {
    return {
      state: "unconfigured" as const,
      detail: "DATABASE_URL is not set",
    };
  }

  try {
    await prisma.$queryRaw`SELECT 1`;

    return {
      state: "connected" as const,
      detail: "Database responded successfully",
    };
  } catch (error) {
    return {
      state: "error" as const,
      detail: error instanceof Error ? error.message : "Unknown database error",
    };
  }
}
