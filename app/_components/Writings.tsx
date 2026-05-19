import Link from "next/link";
import { listBlogs } from "@/app/_lib/blogs";
import { SectionHeading } from "./SectionHeading";

function formatDate(iso: string) {
  return new Date(iso).toLocaleDateString("en-US", {
    year: "numeric",
    month: "short",
    day: "numeric",
  });
}

function excerpt(content: string, max = 140) {
  const text = content.replace(/\s+/g, " ").trim();
  return text.length > max ? text.slice(0, max).trimEnd() + "…" : text;
}

export async function Writings() {
  const blogs = await listBlogs();
  if (blogs.length === 0) return null;

  return (
    <section id="writings" className="relative py-28 px-6 sm:px-10">
      <div className="mx-auto max-w-6xl">
        <SectionHeading
          eyebrow="Writings"
          title="Notes and reflections."
          italicWord="reflections"
          accent="third-eye"
        />

        <div className="grid md:grid-cols-3 gap-5">
          {blogs.map((b) => (
            <Link
              key={b.slug}
              href={`/blog/${b.slug}`}
              target="_blank"
              className="group block bg-surface border border-border rounded-3xl overflow-hidden hover:shadow-xl hover:shadow-foreground/5 transition-all"
            >
              {b.cover ? (
                // eslint-disable-next-line @next/next/no-img-element
                <img
                  src={b.cover}
                  alt=""
                  className="w-full aspect-[16/10] object-cover"
                />
              ) : (
                <div className="w-full aspect-[16/10] bg-aurora" />
              )}
              <div className="p-6">
                <p className="text-xs tracking-[0.2em] uppercase text-muted mb-2">
                  {formatDate(b.date)}
                </p>
                <h3 className="font-display text-2xl leading-tight mb-2 group-hover:text-third-eye transition-colors">
                  {b.title}
                </h3>
                <p className="text-sm text-foreground/70 leading-relaxed">
                  {excerpt(b.content)}
                </p>
              </div>
            </Link>
          ))}
        </div>

      </div>
    </section>
  );
}
