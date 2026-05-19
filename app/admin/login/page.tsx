import { redirect } from "next/navigation";
import { isAuthenticated } from "@/app/_lib/auth";

export const dynamic = "force-dynamic";

export const metadata = {
  title: "Admin Login",
};

export default async function LoginPage({
  searchParams,
}: {
  searchParams: Promise<{ error?: string }>;
}) {
  if (await isAuthenticated()) redirect("/admin");
  const { error } = await searchParams;

  return (
    <main className="min-h-screen flex items-center justify-center px-6">
      <div className="w-full max-w-sm bg-surface border border-border rounded-3xl p-8 shadow-xl shadow-foreground/5">
        <div className="mb-6">
          <p className="text-xs tracking-[0.3em] uppercase text-muted mb-2">
            Admin
          </p>
          <h1 className="font-display text-3xl">Sign in</h1>
        </div>
        <form action="/api/auth/login" method="POST" className="space-y-4">
          <div>
            <label className="block text-xs tracking-[0.18em] uppercase text-muted mb-1.5">
              Email
            </label>
            <input
              type="email"
              name="email"
              required
              autoFocus
              autoComplete="email"
              className="w-full px-4 py-2.5 rounded-xl bg-background border border-border focus:border-foreground/30 focus:outline-none"
            />
          </div>
          <div>
            <label className="block text-xs tracking-[0.18em] uppercase text-muted mb-1.5">
              Password
            </label>
            <input
              type="password"
              name="password"
              required
              autoComplete="current-password"
              className="w-full px-4 py-2.5 rounded-xl bg-background border border-border focus:border-foreground/30 focus:outline-none"
            />
          </div>
          {error && (
            <p className="text-sm text-root">
              Invalid email or password — try again.
            </p>
          )}
          <button
            type="submit"
            className="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl text-white font-medium bg-gradient-to-r from-sacral via-solar to-crown hover:opacity-90 transition-opacity"
          >
            Enter
          </button>
        </form>
      </div>
    </main>
  );
}
