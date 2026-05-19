import { promises as fs } from "node:fs";
import path from "node:path";

export type Blog = {
  slug: string;
  title: string;
  cover?: string;
  content: string;
  date: string;
};

const FILE = path.join(process.cwd(), "data", "blogs.json");

async function readAll(): Promise<Blog[]> {
  try {
    const raw = await fs.readFile(FILE, "utf-8");
    const data = JSON.parse(raw);
    return Array.isArray(data) ? data : [];
  } catch (err: unknown) {
    if ((err as NodeJS.ErrnoException).code === "ENOENT") return [];
    throw err;
  }
}

async function writeAll(blogs: Blog[]) {
  await fs.mkdir(path.dirname(FILE), { recursive: true });
  await fs.writeFile(FILE, JSON.stringify(blogs, null, 2), "utf-8");
}

export async function listBlogs(): Promise<Blog[]> {
  const blogs = await readAll();
  return blogs.sort((a, b) => b.date.localeCompare(a.date));
}

export async function getBlog(slug: string): Promise<Blog | null> {
  const blogs = await readAll();
  return blogs.find((b) => b.slug === slug) ?? null;
}

export function slugify(input: string): string {
  return input
    .toLowerCase()
    .trim()
    .replace(/[^\w\s-]/g, "")
    .replace(/\s+/g, "-")
    .replace(/-+/g, "-")
    .slice(0, 80);
}

export async function createBlog(input: {
  title: string;
  content: string;
  cover?: string;
}): Promise<Blog> {
  const blogs = await readAll();
  const base = slugify(input.title) || `post-${Date.now()}`;
  let slug = base;
  let i = 2;
  while (blogs.some((b) => b.slug === slug)) {
    slug = `${base}-${i++}`;
  }
  const blog: Blog = {
    slug,
    title: input.title.trim(),
    cover: input.cover?.trim() || undefined,
    content: input.content,
    date: new Date().toISOString(),
  };
  blogs.push(blog);
  await writeAll(blogs);
  return blog;
}

export async function updateBlog(
  slug: string,
  input: { title: string; content: string; cover?: string }
): Promise<Blog | null> {
  const blogs = await readAll();
  const idx = blogs.findIndex((b) => b.slug === slug);
  if (idx === -1) return null;
  blogs[idx] = {
    ...blogs[idx],
    title: input.title.trim(),
    cover: input.cover?.trim() || undefined,
    content: input.content,
  };
  await writeAll(blogs);
  return blogs[idx];
}

export async function deleteBlog(slug: string): Promise<boolean> {
  const blogs = await readAll();
  const next = blogs.filter((b) => b.slug !== slug);
  if (next.length === blogs.length) return false;
  await writeAll(next);
  return true;
}
