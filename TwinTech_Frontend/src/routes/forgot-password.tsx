import { createFileRoute, Link } from "@tanstack/react-router";
import { useState } from "react";
import { Loader2, MailCheck } from "lucide-react";
import { AuthLayout } from "@/components/site/auth-layout";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { seo } from "@/lib/seo";
import { useAuth } from "@/lib/auth/auth-context";
import { ApiError } from "@/lib/api/client";
import { toast } from "sonner";

export const Route = createFileRoute("/forgot-password")({
  head: seo(
    "Reset your password — TwinTech",
    "Request a secure password reset link for your TwinTech customer or staff account.",
  ),
  component: ForgotPasswordPage,
});

function ForgotPasswordPage() {
  const [sent, setSent] = useState(false);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState<string | null>(null);
  const [fieldErrors, setFieldErrors] = useState<Record<string, string>>({});
  const { forgotPassword } = useAuth();

  async function handleSubmit(e: React.FormEvent<HTMLFormElement>) {
    e.preventDefault();
    const form = new FormData(e.currentTarget);
    const email = String(form.get("femail") ?? "");
    setLoading(true);
    setError(null);
    setFieldErrors({});
    try {
      await forgotPassword({ email });
      setSent(true);
      toast.success("Password reset link sent");
    } catch (err) {
      if (err instanceof ApiError) {
        if (err.status === 422 && err.errors) {
          const fields: Record<string, string> = {};
          for (const [field, messages] of Object.entries(err.errors)) {
            fields[field] = messages[0];
          }
          setFieldErrors(fields);
          toast.error("Please fix the errors below");
        } else {
          setError(err.message);
          toast.error(err.message);
        }
      } else {
        setError("Unable to send reset link. Please try again.");
        toast.error("Unable to send reset link. Please try again.");
      }
    } finally {
      setLoading(false);
    }
  }

  return (
    <AuthLayout
      title="Reset your password"
      subtitle="We'll email you a secure link valid for 30 minutes."
      footer={
        <>
          Remembered it?{" "}
          <Link to="/login" className="font-medium text-primary hover:underline">
            Back to sign in
          </Link>
        </>
      }
    >
      {sent ? (
        <div className="rounded-xl border border-success/40 bg-success-soft p-5">
          <MailCheck className="size-5 text-success" />
          <p className="mt-3 text-sm font-semibold text-success-foreground">Check your inbox</p>
          <p className="mt-1 text-sm text-success-foreground/80">
            If an account exists for that address, a reset link is on its way.
          </p>
          <Button variant="outline" size="sm" className="mt-4" onClick={() => setSent(false)}>
            Send again
          </Button>
        </div>
      ) : (
        <form className="grid gap-4" onSubmit={handleSubmit}>
          {error && (
            <div className="rounded-lg border border-destructive/40 bg-destructive/10 px-3 py-2 text-sm text-destructive">
              {error}
            </div>
          )}
          <div className="grid gap-2">
            <Label htmlFor="femail">Email</Label>
            <Input
              id="femail"
              name="femail"
              type="email"
              required
              placeholder="you@store.com"
              className={fieldErrors.email ? "border-destructive" : ""}
            />
            {fieldErrors.email && (
              <p className="text-xs text-destructive">{fieldErrors.email}</p>
            )}
          </div>
          <Button type="submit" size="lg" disabled={loading}>
            {loading && <Loader2 className="animate-spin" />}
            {loading ? "Sending…" : "Send reset link"}
          </Button>
        </form>
      )}
    </AuthLayout>
  );
}
