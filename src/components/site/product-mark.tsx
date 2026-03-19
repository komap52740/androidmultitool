import { Cpu, ShieldCheck, Smartphone, Wrench } from "lucide-react";

import { cn } from "@/lib/utils";

type ProductMarkProps = {
  slug?: string;
  label?: string | null;
  className?: string;
};

export function ProductMark({ slug, label, className }: ProductMarkProps) {
  const icon =
    slug === "android-multi-tool" ? (
      <Cpu className="h-8 w-8" />
    ) : slug === "unlock-frp" ? (
      <ShieldCheck className="h-8 w-8" />
    ) : slug === "chimera-tool" ? (
      <Smartphone className="h-8 w-8" />
    ) : (
      <Wrench className="h-8 w-8" />
    );

  return (
    <div
      className={cn(
        "flex h-16 w-16 items-center justify-center rounded-2xl border border-white/10 bg-white/[0.06] text-cyan-100 shadow-glow",
        className,
      )}
    >
      <span className="sr-only">{label || slug}</span>
      {icon}
    </div>
  );
}
