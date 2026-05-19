import { SectionHeading } from "./SectionHeading";

type Era = {
  period: string;
  chapter: string;
  title: string;
  body: string;
  partners?: string[];
  dot: string;
  border: string;
  ring: string;
  text: string;
  glow: string;
};

const eras: Era[] = [
  {
    period: "2002 — 2018",
    chapter: "Chapter One",
    title: "Corporate years across the financial spectrum",
    body: "Sixteen years inside the engine rooms of telecom, insurance, mutual funds, brokerage, and real estate — learning how money, regulation, and trust move at scale.",
    partners: [
      "Reliance Communications",
      "Reliance Life Insurance",
      "Finvasia",
      "Religare Securities",
      "Reconsult Advisory",
    ],
    dot: "bg-root/20",
    border: "border-root",
    ring: "ring-root/40",
    text: "text-root",
    glow: "bg-root/10",
  },
  {
    period: "2019 — 2022",
    chapter: "Chapter Two",
    title: "Dent-o-Paint — first venture, first scars",
    body: "Founded a professional denting and painting service for automotive and industrial machinery. A hands-on apprenticeship in operations, clients, and grit.",
    partners: ["IndiGo Airlines", "Coca-Cola", "PepsiCo", "Rajindra India"],
    dot: "bg-sacral/20",
    border: "border-sacral",
    ring: "ring-sacral/40",
    text: "text-sacral",
    glow: "bg-sacral/10",
  },
  {
    period: "2023 — 2025",
    chapter: "Chapter Three",
    title: "Buddies Financial Consultant",
    body: "Advisory partner to CLBP System Pvt. Ltd. clients — building investment portfolios across crypto, equities, commodities, and currency markets on a profit-sharing basis.",
    dot: "bg-throat/20",
    border: "border-throat",
    ring: "ring-throat/40",
    text: "text-throat",
    glow: "bg-throat/10",
  },
  {
    period: "2026 →",
    chapter: "Chapter Four",
    title: "Reavon Agritech",
    body: "A pioneer firm bringing organic, premium commercial agri products to affordable shelves — through self-farming, contract farming, and multi-dimensional agro projects.",
    dot: "bg-heart/20",
    border: "border-heart",
    ring: "ring-heart/40",
    text: "text-heart",
    glow: "bg-heart/10",
  },
];

export function Journey() {
  return (
    <section id="journey" className="relative py-28 px-6 sm:px-10">
      <div className="mx-auto max-w-6xl">
        <SectionHeading
          eyebrow="The Journey"
          title="Four chapters, one continuous thread."
          italicWord="continuous"
          accent="heart"
        />

        <ol className="relative">
          <div className="absolute left-3 sm:left-5 top-2 bottom-2 w-0.5 divider-rainbow opacity-50" />

          {eras.map((era, i) => (
            <li
              key={era.period}
              className="relative pl-12 sm:pl-20 pb-16 last:pb-0"
            >
              <span
                className={`absolute left-0 top-1.5 h-7 w-7 sm:h-11 sm:w-11 rounded-full border-2 ${era.border} ${era.dot} ring-4 ${era.ring} flex items-center justify-center font-mono text-[10px] sm:text-xs ${era.text}`}
              >
                {String(i + 1).padStart(2, "0")}
              </span>

              <div
                className={`relative p-6 sm:p-8 rounded-3xl bg-surface/60 border border-border hover:border-foreground/20 transition-colors overflow-hidden`}
              >
                <div
                  className={`absolute -top-20 -right-20 w-64 h-64 rounded-full ${era.glow} blur-3xl pointer-events-none`}
                />
                <div className="relative">
                  <div className="flex flex-wrap items-baseline gap-x-4 gap-y-1 mb-3">
                    <span className="font-mono text-xs tracking-[0.2em] uppercase text-muted">
                      {era.chapter}
                    </span>
                    <span className={`font-mono text-xs ${era.text}`}>
                      {era.period}
                    </span>
                  </div>

                  <h3 className="font-display text-2xl sm:text-3xl leading-tight mb-4 max-w-2xl">
                    {era.title}
                  </h3>
                  <p className="text-foreground/70 max-w-2xl leading-relaxed">
                    {era.body}
                  </p>

                  {era.partners && (
                    <ul className="mt-5 flex flex-wrap gap-2">
                      {era.partners.map((p) => (
                        <li
                          key={p}
                          className={`text-xs px-3 py-1.5 rounded-full border border-border bg-background/40 text-foreground/80 hover:${era.text} transition-colors`}
                        >
                          {p}
                        </li>
                      ))}
                    </ul>
                  )}
                </div>
              </div>
            </li>
          ))}
        </ol>
      </div>
    </section>
  );
}
