import { NextResponse } from "next/server";
import { revalidatePath } from "next/cache";
import { createBlog } from "@/app/_lib/blogs";
import { isAuthenticated } from "@/app/_lib/auth";

export async function POST(request: Request) {
  if (!(await isAuthenticated())) {
    return NextResponse.redirect(new URL("/admin/login", request.url), {
      status: 303,
    });
  }
  const form = await request.formData();
  const title = String(form.get("title") || "").trim();
  const content = String(form.get("content") || "");
  const cover = String(form.get("cover") || "").trim();
  if (!title || !content) {
    return NextResponse.redirect(new URL("/admin/new?error=1", request.url), {
      status: 303,
    });
  }
  await createBlog({ title, content, cover });
  revalidatePath("/");
  revalidatePath("/blog");
  return NextResponse.redirect(new URL("/admin", request.url), { status: 303 });
}
