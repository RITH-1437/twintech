import { useEffect, useMemo, useState } from "react";
import { createFileRoute, Link } from "@tanstack/react-router";
import { LayoutGrid, List, Loader2, Search, SlidersHorizontal, Star } from "lucide-react";
import productLaptop from "@/assets/product-laptop.jpg";
import productDesktop from "@/assets/product-desktop.jpg";
import { SiteLayout } from "@/components/site/site-layout";
import { Badge } from "@/components/ui/badge";
import { Button } from "@/components/ui/button";
import { Checkbox } from "@/components/ui/checkbox";
import { Input } from "@/components/ui/input";
import { Slider } from "@/components/ui/slider";
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "@/components/ui/select";
import { Skeleton } from "@/components/ui/skeleton";
import { EmptyState } from "@/components/shared/empty-state";
import { ErrorState } from "@/components/shared/error-state";
import {
  useCategories,
  useProducts,
  categoriesQueryOptions,
  productsQueryOptions,
} from "@/hooks/queries/use-products";
import { currency } from "@/lib/mock-data";
import { seo } from "@/lib/seo";
import { cn } from "@/lib/utils";
import type { Product } from "@/types";

export const Route = createFileRoute("/products/")({
  head: seo(
    "Products — Laptops, Desktops & Components | TwinTech",
    "Browse TwinTech laptops, desktops, monitors and components with live stock, serial-backed warranty and ABA PayWay checkout.",
  ),
  loader: ({ context }) =>
    Promise.all([
      context.queryClient.ensureQueryData(
        productsQueryOptions({
          page: 1,
          per_page: 12,
          sort: "created_at",
          order: "desc",
        }),
      ),
      context.queryClient.ensureQueryData(categoriesQueryOptions()),
    ]),
  component: ProductsPage,
});

const imageFor = (p: Product) => {
  const primary = p.images?.find((i) => i.is_primary) ?? p.images?.[0];
  if (primary?.url) return primary.url;
  return p.category?.name === "Desktops" ? productDesktop : productLaptop;
};

function useDebounced<T>(value: T, delay = 300): T {
  const [debounced, setDebounced] = useState(value);
  useEffect(() => {
    const t = window.setTimeout(() => setDebounced(value), delay);
    return () => window.clearTimeout(t);
  }, [value, delay]);
  return debounced;
}

