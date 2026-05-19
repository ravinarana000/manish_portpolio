import { Nav } from "./_components/Nav";
import { Hero } from "./_components/Hero";
import { Stats } from "./_components/Stats";
import { About } from "./_components/About";
import { Philosophy } from "./_components/Philosophy";
import { Credentials } from "./_components/Credentials";
import { Journey } from "./_components/Journey";
import { Reavon } from "./_components/Reavon";
import { Voices } from "./_components/Voices";
import { Spiritual } from "./_components/Spiritual";
import { Writings } from "./_components/Writings";
import { Contact } from "./_components/Contact";
import { Footer } from "./_components/Footer";

export const dynamic = "force-dynamic";

export default function Home() {
  return (
    <>
      <Nav />
      <main>
        <Hero />
        <Stats />
        <About />
        <Philosophy />
        <Credentials />
        <Journey />
        <Reavon />
        <Voices />
        <Spiritual />
        <Writings />
        <Contact />
      </main>
      <Footer />
    </>
  );
}
