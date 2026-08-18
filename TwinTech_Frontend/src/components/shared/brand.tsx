import { Link } from "@tanstack/react-router";
import { cn } from "@/lib/utils";

export function Brand({ className, to = "/" }: { className?: string; to?: string }) {
  return (
    <Link to={to} className={cn("group flex items-center gap-2.5", className)} aria-label="TwinTech home">
      <span className="grid size-9 shrink-0 place-items-center overflow-hidden rounded-full shadow-sm transition-transform duration-300 group-hover:scale-105">
        <img src="/logo.jpg" alt="TwinTech logo" className="size-full object-cover" />
      </span>
      <span className="text-[1.05rem] font-semibold tracking-tight text-foreground">
        Twin<span className="text-primary">Tech</span>
      </span>
    </Link>
  );
}