function ProductsPage() {
  const [query, setQuery] = useState("");
  const [selected, setSelected] = useState<number[]>([]);
  const [maxPrice, setMaxPrice] = useState(2600);
  const [sort, setSort] = useState("featured");
  const [view, setView] = useState<"grid" | "list">("grid");
  const [page, setPage] = useState(1);
  const debouncedQuery = useDebounced(query);

  const { data, isLoading, isError, error, refetch, isFetching } = useProducts({
    page,
    per_page: 12,
    search: debouncedQuery || undefined,
    category_id: selected.length === 1 ? selected[0] : undefined,
    max_price: maxPrice < 2600 ? maxPrice : undefined,
    sort: (sort === "featured" ? "created_at" : sort === "rating" ? "name" : sort) as
      | "price"
      | "name"
      | "created_at",
    order: sort === "price-asc" ? "asc" : "desc",
  });

  const { data: categories } = useCategories();

  const products = data?.data ?? [];
  const meta = data?.meta;
  const total = meta?.total ?? 0;

  const resetFilters = () => {
    setSelected([]);
    setMaxPrice(2600);
    setQuery("");
    setPage(1);
  };

  return (
    <SiteLayout>
      <div className="border-b border-border bg-card">
        <div className="mx-auto w-full max-w-6xl px-6 py-10">
          <nav aria-label="Breadcrumb" className="text-xs text-muted-foreground">
            <Link to="/" className="hover:text-foreground">
              Home
            </Link>
            <span className="mx-2">/</span>
            <span className="text-foreground">Products</span>
          </nav>
          <h1 className="mt-3 text-3xl font-semibold tracking-tight text-foreground">
            Shop hardware
          </h1>
          <p className="mt-2 max-w-2xl text-sm text-muted-foreground">
            {isLoading
              ? "Loading catalogue…"
              : `${total} in-stock lines across ${categories?.length ?? 0} categories.`}{" "}
            Every unit ships with a serial-tracked warranty record.
          </p>
        </div>
      </div>

      <div className="mx-auto grid w-full max-w-6xl gap-8 px-6 py-10 lg:grid-cols-[260px_minmax(0,1fr)]">
        <aside className="surface-panel h-fit p-5 lg:sticky lg:top-24">
          <h2 className="flex items-center gap-2 text-sm font-semibold text-foreground">
            <SlidersHorizontal className="size-4 text-primary" /> Filters
          </h2>
          <div className="mt-5">
            <h3 className="text-xs font-semibold tracking-wide text-muted-foreground uppercase">
              Category
            </h3>
            <div className="mt-3 space-y-2.5">
              {categories?.map((c) => (
                <label key={c.id} className="flex cursor-pointer items-center gap-2.5 text-sm">
                  <Checkbox
                    checked={selected.includes(c.id)}
                    onCheckedChange={(v) =>
                      setSelected((prev) => (v ? [...prev, c.id] : prev.filter((p) => p !== c.id)))
                    }
                  />
                  <span className="flex-1 text-foreground">{c.name}</span>
                </label>
              ))}
            </div>
          </div>
          <div className="mt-6">
            <h3 className="text-xs font-semibold tracking-wide text-muted-foreground uppercase">
              Max price
            </h3>
            <Slider
              className="mt-4"
              value={[maxPrice]}
              min={100}
              max={2600}
              step={50}
              onValueChange={([v]) => setMaxPrice(v)}
              aria-label="Maximum price"
            />
            <p className="mt-2 text-sm font-medium text-foreground">up to {currency(maxPrice)}</p>
          </div>
          <Button variant="ghost" size="sm" className="mt-6 w-full" onClick={resetFilters}>
            Reset filters
          </Button>
        </aside>

        <div>
          <div className="surface-panel mb-5 flex flex-col gap-3 p-4 sm:flex-row sm:items-center">
            <div className="relative flex-1">
              <Search className="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground" />
              <Input
                value={query}
                onChange={(e) => {
                  setQuery(e.target.value);
                  setPage(1);
                }}
                placeholder="Search by product or SKU…"
                aria-label="Search products"
                className="h-10 pl-9"
              />
            </div>
            <Select
              value={sort}
              onValueChange={(v) => {
                setSort(v);
                setPage(1);
              }}
            >
              <SelectTrigger className="h-10 w-full sm:w-[180px]" aria-label="Sort products">
                <SelectValue />
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="featured">Featured</SelectItem>
                <SelectItem value="price-asc">Price: low to high</SelectItem>
                <SelectItem value="price-desc">Price: high to low</SelectItem>
                <SelectItem value="rating">Top rated</SelectItem>
              </SelectContent>
            </Select>
            <div className="flex gap-1">
              <Button
                variant={view === "grid" ? "default" : "outline"}
                size="icon"
                aria-label="Grid view"
                onClick={() => setView("grid")}
              >
                <LayoutGrid />
              </Button>
              <Button
                variant={view === "list" ? "default" : "outline"}
                size="icon"
                aria-label="List view"
                onClick={() => setView("list")}
              >
                <List />
              </Button>
            </div>
          </div>

          {isError ? (
            <ErrorState
              code="500"
              title="Couldn't load the catalogue"
              description="The product feed is unavailable right now. Check that the backend is running, then try again."
              detail={error instanceof Error ? error.message : undefined}
              onRetry={() => void refetch()}
            />
          ) : isLoading ? (
            <div
              className={cn(
                "grid gap-5",
                view === "grid" ? "sm:grid-cols-2 xl:grid-cols-3" : "grid-cols-1",
              )}
            >
              {Array.from({ length: 6 }).map((_, i) => (
                <div key={i} className="surface-panel overflow-hidden">
                  <Skeleton className="aspect-[4/3] w-full rounded-none" />
                  <div className="space-y-2 p-5">
                    <Skeleton className="h-3 w-24" />
                    <Skeleton className="h-4 w-3/4" />
                    <Skeleton className="h-4 w-1/2" />
                  </div>
                </div>
              ))}
            </div>
          ) : products.length === 0 ? (
            <EmptyState
              icon={Search}
              title="No products match those filters"
              description="Try widening the price range or clearing a category to see more hardware."
              action={
                <Button variant="outline" onClick={resetFilters}>
                  Reset filters
                </Button>
              }
            />
          ) : (
            <>
              <div
                className={cn(
                  "grid gap-5",
                  view === "grid" ? "sm:grid-cols-2 xl:grid-cols-3" : "grid-cols-1",
                )}
              >
                {products.map((p) => (
                  <Link
                    key={p.id}
                    to="/products/$productId"
                    params={{ productId: String(p.id) }}
                    className={cn(
                      "surface-panel hover-lift group overflow-hidden",
                      view === "list" && "flex gap-5",
                    )}
                  >
                    <div
                      className={cn(
                        "relative overflow-hidden bg-muted",
                        view === "list" ? "w-44 shrink-0" : "aspect-[4/3]",
                      )}
                    >
                      <img
                        src={imageFor(p)}
                        alt={p.name}
                        loading="lazy"
                        width={1200}
                        height={900}
                        className="size-full object-cover transition-transform duration-500 group-hover:scale-[1.04]"
                      />
                      {p.badge && <Badge className="absolute top-3 left-3">{p.badge}</Badge>}
                    </div>
                    <div className="flex flex-1 flex-col p-5">
                      <p className="text-xs text-muted-foreground">
                        {p.brand} · {p.category?.name ?? "Hardware"}
                      </p>
                      <h3 className="mt-1 text-sm font-semibold text-foreground">{p.name}</h3>
                      <p className="mt-2 flex items-center gap-1 text-xs text-muted-foreground">
                        <Star className="size-3.5 fill-warning text-warning" />
                        {p.rating_avg ?? "—"} ({p.review_count})<span className="mx-1">·</span>
                        {p.is_active ? "Available" : "Unavailable"}
                      </p>
                      <div className="mt-auto flex items-end justify-between gap-3 pt-4">
                        <span className="text-lg font-semibold text-foreground">
                          {currency(p.price)}
                        </span>
                        {p.compare_at_price && (
                          <span className="text-sm text-muted-foreground line-through">
                            {currency(p.compare_at_price)}
                          </span>
                        )}
                      </div>
                    </div>
                  </Link>
                ))}
              </div>

              {meta && meta.last_page > 1 && (
                <div className="mt-8 flex items-center justify-center gap-2">
                  <Button
                    variant="outline"
                    size="sm"
                    disabled={page <= 1 || isFetching}
                    onClick={() => setPage((p) => Math.max(1, p - 1))}
                  >
                    Previous
                  </Button>
                  <span className="px-3 text-sm text-muted-foreground">
                    Page {meta.page} of {meta.last_page}
                  </span>
                  <Button
                    variant="outline"
                    size="sm"
                    disabled={page >= meta.last_page || isFetching}
                    onClick={() => setPage((p) => p + 1)}
                  >
                    {isFetching ? <Loader2 className="animate-spin" /> : null}
                    Next
                  </Button>
                </div>
              )}
            </>
          )}
        </div>
      </div>
    </SiteLayout>
  );
}
