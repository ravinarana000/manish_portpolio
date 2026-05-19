import { SectionHeading } from "./SectionHeading";

const academic = [
  {
    title: "M.B.A.",
    subtitle: "International Marketing & Finance",
    status: "Completed",
    accent: "completed" as const,
  },
  {
    title: "Certified Financial Planner",
    subtitle: "CFP — Comprehensive Wealth Practice",
    status: "Pursuing",
    accent: "pursuing" as const,
  },
];

const professional = [
  {
    code: "NISM",
    name: "Securities Markets Certification",
    detail: "Stock, Commodity & Currency Trading",
    color: "text-throat",
    bg: "bg-throat/15",
    hover: "hover:border-throat/40",
  },
  {
    code: "IRDAI",
    name: "Insurance Certified",
    detail: "Regulatory authority of India",
    color: "text-sacral",
    bg: "bg-sacral/15",
    hover: "hover:border-sacral/40",
  },
  {
    code: "CARDANO",
    name: "Foundations of Blockchain",
    detail: "Certified Practitioner",
    color: "text-crown",
    bg: "bg-crown/15",
    hover: "hover:border-crown/40",
  },
];

export function Credentials() {
  return (
    <section id="credentials" className="relative py-28 px-6 sm:px-10">
      <div className="mx-auto max-w-6xl">
        <SectionHeading
          eyebrow="Credentials"
          title="Disciplined study across finance and the new economy."
          italicWord="finance"
          accent="solar"
        />

        <div className="grid lg:grid-cols-2 gap-12">
          <div>
            <p className="text-xs tracking-[0.3em] uppercase text-muted mb-6">
              Academic
            </p>
            <ul className="space-y-3">
              {academic.map((item) => (
                <li
                  key={item.title}
                  className="group flex items-start justify-between gap-6 p-6 rounded-2xl border border-border bg-surface/60 hover:bg-surface hover:border-solar/40 transition-all"
                >
                  <div>
                    <h3 className="font-display text-2xl">{item.title}</h3>
                    <p className="text-foreground/60 mt-1">{item.subtitle}</p>
                  </div>
                  <span
                    className={`text-xs tracking-wider uppercase px-3 py-1 rounded-full whitespace-nowrap ${
                      item.accent === "pursuing"
                        ? "bg-heart/15 text-heart"
                        : "bg-solar/15 text-solar"
                    }`}
                  >
                    {item.status}
                  </span>
                </li>
              ))}
            </ul>
          </div>

          <div>
            <p className="text-xs tracking-[0.3em] uppercase text-muted mb-6">
              Professional
            </p>
            <ul className="space-y-3">
              {professional.map((item) => (
                <li
                  key={item.code}
                  className={`group flex items-start gap-5 p-6 rounded-2xl border border-border bg-surface/60 hover:bg-surface ${item.hover} transition-all`}
                >
                  <span
                    className={`font-mono text-[10px] tracking-wider px-2.5 py-1 rounded-md whitespace-nowrap mt-0.5 ${item.bg} ${item.color}`}
                  >
                    {item.code}
                  </span>
                  <div>
                    <h3 className="text-lg">{item.name}</h3>
                    <p className="text-foreground/60 text-sm mt-0.5">
                      {item.detail}
                    </p>
                  </div>
                </li>
              ))}
            </ul>
          </div>
        </div>
      </div>
    </section>
  );
}
