import { SectionHeading } from "./SectionHeading";

export function About() {
  return (
    <section id="about" className="relative py-28 px-6 sm:px-10">
      <div className="mx-auto max-w-6xl">
        <SectionHeading
          eyebrow="Vision & Mission"
          title="A premium harvest, made affordable."
          italicWord="affordable"
          accent="sacral"
        />

        <div className="grid md:grid-cols-5 gap-5">
          <article className="md:col-span-3 p-8 sm:p-12 rounded-3xl bg-surface border border-border relative overflow-hidden">
            <div className="absolute -top-24 -right-24 w-72 h-72 rounded-full bg-sacral/30 blur-3xl" />
            <div className="absolute -bottom-24 -left-24 w-64 h-64 rounded-full bg-solar/20 blur-3xl" />
            <div className="relative">
              <p className="inline-block text-xs tracking-[0.3em] uppercase text-sacral mb-6 px-3 py-1 rounded-full bg-sacral/15">
                Vision
              </p>
              <p className="font-display text-3xl sm:text-4xl leading-tight">
                Provision of{" "}
                <span className="italic text-sacral">premium</span> commercial
                agri products at prices the{" "}
                <span className="italic text-solar">everyday household</span>{" "}
                can welcome home.
              </p>
              <p className="mt-8 text-foreground/70 max-w-md">
                Quality should not be the privilege of the few. The promise of
                Reavon Agritech is to close that gap.
              </p>
            </div>
          </article>

          <article className="md:col-span-2 p-8 sm:p-12 rounded-3xl bg-surface border border-border relative overflow-hidden">
            <div className="absolute -bottom-24 -right-24 w-72 h-72 rounded-full bg-heart/30 blur-3xl" />
            <div className="absolute -top-24 -left-24 w-64 h-64 rounded-full bg-throat/20 blur-3xl" />
            <div className="relative">
              <p className="inline-block text-xs tracking-[0.3em] uppercase text-heart mb-6 px-3 py-1 rounded-full bg-heart/15">
                Mission
              </p>
              <p className="font-display text-3xl sm:text-4xl leading-tight">
                Protection of the{" "}
                <span className="italic text-heart">nutritive</span> environment
                among humankind.
              </p>
              <p className="mt-8 text-foreground/70">
                Food, soil, and life — stewarded as one.
              </p>
            </div>
          </article>
        </div>
      </div>
    </section>
  );
}
