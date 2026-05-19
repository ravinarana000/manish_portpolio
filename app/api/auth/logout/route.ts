import { NextResponse } from "next/server";
import { clearSession } from "@/app/_lib/auth";

export async function POST(request: Request) {
  await clearSession();
  const url = new URL("/admin/login", request.url);
  return NextResponse.redirect(url, { status: 303 });
}
