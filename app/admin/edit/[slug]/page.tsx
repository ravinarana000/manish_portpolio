import Link from "next/link";
import { notFound, redirect } from "next/navigation";
import { isAuthenticated } from "@/app/_lib/auth";
import { getBlog } from "@/app/_lib/blogs";

export const dynamic = "force-dynamic";

export const metadata = {
  title: "Admin · Edit post",
};

export default async function EditPost({
  params,
  searchParams,
}: {
  params: Promise<{ slug: string }>;
  searchParams: Promise<{ error?: string }>;
}) {
  if (!(await isAuthenticated())) redirect("/admin/login");
  const { slug } = await params;
  const { error } = await searchParams;
  const blog = await getBlog(slug);
  if (!blog) notFound();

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
          <h1 className="font-display text-4xl mt-3">Edit post</h1>
        </div>

        <form
          action={`/api/blogs/${blog.slug}`}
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
              defaultValue={blog.title}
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
              defaultValue={blog.cover ?? ""}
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
              defaultValue={blog.content}
              className="w-full px-4 py-3 rounded-xl bg-background border border-border focus:border-foreground/30 focus:outline-none font-mono text-sm leading-relaxed"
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
              Save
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
