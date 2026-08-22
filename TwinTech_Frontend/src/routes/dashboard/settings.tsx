import { createFileRoute } from "@tanstack/react-router";
import { requireAuth } from "@/lib/auth-guards";
import { DashShell } from "@/components/dash/dash-shell";
import { customerNav } from "@/components/dash/nav-config";
import { PageHeader } from "@/components/shared/page-header";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Switch } from "@/components/ui/switch";
import { Separator } from "@/components/ui/separator";
import { Avatar, AvatarFallback, AvatarImage } from "@/components/ui/avatar";
import { seo } from "@/lib/seo";
import { ApiError, resolveMediaUrl } from "@/lib/api/client";
import {
  useProfile,
  useRemoveAvatar,
  useUpdateProfile,
  useUploadAvatar,
} from "@/hooks/queries/use-profile";
import { useAuth } from "@/lib/auth/auth-context";
import { toast } from "sonner";
import { useRef, useState } from "react";

export const Route = createFileRoute("/dashboard/settings")({
  head: seo(
    "Account settings — TwinTech",
    "Update your TwinTech profile, delivery address, notification channels and security preferences.",
  ),
  beforeLoad: () => requireAuth(),
  component: SettingsPage,
});

function initialsOf(name: string | null | undefined): string {
  if (!name) return "U";
  return name
    .split(/\s+/)
    .filter(Boolean)
    .slice(0, 2)
    .map((part) => part[0]?.toUpperCase() ?? "")
    .join("");
}

function SettingsPage() {
  const { user } = useAuth();
  const { data: profile, isLoading } = useProfile();
  const updateProfile = useUpdateProfile();
  const uploadAvatar = useUploadAvatar();
  const removeAvatar = useRemoveAvatar();
  const fileInputRef = useRef<HTMLInputElement>(null);

  const fullName = profile?.full_name ?? user?.name ?? "";
  const email = profile?.email ?? user?.email ?? "";
  const avatarUrl = resolveMediaUrl(profile?.avatar_url);

  async function handleSave(e: React.FormEvent<HTMLFormElement>) {
    e.preventDefault();
    const form = new FormData(e.currentTarget);
    try {
      await updateProfile.mutateAsync({
        full_name: String(form.get("full_name") ?? "").trim() || undefined,
        phone: String(form.get("phone") ?? "").trim() || undefined,
        locale: String(form.get("locale") ?? "").trim() || undefined,
      });
      toast.success("Profile updated");
    } catch (err) {
      if (err instanceof ApiError) {
        toast.error(err.message);
      } else {
        toast.error("Failed to save profile");
      }
    }
  }

  async function handleAvatarChange(e: React.ChangeEvent<HTMLInputElement>) {
    const file = e.target.files?.[0];
    if (!file) return;
    try {
      await uploadAvatar.mutateAsync(file);
      toast.success("Avatar updated");
    } catch (err) {
      if (err instanceof ApiError) {
        toast.error(err.message);
      } else {
        toast.error("Avatar upload failed");
      }
    } finally {
      if (fileInputRef.current) fileInputRef.current.value = "";
    }
  }

  async function handleRemoveAvatar() {
    try {
      await removeAvatar.mutateAsync();
      toast.success("Avatar removed");
    } catch (err) {
      if (err instanceof ApiError) {
        toast.error(err.message);
      } else {
        toast.error("Failed to remove avatar");
      }
    }
  }

  return (
    <DashShell
      groups={customerNav}
      workspace="Customer portal"
      user={{ name: fullName || "Account", email, initials: initialsOf(fullName) }}
      breadcrumb={["TwinTech", "Dashboard", "Settings"]}
    >
      <PageHeader title="Settings" description="Profile, notifications and security." />
      <form className="grid gap-5 lg:grid-cols-2 lg:items-start" onSubmit={handleSave}>
        <fieldset className="surface-panel grid gap-4 p-6 sm:grid-cols-2">
          <legend className="mb-2 text-sm font-semibold text-foreground">Profile</legend>
          <div className="flex items-center gap-4 sm:col-span-2">
            <Avatar className="size-16">
              {avatarUrl ? <AvatarImage src={avatarUrl} alt={fullName} /> : null}
              <AvatarFallback>{initialsOf(fullName)}</AvatarFallback>
            </Avatar>
            <div className="flex flex-wrap gap-2">
              <Button
                type="button"
                variant="outline"
                size="sm"
                disabled={uploadAvatar.isPending}
                onClick={() => fileInputRef.current?.click()}
              >
                {uploadAvatar.isPending ? "Uploading…" : "Change avatar"}
              </Button>
              {avatarUrl ? (
                <Button
                  type="button"
                  variant="ghost"
                  size="sm"
                  disabled={removeAvatar.isPending}
                  onClick={handleRemoveAvatar}
                >
                  Remove
                </Button>
              ) : null}
              <input
                ref={fileInputRef}
                type="file"
                accept="image/jpeg,image/png,image/webp"
                className="hidden"
                onChange={handleAvatarChange}
              />
            </div>
          </div>
          <div className="grid gap-2">
            <Label htmlFor="full_name">Full name</Label>
            <Input id="full_name" name="full_name" defaultValue={fullName} disabled={isLoading} />
          </div>
          <div className="grid gap-2">
            <Label htmlFor="phone">Phone</Label>
            <Input
              id="phone"
              name="phone"
              type="tel"
              defaultValue={profile?.phone ?? ""}
              disabled={isLoading}
            />
          </div>
          <div className="grid gap-2 sm:col-span-2">
            <Label htmlFor="email">Email</Label>
            <Input id="email" type="email" value={email} disabled />
          </div>
          <div className="grid gap-2 sm:col-span-2">
            <Label htmlFor="locale">Locale</Label>
            <Input
              id="locale"
              name="locale"
              defaultValue={profile?.locale ?? "en"}
              disabled={isLoading}
            />
          </div>
          <Button type="submit" className="sm:col-span-2" disabled={updateProfile.isPending}>
            {updateProfile.isPending ? "Saving…" : "Save changes"}
          </Button>
        </fieldset>
        <div className="surface-panel p-6">
          <h2 className="text-sm font-semibold text-foreground">Notifications</h2>
          <div className="mt-4 space-y-4">
            {[
              ["Repair status updates", "Every state change on your jobs", true],
              ["Order and delivery alerts", "Payment receipts and dispatch notices", true],
              ["Price drop alerts", "Wishlist items that get cheaper", false],
              ["Product newsletter", "Monthly hardware roundup", false],
            ].map(([title, hint, on]) => (
              <label key={title as string} className="flex items-start justify-between gap-4">
                <span className="min-w-0">
                  <span className="block text-sm font-medium text-foreground">{title}</span>
                  <span className="block text-xs text-muted-foreground">{hint}</span>
                </span>
                <Switch defaultChecked={on as boolean} />
              </label>
            ))}
          </div>
          <Separator className="my-6" />
          <h2 className="text-sm font-semibold text-foreground">Security</h2>
          <p className="mt-1 text-xs text-muted-foreground">
            Two-factor authentication via Telegram or SMS.
          </p>
          <Button variant="outline" className="mt-4" type="button">
            Enable two-factor auth
          </Button>
        </div>
      </form>
    </DashShell>
  );
}
