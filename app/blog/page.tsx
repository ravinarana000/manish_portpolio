import Link from "next/link";
import { listBlogs } from "@/app/_lib/blogs";
import { Nav } from "@/app/_components/Nav";
import { Footer } from "@/app/_components/Footer";

export const dynamic = "force-dynamic";

export const metadata = {
  title: "Writings — Manish Goyalz",
  description: "Notes, essays, and reflections.",
};

function formatDate(iso: string) {
  return new Date(iso).toLocaleDateString("en-US", {
    year: "numeric",
    month: "long",
    day: "numeric",
  });
}

function excerpt(content: string, max = 180) {
  const text = content.replace(/\s+/g, " ").trim();
  return text.length > max ? text.slice(0, max).trimEnd() + "…" : text;
}

export default async function BlogIndex() {
  const blogs = await listBlogs();

  return (
    <>
      <Nav />
      <main className="pt-28 pb-24 px-6 sm:px-10">
        <div className="mx-auto max-w-5xl">
          <div className="mb-14">
            <div className="flex items-center gap-3 mb-5">
              <span className="h-px w-8 bg-third-eye" />
              <span className="text-xs tracking-[0.3em] uppercase text-third-eye">
                Writings
              </span>
            </div>
            <h1 className="font-display text-4xl sm:text-5xl md:text-6xl leading-[1.05] tracking-tight">
              Notes &amp; <span className="italic text-third-eye">essays</span>.
            </h1>
          </div>

          {blogs.length === 0 ? (
            <p className="text-muted">No posts yet — check back soon.</p>
          ) : (
            <div className="grid md:grid-cols-2 gap-5">
              {blogs.map((b) => (
                <Link
                  key={b.slug}
                  href={`/blog/${b.slug}`}
                  target="_blank"
                  className="group block bg-surface border border-border rounded-3xl overflow-hidden hover:shadow-xl hover:shadow-foreground/5 transition-all"
                >
                  {b.cover && (
                    // eslint-disable-next-line @next/next/no-img-element
                    <img
                      src={b.cover}
                      alt=""
                      className="w-full aspect-[16/9] object-cover"
                    />
                  )}
                  <div className="p-7">
                    <p className="text-xs tracking-[0.2em] uppercase text-muted mb-3">
                      {formatDate(b.date)}
                    </p>
                    <h2 className="font-display text-2xl sm:text-3xl leading-tight mb-3 group-hover:text-third-eye transition-colors">
                      {b.title}
                    </h2>
                    <p className="text-sm text-foreground/70 leading-relaxed">
                      {excerpt(b.content)}
                    </p>
                  </div>
                </Link>
              ))}
            </div>
          )}
        </div>
      </main>
      <Footer />
    </>
  );
}
