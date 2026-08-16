import { createFileRoute, Link } from "@tanstack/react-router";
import { Clock, MapPin, Navigation, Phone } from "lucide-react";
import { SiteLayout } from "@/components/site/site-layout";
import { Section, SectionHeading } from "@/components/shared/section";
import { Badge } from "@/components/ui/badge";
import { Button } from "@/components/ui/button";
import { useStores } from "@/hooks/queries/use-content";
import { seo } from "@/lib/seo";

export const Route = createFileRoute("/stores")({
  head: seo(
    "Store Locator — TwinTech Branches in Cambodia",
    "Find TwinTech sales counters, repair workshops and warranty desks in Phnom Penh, Siem Reap and Battambang.",
  ),
  component: StoresPage,
});

function StoresPage() {
  const { data: stores, isLoading } = useStores();
  const rows = (stores ?? []).filter((s) => s.is_active);

  return (
    <SiteLayout>
      <Section>
        <SectionHeading
          eyebrow="Store locator"
          title="Visit a TwinTech counter"
          description="Every branch shares the same inventory, warranty and repair history."
        />
        <div className="mt-12 grid gap-6 lg:grid-cols-[1.1fr_1fr]">
          <div className="space-y-4">
            {isLoading &&
              Array.from({ length: 3 }).map((_, i) => (
                <div key={i} className="surface-panel h-40 animate-pulse p-6" />
              ))}
            {!isLoading &&
              rows.map((s) => (
                <div key={s.id} className="surface-panel flex flex-wrap items-start gap-5 p-6">
                  <span className="grid size-11 shrink-0 place-items-center rounded-xl bg-primary-soft text-primary">
                    <MapPin className="size-5" />
                  </span>
                  <div className="min-w-0 flex-1">
                    <h2 className="text-base font-semibold text-foreground">{s.name}</h2>
                    <p className="mt-1 text-sm text-muted-foreground">
                      {s.address}
                      {s.city ? `, ${s.city}` : ""}
                    </p>
                    <p className="mt-3 flex flex-wrap items-center gap-4 text-xs text-muted-foreground">
                      {s.hours ? (
                        <span className="flex items-center gap-1.5">
                          <Clock className="size-3.5" /> {s.hours}
                        </span>
                      ) : null}
                      {s.phone ? (
                        <span className="flex items-center gap-1.5">
                          <Phone className="size-3.5" /> {s.phone}
                        </span>
                      ) : null}
                    </p>
                    {s.services && s.services.length > 0 ? (
                      <p className="mt-3 flex flex-wrap gap-1.5">
                        {s.services.map((sv) => (
                          <Badge key={sv} variant="outline">
                            {sv}
                          </Badge>
                        ))}
                      </p>
                    ) : null}
                  </div>
                  <Button variant="outline" size="sm" className="shrink-0">
                    <Navigation /> Directions
                  </Button>
                </div>
              ))}
            {!isLoading && rows.length === 0 && (
              <p className="text-sm text-muted-foreground">No branches listed yet.</p>
            )}
          </div>
          <div className="surface-panel grid-lines relative min-h-[420px] overflow-hidden">
            <div className="absolute inset-0 bg-primary/5" aria-hidden="true" />
            {rows.map((s, i) => (
              <span
                key={s.id}
                className="absolute flex flex-col items-center"
                style={{ top: `${28 + i * 14}%`, left: `${34 + (i % 2) * 22}%` }}
              >
                <span className="grid size-8 place-items-center rounded-full bg-primary text-primary-foreground shadow-glow">
                  <MapPin className="size-4" />
                </span>
                <span className="mt-1.5 rounded-md bg-card px-2 py-0.5 text-[11px] font-medium text-foreground shadow-sm">
                  {s.name}
                </span>
              </span>
            ))}
            <p className="absolute bottom-4 left-4 text-xs text-muted-foreground">
              Interactive map preview · Cambodia
            </p>
          </div>
        </div>
        <div className="mt-10 text-center">
          <Button variant="outline" asChild>
            <Link to="/repairs">Book a repair at your nearest branch</Link>
          </Button>
        </div>
      </Section>
    </SiteLayout>
  );
}
