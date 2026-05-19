import { MongoClient } from "mongodb";
import bcrypt from "bcryptjs";
import { readFileSync } from "node:fs";
import path from "node:path";

const envPath = path.resolve(process.cwd(), ".env.local");
try {
  const content = readFileSync(envPath, "utf-8");
  for (const line of content.split(/\r?\n/)) {
    const m = line.match(/^\s*([A-Z0-9_]+)\s*=\s*(.*)\s*$/);
    if (m && !process.env[m[1]]) process.env[m[1]] = m[2];
  }
} catch {}

const uri = process.env.MONGODB_URI || "mongodb://localhost:27017";
const dbName = process.env.MONGODB_DB || "manish_goyalz";

const email = process.argv[2] || "manishgoyalz@gmail.com";
const password = process.argv[3] || "12345678";

const client = new MongoClient(uri);
try {
  await client.connect();
  const db = client.db(dbName);
  const users = db.collection("users");
  await users.createIndex({ email: 1 }, { unique: true });
  const passwordHash = await bcrypt.hash(password, 10);
  const normalized = email.toLowerCase().trim();
  const result = await users.updateOne(
    { email: normalized },
    {
      $set: { email: normalized, passwordHash },
      $setOnInsert: { createdAt: new Date() },
    },
    { upsert: true }
  );
  const action = result.upsertedCount ? "Created" : "Updated";
  console.log(`${action} user ${normalized} in ${dbName}.users`);
} finally {
  await client.close();
}
