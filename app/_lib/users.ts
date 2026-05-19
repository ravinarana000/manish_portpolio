import bcrypt from "bcryptjs";
import { getDb } from "./mongodb";

export type User = {
  email: string;
  passwordHash: string;
  createdAt: Date;
};

async function collection() {
  const db = await getDb();
  const users = db.collection<User>("users");
  await users.createIndex({ email: 1 }, { unique: true });
  return users;
}

export async function findUserByEmail(email: string): Promise<User | null> {
  const c = await collection();
  return c.findOne({ email: email.toLowerCase().trim() });
}

export async function verifyUser(
  email: string,
  password: string
): Promise<User | null> {
  const user = await findUserByEmail(email);
  if (!user) return null;
  const ok = await bcrypt.compare(password, user.passwordHash);
  return ok ? user : null;
}

export async function createUser(
  email: string,
  password: string
): Promise<User> {
  const c = await collection();
  const passwordHash = await bcrypt.hash(password, 10);
  const user: User = {
    email: email.toLowerCase().trim(),
    passwordHash,
    createdAt: new Date(),
  };
  await c.insertOne(user);
  return user;
}

export async function upsertUser(
  email: string,
  password: string
): Promise<User> {
  const c = await collection();
  const normalized = email.toLowerCase().trim();
  const passwordHash = await bcrypt.hash(password, 10);
  await c.updateOne(
    { email: normalized },
    {
      $set: { email: normalized, passwordHash },
      $setOnInsert: { createdAt: new Date() },
    },
    { upsert: true }
  );
  const user = await c.findOne({ email: normalized });
  return user!;
}
