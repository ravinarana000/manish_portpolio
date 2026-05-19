import { NextResponse } from "next/server";
import { authenticate, setSession } from "@/app/_lib/auth";

export async function POST(request: Request) {
  const form = await request.formData();
  const email = String(form.get("email") || "").trim();
  const password = String(form.get("password") || "");
  if (!email || !password || !(await authenticate(email, password))) {
    return NextResponse.redirect(
      new URL("/admin/login?error=1", request.url),
      { status: 303 }
    );
  }
  await setSession(email.toLowerCase());
  return NextResponse.redirect(new URL("/admin", request.url), { status: 303 });
}
