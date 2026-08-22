import { createFileRoute, Link } from "@tanstack/react-router";
import { requireAuth } from "@/lib/auth-guards";
import { Boxes, Package, Star, Tag } from "lucide-react";
import { AdminPage } from "@/components/dash/workspace-page";
import { StatCard } from "@/components/shared/stat-card";
import { StatusBadge } from "@/components/shared/status-badge";
import { DataTable, type Column } from "@/components/shared/data-table";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Textarea } from "@/components/ui/textarea";
import { Switch } from "@/components/ui/switch";
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogFooter,
  DialogHeader,
  DialogTitle,
} from "@/components/ui/dialog";
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "@/components/ui/select";
import { currency } from "@/lib/format";
import { ApiError, resolveMediaUrl } from "@/lib/api/client";
import {
  categoriesQueryOptions,
  productsQueryOptions,
  useCategories,
  useCreateProduct,
  useDeleteProduct,
  useDeleteProductImage,
  useProducts,
  usePublishProduct,
  useSetPrimaryImage,
  useUnpublishProduct,
  useUpdateProduct,
  useUploadProductImage,
} from "@/hooks/queries/use-products";
import { seo } from "@/lib/seo";
import { toast } from "sonner";
import { useRef, useState } from "react";
import type { Product } from "@/types";

export const Route = createFileRoute("/admin/products")({
  head: seo(
    "Products — TwinTech Admin",
    "Manage the TwinTech catalogue: pricing, SKUs, categories, stock levels and storefront visibility.",
  ),
  loader: ({ context }) =>
    Promise.all([
      context.queryClient.ensureQueryData(productsQueryOptions({ per_page: 100 })),
      context.queryClient.ensureQueryData(categoriesQueryOptions()),
    ]),
  beforeLoad: () => requireAuth(),
  component: AdminProducts,
});

const columns: Column<Product>[] = [
  {
    key: "name",
    header: "Product",
    render: (r) => <span className="font-medium text-foreground">{r.name}</span>,
  },
  {
    key: "sku",
    header: "SKU",
    render: (r) => <span className="font-mono text-xs text-muted-foreground">{r.sku ?? "—"}</span>,
  },
  {
    key: "category",
    header: "Category",
    render: (r) => r.category?.name ?? "—",
  },
  {
    key: "price",
    header: "Price",
    render: (r) => <span className="tabular-nums">{currency(r.price)}</span>,
  },
  {
    key: "rating_avg",
    header: "Rating",
    render: (r) => (
      <span className="tabular-nums">
        {r.rating_avg !== null && r.rating_avg !== undefined
          ? Number(r.rating_avg).toFixed(1)
          : "—"}
      </span>
    ),
  },
  {
    key: "is_active",
    header: "Status",
    render: (r) => <StatusBadge status={r.is_active ? "Active" : "Inactive"} />,
  },
  {
    key: "action",
    header: "",
    render: (r) => (
      <div className="flex items-center gap-1">
        <Button asChild variant="ghost" size="sm">
          <Link to="/products/$productId" params={{ productId: String(r.id) }}>
            View
          </Link>
        </Button>
        <EditProductButton product={r} />
      </div>
    ),
  },
];

function AdminProducts() {
  const { data, isLoading } = useProducts({ per_page: 100 });
  const rows = data?.data ?? [];

  return (
    <AdminPage
      title="Products"
      description="Catalogue synced to the storefront in real time."
      actions={<AddProductButton />}
    >
      <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <StatCard
          label="Active SKUs"
          value={String(rows.filter((p) => p.is_active).length)}
          hint="Published"
          icon={Package}
        />
        <StatCard
          label="Categories"
          value={String(new Set(rows.map((p) => p.category_id)).size)}
          hint="In use"
          icon={Boxes}
        />
        <StatCard
          label="Avg rating"
          value={
            rows.length
              ? (rows.reduce((sum, p) => sum + (p.rating_avg ?? 0), 0) / rows.length).toFixed(1)
              : "—"
          }
          hint="Across catalogue"
          icon={Star}
          tone="success"
        />
        <StatCard
          label="Featured"
          value={String(rows.filter((p) => p.is_featured).length)}
          hint="On storefront"
          icon={Tag}
          tone="warning"
        />
      </div>
      <DataTable
        rows={rows}
        columns={columns}
        searchKeys={["name", "sku", "brand"]}
        filter={{ label: "Status", key: "is_active", options: ["true", "false"] }}
        rowKey="id"
        pageSize={10}
        loading={isLoading}
        recordLabel="products"
      />
    </AdminPage>
  );
}

