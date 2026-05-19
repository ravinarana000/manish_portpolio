type Accent =
  | "root"
  | "sacral"
  | "solar"
  | "heart"
  | "throat"
  | "third-eye"
  | "crown";

const accentMap: Record<Accent, { text: string; bg: string }> = {
  root: { text: "text-root", bg: "bg-root" },
  sacral: { text: "text-sacral", bg: "bg-sacral" },
  solar: { text: "text-solar", bg: "bg-solar" },
  heart: { text: "text-heart", bg: "bg-heart" },
  throat: { text: "text-throat", bg: "bg-throat" },
  "third-eye": { text: "text-third-eye", bg: "bg-third-eye" },
  crown: { text: "text-crown", bg: "bg-crown" },
};

export function SectionHeading({
  eyebrow,
  title,
  italicWord,
  accent = "solar",
}: {
  eyebrow: string;
  title: string;
  italicWord?: string;
  accent?: Accent;
}) {
  const { text, bg } = accentMap[accent];
  return (
    <div className="mb-14">
      <div className="flex items-center gap-3 mb-5">
        <span className={`h-px w-8 ${bg}`} />
        <span className={`text-xs tracking-[0.3em] uppercase ${text}`}>
          {eyebrow}
        </span>
      </div>
      <h2 className="font-display text-4xl sm:text-5xl md:text-6xl leading-[1.05] tracking-tight max-w-3xl">
        {italicWord ? (
          <>
            {title.split(italicWord)[0]}
            <span className={`italic ${text}`}>{italicWord}</span>
            {title.split(italicWord)[1]}
          </>
        ) : (
          title
        )}
      </h2>
    </div>
  );
}
