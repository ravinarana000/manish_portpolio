import Link from "next/link";
import { redirect } from "next/navigation";
import { isAuthenticated } from "@/app/_lib/auth";

export const metadata = {
  title: "Admin · New post",
};

export default async function NewPost({
  searchParams,
}: {
  searchParams: Promise<{ error?: string }>;
}) {
  if (!(await isAuthenticated())) redirect("/admin/login");
  const { error } = await searchParams;

  return (
    <main className="min-h-screen px-6 sm:px-10 py-16">
      <div className="mx-auto max-w-2xl">
        <div className="mb-8">
          <Link
            href="/admin"
            className="text-sm text-muted hover:text-foreground transition-colors"
          >
            ← Back
          </Link>
          <h1 className="font-display text-4xl mt-3">New post</h1>
        </div>

        <form
          action="/api/blogs"
          method="POST"
          className="space-y-5 bg-surface border border-border rounded-3xl p-6 sm:p-8"
        >
          <div>
            <label className="block text-xs tracking-[0.18em] uppercase text-muted mb-1.5">
              Title
            </label>
            <input
              type="text"
              name="title"
              required
              className="w-full px-4 py-2.5 rounded-xl bg-background border border-border focus:border-foreground/30 focus:outline-none"
            />
          </div>
          <div>
            <label className="block text-xs tracking-[0.18em] uppercase text-muted mb-1.5">
              Cover image URL (optional)
            </label>
            <input
              type="url"
              name="cover"
              placeholder="https://..."
              className="w-full px-4 py-2.5 rounded-xl bg-background border border-border focus:border-foreground/30 focus:outline-none"
            />
          </div>
          <div>
            <label className="block text-xs tracking-[0.18em] uppercase text-muted mb-1.5">
              Content
            </label>
            <textarea
              name="content"
              required
              rows={14}
              className="w-full px-4 py-3 rounded-xl bg-background border border-border focus:border-foreground/30 focus:outline-none font-mono text-sm leading-relaxed"
              placeholder="Write your post here. Blank lines separate paragraphs."
            />
          </div>
          {error && (
            <p className="text-sm text-root">Title and content are required.</p>
          )}
          <div className="flex items-center gap-3">
            <button
              type="submit"
              className="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full text-white font-medium bg-gradient-to-r from-sacral via-solar to-crown hover:opacity-90 transition-opacity"
            >
              Publish
            </button>
            <Link
              href="/admin"
              className="text-sm text-muted hover:text-foreground transition-colors"
            >
              Cancel
            </Link>
          </div>
        </form>
      </div>
    </main>
  );
}
