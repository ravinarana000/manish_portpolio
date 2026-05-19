import { SectionHeading } from "./SectionHeading";

const pillars = [
  {
    title: "Self farming",
    body: "Owned land, owned standards. The cleanest input the soil can give.",
    color: "text-heart",
    glow: "bg-heart/15",
    border: "hover:border-heart/40",
  },
  {
    title: "Contract farming",
    body: "Partnering with farmers under a fair, premium-quality protocol.",
    color: "text-solar",
    glow: "bg-solar/15",
    border: "hover:border-solar/40",
  },
  {
    title: "Multi-dimensional projects",
    body: "Commercial agro projects designed to multiply value across the supply chain.",
    color: "text-throat",
    glow: "bg-throat/15",
    border: "hover:border-throat/40",
  },
];

export function Reavon() {
  return (
    <section id="reavon" className="relative py-28 px-6 sm:px-10">
      <div className="absolute inset-x-0 top-20 bottom-20 bg-aurora opacity-30 pointer-events-none rounded-[4rem]" />

      <div className="relative mx-auto max-w-6xl">
        <SectionHeading
          eyebrow="Featured Venture · 2026 →"
          title="Reavon Agritech."
          italicWord="Reavon"
          accent="heart"
        />

        <div className="grid lg:grid-cols-12 gap-5">
          <div className="lg:col-span-7 p-8 sm:p-12 rounded-3xl bg-surface border border-border relative overflow-hidden">
            <div className="absolute -top-32 -right-32 w-96 h-96 rounded-full bg-heart/25 blur-3xl" />
            <div className="absolute -bottom-32 -left-32 w-80 h-80 rounded-full bg-solar/20 blur-3xl" />
            <p className="relative font-display text-3xl sm:text-4xl leading-tight">
              A pioneer firm providing{" "}
              <span className="italic text-heart">organic</span>,{" "}
              <span className="italic text-solar">premium</span> commercial
              agro products at prices that respect the household budget.
            </p>
            <p className="relative mt-8 text-foreground/70 max-w-xl leading-relaxed">
              The developmental program rests on three pillars — vertically
              integrated, deliberately patient, and designed to outlast trends.
            </p>
          </div>

          <div className="lg:col-span-5 p-8 sm:p-10 rounded-3xl border-2 border-heart/30 bg-gradient-to-br from-heart/10 via-solar/5 to-throat/10 relative overflow-hidden">
            <div className="absolute -bottom-20 -right-20 w-56 h-56 rounded-full bg-heart/20 blur-3xl" />
            <p className="relative text-xs tracking-[0.3em] uppercase text-heart mb-3">
              The Triangle
            </p>
            <p className="relative font-display text-2xl sm:text-3xl leading-tight">
              <span className="text-solar">Premium quality.</span>{" "}
              <span className="text-heart">Affordable price.</span>{" "}
              <span className="text-throat">Nutritive integrity.</span>
            </p>
            <p className="relative text-foreground/70 mt-6 text-sm leading-relaxed">
              Every food system claims this triangle. Few honour it. Reavon is
              built so that all three can hold at once.
            </p>
          </div>
        </div>

        <div className="grid md:grid-cols-3 gap-5 mt-5">
          {pillars.map((p, i) => (
            <article
              key={p.title}
              className={`p-7 rounded-2xl bg-surface border border-border ${p.border} transition-colors relative overflow-hidden`}
            >
              <div
                className={`absolute -top-16 -right-16 w-40 h-40 rounded-full ${p.glow} blur-2xl pointer-events-none`}
              />
              <div className="relative">
                <span className={`font-mono text-xs ${p.color}`}>0{i + 1}</span>
                <h3 className="font-display text-2xl mt-3 mb-3">{p.title}</h3>
                <p className="text-foreground/70 text-sm leading-relaxed">
                  {p.body}
                </p>
              </div>
            </article>
          ))}
        </div>
      </div>
    </section>
  );
}
