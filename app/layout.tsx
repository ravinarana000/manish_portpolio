import type { Metadata } from "next";
import { Geist, Geist_Mono, Instrument_Serif } from "next/font/google";
import "./globals.css";

const geistSans = Geist({
  variable: "--font-geist-sans",
  subsets: ["latin"],
});

const geistMono = Geist_Mono({
  variable: "--font-geist-mono",
  subsets: ["latin"],
});

const instrumentSerif = Instrument_Serif({
  variable: "--font-instrument-serif",
  subsets: ["latin"],
  weight: "400",
  style: ["normal", "italic"],
});

export const metadata: Metadata = {
  title: "Manish Goyalz — Financial Strategist · Agritech Founder · Seeker",
  description:
    "Two decades across telecom, insurance, capital markets, and consulting — now building Reavon Agritech to deliver premium agri products at affordable prices.",
  keywords: [
    "Manish Goyalz",
    "Reavon Agritech",
    "Buddies Financial Consultant",
    "Financial Planner",
    "Agritech Founder",
    "Cardano Blockchain",
  ],
  authors: [{ name: "Manish Goyalz Mumukshu" }],
  openGraph: {
    title: "Manish Goyalz — Portfolio",
    description:
      "Financial strategist, agritech founder, and seeker. Building Reavon Agritech.",
    type: "website",
  },
};

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  return (
    <html
      lang="en"
      className={`${geistSans.variable} ${geistMono.variable} ${instrumentSerif.variable} h-full antialiased`}
    >
      <body className="min-h-full grain">{children}</body>
    </html>
  );
}
 