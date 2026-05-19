import { cookies } from "next/headers";
import { verifyUser } from "./users";

const COOKIE_NAME = "admin_session";

export async function isAuthenticated(): Promise<boolean> {
  const store = await cookies();
  const session = store.get(COOKIE_NAME);
  return Boolean(session?.value);
}

export async function getSessionEmail(): Promise<string | null> {
  const store = await cookies();
  return store.get(COOKIE_NAME)?.value ?? null;
}

export async function setSession(email: string) {
  const store = await cookies();
  store.set(COOKIE_NAME, email, {
    httpOnly: true,
    sameSite: "lax",
    path: "/",
    maxAge: 60 * 60 * 24 * 30,
    secure: process.env.NODE_ENV === "production",
  });
}

export async function clearSession() {
  const store = await cookies();
  store.delete(COOKIE_NAME);
}

export async function authenticate(
  email: string,
  password: string
): Promise<boolean> {
  const user = await verifyUser(email, password);
  return Boolean(user);
}