function AddProductButton() {
  const [open, setOpen] = useState(false);
  const create = useCreateProduct();

  async function handleSubmit(e: React.FormEvent<HTMLFormElement>) {
    e.preventDefault();
    const form = new FormData(e.currentTarget);
    try {
      await create.mutateAsync({
        name: String(form.get("name") ?? ""),
        slug: String(form.get("slug") ?? ""),
        sku: String(form.get("sku") ?? "") || undefined,
        brand: String(form.get("brand") ?? ""),
        category_id: form.get("category_id") ? Number(form.get("category_id")) : undefined,
        price: Number(form.get("price") ?? 0),
        compare_at_price: form.get("compare_at_price")
          ? Number(form.get("compare_at_price"))
          : undefined,
        badge: String(form.get("badge") ?? "") || undefined,
        blurb: String(form.get("blurb") ?? "") || undefined,
        description: String(form.get("description") ?? "") || undefined,
        is_active: form.get("is_active") === "on",
        is_featured: form.get("is_featured") === "on",
      });
      toast.success("Product created");
      setOpen(false);
    } catch (err) {
      if (err instanceof ApiError) toast.error(err.message);
      else toast.error("Failed to create product");
    }
  }

  return (
    <Dialog open={open} onOpenChange={setOpen}>
      <Button onClick={() => setOpen(true)}>Add product</Button>
      <DialogContent className="max-h-[90vh] overflow-y-auto">
        <DialogHeader>
          <DialogTitle>Add product</DialogTitle>
          <DialogDescription>Create a new catalogue entry.</DialogDescription>
        </DialogHeader>
        <ProductForm
          onSubmit={handleSubmit}
          submitLabel={create.isPending ? "Creating…" : "Create product"}
        />
      </DialogContent>
    </Dialog>
  );
}

function EditProductButton({ product }: { product: Product }) {
  const [open, setOpen] = useState(false);
  const update = useUpdateProduct();
  const publish = usePublishProduct();
  const unpublish = useUnpublishProduct();
  const remove = useDeleteProduct();
  const upload = useUploadProductImage();
  const setPrimary = useSetPrimaryImage();
  const deleteImage = useDeleteProductImage();
  const fileInputRef = useRef<HTMLInputElement>(null);

  async function handleSubmit(e: React.FormEvent<HTMLFormElement>) {
    e.preventDefault();
    const form = new FormData(e.currentTarget);
    try {
      await update.mutateAsync({
        id: product.id,
        payload: {
          name: String(form.get("name") ?? ""),
          slug: String(form.get("slug") ?? ""),
          sku: String(form.get("sku") ?? "") || undefined,
          brand: String(form.get("brand") ?? ""),
          category_id: form.get("category_id") ? Number(form.get("category_id")) : undefined,
          price: Number(form.get("price") ?? 0),
          compare_at_price: form.get("compare_at_price")
            ? Number(form.get("compare_at_price"))
            : undefined,
          badge: String(form.get("badge") ?? "") || undefined,
          blurb: String(form.get("blurb") ?? "") || undefined,
          description: String(form.get("description") ?? "") || undefined,
          is_active: form.get("is_active") === "on",
          is_featured: form.get("is_featured") === "on",
        },
      });
      toast.success("Product updated");
      setOpen(false);
    } catch (err) {
      if (err instanceof ApiError) toast.error(err.message);
      else toast.error("Failed to update product");
    }
  }

  async function handleTogglePublish() {
    try {
      if (product.is_active) {
        await unpublish.mutateAsync(product.id);
        toast.success("Product unpublished");
      } else {
        await publish.mutateAsync(product.id);
        toast.success("Product published");
      }
    } catch (err) {
      if (err instanceof ApiError) toast.error(err.message);
      else toast.error("Failed to toggle publish state");
    }
  }

  async function handleDelete() {
    try {
      await remove.mutateAsync(product.id);
      toast.success("Product deleted");
      setOpen(false);
    } catch (err) {
      if (err instanceof ApiError) toast.error(err.message);
      else toast.error("Failed to delete product");
    }
  }

  async function handleImageUpload(e: React.ChangeEvent<HTMLInputElement>) {
    const file = e.target.files?.[0];
    if (!file) return;
    try {
      await upload.mutateAsync({ productId: product.id, file });
      toast.success("Image uploaded");
    } catch (err) {
      if (err instanceof ApiError) toast.error(err.message);
      else toast.error("Image upload failed");
    } finally {
      if (fileInputRef.current) fileInputRef.current.value = "";
    }
  }

  return (
    <Dialog open={open} onOpenChange={setOpen}>
      <Button variant="ghost" size="sm" onClick={() => setOpen(true)}>
        Edit
      </Button>
      <DialogContent className="max-h-[90vh] overflow-y-auto">
        <DialogHeader>
          <DialogTitle>Edit product</DialogTitle>
          <DialogDescription>{product.name}</DialogDescription>
        </DialogHeader>
        <ProductForm
          product={product}
          onSubmit={handleSubmit}
          submitLabel={update.isPending ? "Saving…" : "Save changes"}
        />
        <div className="grid gap-3">
          <Label>Images</Label>
          <div className="flex flex-wrap gap-2">
            {(product.images ?? []).map((img) => (
              <div key={img.id} className="relative">
                <img
                  src={resolveMediaUrl(img.url) ?? ""}
                  alt={img.alt ?? product.name}
                  className="size-16 rounded-md border border-border object-cover"
                />
                <div className="mt-1 flex gap-1">
                  {!img.is_primary ? (
                    <Button
                      size="sm"
                      variant="outline"
                      className="h-6 px-2 text-xs"
                      onClick={() =>
                        setPrimary.mutateAsync(img.id).then(() => toast.success("Primary set"))
                      }
                    >
                      Primary
                    </Button>
                  ) : (
                    <span className="text-xs font-medium text-accent-foreground">Primary</span>
                  )}
                  <Button
                    size="sm"
                    variant="ghost"
                    className="h-6 px-2 text-xs text-destructive"
                    onClick={() =>
                      deleteImage.mutateAsync(img.id).then(() => toast.success("Image deleted"))
                    }
                  >
                    Remove
                  </Button>
                </div>
              </div>
            ))}
          </div>
          <input
            ref={fileInputRef}
            type="file"
            accept="image/jpeg,image/png,image/webp"
            className="hidden"
            onChange={handleImageUpload}
          />
          <Button
            type="button"
            variant="outline"
            size="sm"
            disabled={upload.isPending}
            onClick={() => fileInputRef.current?.click()}
          >
            {upload.isPending ? "Uploading…" : "Upload image"}
          </Button>
        </div>
        <DialogFooter className="flex items-center justify-between">
          <Button type="button" variant="ghost" onClick={handleTogglePublish}>
            {product.is_active ? "Unpublish" : "Publish"}
          </Button>
          <Button type="button" variant="destructive" onClick={handleDelete}>
            Delete
          </Button>
        </DialogFooter>
      </DialogContent>
    </Dialog>
  );
}

