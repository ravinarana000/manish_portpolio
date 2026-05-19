import Link from "next/link";
import { notFound } from "next/navigation";
import type { Metadata } from "next";
import { getBlog, listBlogs } from "@/app/_lib/blogs";
import { Nav } from "@/app/_components/Nav";
import { Footer } from "@/app/_components/Footer";

export const dynamic = "force-dynamic";

function formatDate(iso: string) {
  return new Date(iso).toLocaleDateString("en-US", {
    year: "numeric",
    month: "long",
    day: "numeric",
  });
}

export async function generateMetadata({
  params,
}: {
  params: Promise<{ slug: string }>;
}): Promise<Metadata> {
  const { slug } = await params;
  const blog = await getBlog(slug);
  if (!blog) return { title: "Not found" };
  return {
    title: `${blog.title} — Manish Goyalz`,
    description: blog.content.replace(/\s+/g, " ").trim().slice(0, 160),
  };
}

export default async function BlogDetail({
  params,
}: {
  params: Promise<{ slug: string }>;
}) {
  const { slug } = await params;
  const blog = await getBlog(slug);
  if (!blog) notFound();

  const all = await listBlogs();
  const others = all.filter((b) => b.slug !== blog.slug).slice(0, 3);

  const paragraphs = blog.content.split(/\n{2,}/).map((p) => p.trim()).filter(Boolean);

  return (
    <>
      <Nav />
      <main className="pt-28 pb-24 px-6 sm:px-10">
        <article className="mx-auto max-w-2xl">
          <Link
            href="/blog"
            className="text-sm text-muted hover:text-foreground transition-colors"
          >
            ← All writings
          </Link>
          <header className="mt-6 mb-10">
            <p className="text-xs tracking-[0.3em] uppercase text-third-eye mb-4">
              {formatDate(blog.date)}
            </p>
            <h1 className="font-display text-4xl sm:text-5xl md:text-6xl leading-[1.05] tracking-tight">
              {blog.title}
            </h1>
          </header>

          {blog.cover && (
            // eslint-disable-next-line @next/next/no-img-element
            <img
              src={blog.cover}
              alt=""
              className="w-full aspect-[16/9] object-cover rounded-3xl mb-10"
            />
          )}

          <div className="prose-custom">
            {paragraphs.map((p, i) => (
              <p
                key={i}
                className="font-display text-xl sm:text-2xl leading-relaxed text-foreground/90 mb-6 whitespace-pre-wrap"
              >
                {p}
              </p>
            ))}
          </div>
        </article>

        {others.length > 0 && (
          <section className="mx-auto max-w-5xl mt-24 pt-14 border-t border-border">
            <p className="text-xs tracking-[0.3em] uppercase text-muted mb-8">
              Keep reading
            </p>
            <div className="grid md:grid-cols-3 gap-5">
              {others.map((b) => (
                <Link
                  key={b.slug}
                  href={`/blog/${b.slug}`}
                  className="block bg-surface border border-border rounded-2xl p-6 hover:shadow-md hover:shadow-foreground/5 transition-shadow"
                >
                  <p className="text-xs text-muted mb-2">{formatDate(b.date)}</p>
                  <p className="font-display text-xl leading-tight">{b.title}</p>
                </Link>
              ))}
            </div>
          </section>
        )}
      </main>
      <Footer />
    </>
  );
}
