import { NextResponse } from "next/server";
import { revalidatePath } from "next/cache";
import { deleteBlog, updateBlog } from "@/app/_lib/blogs";
import { isAuthenticated } from "@/app/_lib/auth";

function revalidateAll(slug: string) {
  revalidatePath("/");
  revalidatePath("/blog");
  revalidatePath(`/blog/${slug}`);
}

export async function POST(
  request: Request,
  { params }: { params: Promise<{ slug: string }> }
) {
  if (!(await isAuthenticated())) {
    return NextResponse.redirect(new URL("/admin/login", request.url), {
      status: 303,
    });
  }
  const { slug } = await params;
  const form = await request.formData();
  const intent = String(form.get("_intent") || "update");

  if (intent === "delete") {
    await deleteBlog(slug);
    revalidateAll(slug);
    return NextResponse.redirect(new URL("/admin", request.url), {
      status: 303,
    });
  }

  const title = String(form.get("title") || "").trim();
  const content = String(form.get("content") || "");
  const cover = String(form.get("cover") || "").trim();
  if (!title || !content) {
    return NextResponse.redirect(
      new URL(`/admin/edit/${slug}?error=1`, request.url),
      { status: 303 }
    );
  }
  await updateBlog(slug, { title, content, cover });
  revalidateAll(slug);
  return NextResponse.redirect(new URL("/admin", request.url), { status: 303 });
}
