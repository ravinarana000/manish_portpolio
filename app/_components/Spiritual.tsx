import { SectionHeading } from "./SectionHeading";

const chakras = [
  {
    name: "Muladhar",
    english: "Root",
    meaning: "Ground of being",
    dot: "bg-root",
    text: "text-root",
    glow: "#e11d48",
  },
  {
    name: "Svadhisthana",
    english: "Sacral",
    meaning: "Wellspring",
    dot: "bg-sacral",
    text: "text-sacral",
    glow: "#ea580c",
  },
  {
    name: "Manipura",
    english: "Solar",
    meaning: "Inner fire",
    dot: "bg-solar",
    text: "text-solar",
    glow: "#d97706",
  },
  {
    name: "Anahata",
    english: "Heart",
    meaning: "Compassion",
    dot: "bg-heart",
    text: "text-heart",
    glow: "#15803d",
  },
  {
    name: "Vishuddha",
    english: "Throat",
    meaning: "Pure expression",
    dot: "bg-throat",
    text: "text-throat",
    glow: "#0e7490",
  },
  {
    name: "Ajna",
    english: "Third Eye",
    meaning: "Inner sight",
    dot: "bg-third-eye",
    text: "text-third-eye",
    glow: "#4f46e5",
  },
  {
    name: "Sahasrara",
    english: "Crown",
    meaning: "Kingdom of God",
    dot: "bg-crown",
    text: "text-crown",
    glow: "#c026d3",
  },
];

export function Spiritual() {
  return (
    <section id="dharma" className="relative py-28 px-6 sm:px-10">
      <div className="mx-auto max-w-6xl">
        <SectionHeading
          eyebrow="Spiritual Ambitions"
          title="My God is my goal."
          italicWord="God"
          accent="crown"
        />

        <div className="grid lg:grid-cols-12 gap-5 items-start">
          <div className="lg:col-span-7 p-8 sm:p-12 rounded-3xl bg-surface border border-border relative overflow-hidden shadow-sm">
            <div className="absolute -top-24 -left-24 w-80 h-80 rounded-full bg-crown/20 blur-3xl" />
            <div className="absolute -bottom-24 -right-24 w-72 h-72 rounded-full bg-third-eye/20 blur-3xl" />
            <p className="relative font-display text-2xl sm:text-3xl leading-relaxed">
              Through the{" "}
              <span className="italic text-rainbow font-medium">Beyond Universe</span>{" "}
              program — a churning of the body, just as the gods churned the
              ocean of milk in{" "}
              <span className="italic text-third-eye">
                Ksheer Sagar Manthan
              </span>{" "}
              to bring forth the nectar of immortality.
            </p>
            <p className="relative mt-8 text-foreground/75 leading-relaxed text-lg">
              The practice is the inner travel of the{" "}
              <em className="text-solar not-italic font-medium">Aatma</em> —
              from the root{" "}
              <em className="text-root not-italic font-medium">Muladhar</em>{" "}
              chakra, rising through every centre, until it reaches the{" "}
              <em className="text-crown not-italic font-medium">Crown</em>, and
              from there makes its way to the kingdom of God —{" "}
              <em className="text-rainbow not-italic font-medium">
                Parampita
              </em>
              .
            </p>
          </div>

          <div className="lg:col-span-5 p-8 sm:p-10 rounded-3xl border border-border bg-surface relative overflow-hidden shadow-sm">
            <div className="absolute inset-x-0 top-0 h-1 divider-rainbow" />
            <p className="text-xs tracking-[0.3em] uppercase text-rainbow mb-6 font-medium">
              The seven stations
            </p>
            <ol className="space-y-4">
              {chakras.map((c, i) => (
                <li key={c.name} className="flex items-center gap-4 group">
                  <span className="font-mono text-[10px] text-muted w-5">
                    0{i + 1}
                  </span>
                  <span
                    className={`h-3 w-3 rounded-full ${c.dot} group-hover:scale-150 transition-transform`}
                    style={{
                      boxShadow: `0 0 14px ${c.glow}`,
                    }}
                  />
                  <span className="flex-1 flex items-baseline justify-between gap-2">
                    <span className={`font-display text-lg ${c.text}`}>
                      {c.name}
                    </span>
                    <span className="text-xs text-muted">{c.meaning}</span>
                  </span>
                </li>
              ))}
            </ol>
          </div>
        </div>

        <p className="mt-10 font-display italic text-xl sm:text-2xl text-foreground/65 max-w-3xl">
          &ldquo;Here we practice the travelling of Aatma from{" "}
          <span className="text-root not-italic">Muladhar</span> to{" "}
          <span className="text-crown not-italic">Crown</span> — and then, the
          way to <span className="text-rainbow not-italic">Parampita</span>.
          &rdquo;
        </p>
      </div>
    </section>
  );
}