function ProductForm({
  product,
  onSubmit,
  submitLabel,
}: {
  product?: Product;
  onSubmit: (e: React.FormEvent<HTMLFormElement>) => void;
  submitLabel: string;
}) {
  const { data: categories } = useCategories();

  return (
    <form className="grid gap-4" onSubmit={onSubmit}>
      <div className="grid gap-2">
        <Label htmlFor="name">Name</Label>
        <Input id="name" name="name" required defaultValue={product?.name ?? ""} />
      </div>
      <div className="grid gap-2">
        <Label htmlFor="slug">Slug</Label>
        <Input id="slug" name="slug" required defaultValue={product?.slug ?? ""} />
      </div>
      <div className="grid gap-2 sm:grid-cols-2">
        <div className="grid gap-2">
          <Label htmlFor="sku">SKU</Label>
          <Input id="sku" name="sku" defaultValue={product?.sku ?? ""} />
        </div>
        <div className="grid gap-2">
          <Label htmlFor="brand">Brand</Label>
          <Input id="brand" name="brand" required defaultValue={product?.brand ?? ""} />
        </div>
      </div>
      <div className="grid gap-2 sm:grid-cols-2">
        <div className="grid gap-2">
          <Label htmlFor="price">Price</Label>
          <Input
            id="price"
            name="price"
            type="number"
            step="0.01"
            min="0"
            required
            defaultValue={product?.price ?? ""}
          />
        </div>
        <div className="grid gap-2">
          <Label htmlFor="compare_at_price">Compare-at price</Label>
          <Input
            id="compare_at_price"
            name="compare_at_price"
            type="number"
            step="0.01"
            min="0"
            defaultValue={product?.compare_at_price ?? ""}
          />
        </div>
      </div>
      <div className="grid gap-2 sm:grid-cols-2">
        <div className="grid gap-2">
          <Label htmlFor="category_id">Category</Label>
          <Select
            name="category_id"
            defaultValue={product?.category_id ? String(product.category_id) : undefined}
          >
            <SelectTrigger id="category_id">
              <SelectValue placeholder="Select category" />
            </SelectTrigger>
            <SelectContent>
              {(categories ?? []).map((c) => (
                <SelectItem key={c.id} value={String(c.id)}>
                  {c.name}
                </SelectItem>
              ))}
            </SelectContent>
          </Select>
        </div>
        <div className="grid gap-2">
          <Label htmlFor="badge">Badge</Label>
          <Input id="badge" name="badge" defaultValue={product?.badge ?? ""} />
        </div>
      </div>
      <div className="grid gap-2">
        <Label htmlFor="blurb">Blurb</Label>
        <Input id="blurb" name="blurb" defaultValue={product?.blurb ?? ""} />
      </div>
      <div className="grid gap-2">
        <Label htmlFor="description">Description</Label>
        <Textarea id="description" name="description" defaultValue={product?.description ?? ""} />
      </div>
      <div className="flex items-center justify-between gap-4">
        <label className="flex items-center gap-2 text-sm font-medium text-foreground">
          <Switch name="is_active" defaultChecked={product?.is_active ?? true} />
          Active
        </label>
        <label className="flex items-center gap-2 text-sm font-medium text-foreground">
          <Switch name="is_featured" defaultChecked={product?.is_featured ?? false} />
          Featured
        </label>
      </div>
      <Button type="submit">{submitLabel}</Button>
    </form>
  );
}
