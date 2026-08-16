import { createFileRoute, Link, useNavigate } from "@tanstack/react-router";
import { useState } from "react";
import { Loader2 } from "lucide-react";
import { AuthLayout } from "@/components/site/auth-layout";
import { Button } from "@/components/ui/button";
import { Checkbox } from "@/components/ui/checkbox";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Progress } from "@/components/ui/progress";
import { seo } from "@/lib/seo";
import { useAuth } from "@/lib/auth/auth-context";
import { ApiError } from "@/lib/api/client";
import { toast } from "sonner";

export const Route = createFileRoute("/register")({
  head: seo(
    "Create your TwinTech account",
    "Start a 14-day TwinTech trial: inventory, repairs, warranties and ABA PayWay payments for your computer store.",
  ),
  component: RegisterPage,
});

function RegisterPage() {
  const [password, setPassword] = useState("");
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState<string | null>(null);
  const navigate = useNavigate();
  const { register } = useAuth();
  const strength = Math.min(100, password.length * 12 + (/[0-9]/.test(password) ? 16 : 0));
  const label = strength < 40 ? "Weak" : strength < 75 ? "Good" : "Strong";

  async function handleSubmit(e: React.FormEvent<HTMLFormElement>) {
    e.preventDefault();
    const form = new FormData(e.currentTarget);
    const name = `${form.get("first") ?? ""} ${form.get("last") ?? ""}`.trim();
    const email = String(form.get("remail") ?? "");
    const passwordValue = String(form.get("rpass") ?? "");

    setLoading(true);
    setError(null);
    try {
      await register({
        name,
        email,
        password: passwordValue,
        password_confirmation: passwordValue,
      });
      toast.success("Account created — welcome to TwinTech");
      navigate({ to: "/dashboard" });
    } catch (err) {
      if (err instanceof ApiError) {
        setError(err.message);
        toast.error(err.message);
      } else {
        setError("Unable to create account. Please try again.");
        toast.error("Unable to create account. Please try again.");
      }
    } finally {
      setLoading(false);
    }
  }

  return (
    <AuthLayout
      title="Create your account"
      subtitle="14-day trial. No card required, cancel any time."
      footer={
        <>
          Already registered?{" "}
          <Link to="/login" className="font-medium text-primary hover:underline">
            Sign in
          </Link>
        </>
      }
    >
      <form className="grid gap-4" onSubmit={handleSubmit}>
        {error && (
          <div className="rounded-lg border border-destructive/40 bg-destructive/10 px-3 py-2 text-sm text-destructive">
            {error}
          </div>
        )}
        <div className="grid gap-4 sm:grid-cols-2">
          <div className="grid gap-2">
            <Label htmlFor="first">First name</Label>
            <Input id="first" name="first" required placeholder="Sokha" />
          </div>
          <div className="grid gap-2">
            <Label htmlFor="last">Last name</Label>
            <Input id="last" name="last" required placeholder="Chan" />
          </div>
        </div>
        <div className="grid gap-2">
          <Label htmlFor="remail">Work email</Label>
          <Input id="remail" name="remail" type="email" required placeholder="you@store.com" />
        </div>
        <div className="grid gap-2">
          <Label htmlFor="rphone">Mobile number</Label>
          <Input id="rphone" name="rphone" required placeholder="+855 12 345 678" />
        </div>
        <div className="grid gap-2">
          <Label htmlFor="rpass">Password</Label>
          <Input
            id="rpass"
            name="rpass"
            type="password"
            required
            value={password}
            onChange={(e) => setPassword(e.target.value)}
            placeholder="At least 8 characters"
          />
          <div className="flex items-center gap-3">
            <Progress value={strength} className="h-1.5 flex-1" />
            <span className="text-xs text-muted-foreground">{label}</span>
          </div>
        </div>
        <label className="flex cursor-pointer items-start gap-2.5 text-sm text-muted-foreground">
          <Checkbox required className="mt-0.5" /> I agree to the TwinTech terms of service and
          privacy policy.
        </label>
        <Button type="submit" size="lg" disabled={loading}>
          {loading && <Loader2 className="animate-spin" />}
          {loading ? "Creating account…" : "Create account"}
        </Button>
      </form>
    </AuthLayout>
  );
}
