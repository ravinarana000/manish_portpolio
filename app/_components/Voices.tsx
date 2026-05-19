import { SectionHeading } from "./SectionHeading";

const voices = [
  {
    quote:
      "He treats a portfolio the way a farmer treats his soil — gently, patiently, and with an eye on the next decade, not the next quarter.",
    author: "Client",
    role: "CLBP System Pvt. Ltd.",
    accent: "text-throat",
    chip: "bg-throat/15 text-throat",
  },
  {
    quote:
      "Manish ran our paint floor like a balance sheet. Cleanest discipline I have seen in industrial finishing — and a partner who never short-changed the work.",
    author: "Procurement Lead",
    role: "Aviation Client",
    accent: "text-sacral",
    chip: "bg-sacral/15 text-sacral",
  },
  {
    quote:
      "There is a steadiness to him that you only meet in someone who has spent years in his own inner laboratory. The Beyond Universe practice shows.",
    author: "Practitioner",
    role: "Beyond Universe Circle",
    accent: "text-crown",
    chip: "bg-crown/15 text-crown",
  },
];

export function Voices() {
  return (
    <section id="voices" className="relative py-28 px-6 sm:px-10">
      <div className="mx-auto max-w-6xl">
        <SectionHeading
          eyebrow="Voices"
          title="What collaborators say."
          italicWord="collaborators"
          accent="sacral"
        />

        <div className="grid md:grid-cols-3 gap-5">
          {voices.map((v, i) => (
            <article
              key={i}
              className="relative p-8 rounded-3xl bg-surface border border-border hover:shadow-xl hover:shadow-foreground/5 transition-all overflow-hidden flex flex-col"
            >
              <div
                className={`absolute top-6 right-6 font-display text-7xl leading-none opacity-15 ${v.accent}`}
                aria-hidden
              >
                &ldquo;
              </div>
              <p className="relative font-display text-xl sm:text-2xl leading-snug text-foreground/90 mb-8 flex-1">
                {v.quote}
              </p>
              <div className="relative flex items-center gap-4 pt-5 border-t border-border">
                <div
                  className={`h-10 w-10 rounded-full ${v.chip} flex items-center justify-center font-display text-lg`}
                >
                  {v.author[0]}
                </div>
                <div>
                  <p className="text-sm font-medium">{v.author}</p>
                  <p className="text-xs text-muted">{v.role}</p>
                </div>
              </div>
            </article>
          ))}
        </div>

        <p className="text-center mt-10 text-xs tracking-[0.25em] uppercase text-muted">
          Illustrative placeholders — to be replaced with verified testimonials
        </p>
      </div>
    </section>
  );
}
