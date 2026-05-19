import { SectionHeading } from "./SectionHeading";

const principles = [
  {
    n: "01",
    title: "Long horizons",
    body: "Capital markets reward patience. Farms reward patience. So does the path inward. The good things compound on the same timescale.",
    color: "text-root",
    bg: "bg-root/10",
    border: "border-root/30",
  },
  {
    n: "02",
    title: "Honest abundance",
    body: "Premium quality should not be the privilege of the few. The promise is to widen the gate, not narrow it — across investments, food, and counsel.",
    color: "text-sacral",
    bg: "bg-sacral/10",
    border: "border-sacral/30",
  },
  {
    n: "03",
    title: "Body as instrument",
    body: "The Beyond Universe program is built on a simple premise — the body is the only laboratory we have. Ksheer Sagar Manthan is performed within.",
    color: "text-throat",
    bg: "bg-throat/10",
    border: "border-throat/30",
  },
  {
    n: "04",
    title: "Trust over leverage",
    body: "Profit-sharing, not extraction. Contract farming, not coercion. A discipline that asks the partner to remain a partner long after the trade settles.",
    color: "text-crown",
    bg: "bg-crown/10",
    border: "border-crown/30",
  },
];

export function Philosophy() {
  return (
    <section id="approach" className="relative py-28 px-6 sm:px-10">
      <div className="mx-auto max-w-6xl">
        <SectionHeading
          eyebrow="Approach"
          title="Four principles that run through every chapter."
          italicWord="every chapter"
          accent="third-eye"
        />

        <div className="grid sm:grid-cols-2 gap-5">
          {principles.map((p) => (
            <article
              key={p.n}
              className={`group relative p-8 sm:p-10 rounded-3xl bg-surface border border-border hover:${p.border} transition-all overflow-hidden`}
            >
              <div
                className={`absolute -top-20 -right-20 w-56 h-56 rounded-full ${p.bg} blur-3xl opacity-60 group-hover:opacity-100 transition-opacity`}
              />
              <div className="relative">
                <div className="flex items-center gap-4 mb-5">
                  <span
                    className={`font-mono text-xs ${p.color} px-2.5 py-1 rounded-md ${p.bg}`}
                  >
                    {p.n}
                  </span>
                  <span className={`h-px flex-1 ${p.bg}`} />
                </div>
                <h3 className="font-display text-3xl sm:text-4xl mb-4 leading-tight">
                  {p.title}
                </h3>
                <p className="text-foreground/70 leading-relaxed">{p.body}</p>
              </div>
            </article>
          ))}
        </div>
      </div>
    </section>
  );
}
