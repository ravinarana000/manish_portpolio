import Link from "next/link";
import { redirect } from "next/navigation";
import { isAuthenticated } from "@/app/_lib/auth";
import { listBlogs } from "@/app/_lib/blogs";

export const dynamic = "force-dynamic";

export const metadata = {
  title: "Admin · Blogs",
};

function formatDate(iso: string) {
  return new Date(iso).toLocaleDateString("en-US", {
    year: "numeric",
    month: "short",
    day: "numeric",
  });
}

export default async function AdminHome() {
  if (!(await isAuthenticated())) redirect("/admin/login");
  const blogs = await listBlogs();

  return (
    <main className="min-h-screen px-6 sm:px-10 py-16">
      <div className="mx-auto max-w-4xl">
        <div className="flex items-end justify-between mb-10 gap-4 flex-wrap">
          <div>
            <p className="text-xs tracking-[0.3em] uppercase text-muted mb-2">
              Admin
            </p>
            <h1 className="font-display text-4xl sm:text-5xl">Blog posts</h1>
          </div>
          <div className="flex items-center gap-2">
            <Link
              href="/admin/new"
              className="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-white font-medium bg-gradient-to-r from-sacral via-solar to-crown hover:opacity-90 transition-opacity text-sm"
            >
              + New post
            </Link>
            <form action="/api/auth/logout" method="POST">
              <button
                type="submit"
                className="text-sm px-4 py-2 rounded-full border border-border hover:border-foreground/30 transition-colors"
              >
                Logout
              </button>
            </form>
          </div>
        </div>

        {blogs.length === 0 ? (
          <div className="bg-surface border border-border rounded-3xl p-12 text-center">
            <p className="text-muted mb-4">No posts yet.</p>
            <Link
              href="/admin/new"
              className="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-sm bg-foreground text-background hover:opacity-90 transition-opacity"
            >
              Create your first post
            </Link>
          </div>
        ) : (
          <ul className="space-y-3">
            {blogs.map((b) => (
              <li
                key={b.slug}
                className="bg-surface border border-border rounded-2xl px-5 py-4 flex items-center justify-between gap-4 hover:shadow-md hover:shadow-foreground/5 transition-shadow"
              >
                <div className="min-w-0 flex-1">
                  <p className="font-display text-xl truncate">{b.title}</p>
                  <p className="text-xs text-muted mt-0.5">
                    {formatDate(b.date)} · /blog/{b.slug}
                  </p>
                </div>
                <div className="flex items-center gap-2 shrink-0">
                  <Link
                    href={`/blog/${b.slug}`}
                    target="_blank"
                    className="text-sm px-3 py-1.5 rounded-full border border-border hover:border-foreground/30 transition-colors"
                  >
                    View
                  </Link>
                  <Link
                    href={`/admin/edit/${b.slug}`}
                    className="text-sm px-3 py-1.5 rounded-full border border-border hover:border-foreground/30 transition-colors"
                  >
                    Edit
                  </Link>
                  <form action={`/api/blogs/${b.slug}`} method="POST">
                    <input type="hidden" name="_intent" value="delete" />
                    <button
                      type="submit"
                      className="text-sm px-3 py-1.5 rounded-full border border-border text-root hover:border-root/40 transition-colors"
                    >
                      Delete
                    </button>
                  </form>
                </div>
              </li>
            ))}
          </ul>
        )}
      </div>
    </main>
  );
}
