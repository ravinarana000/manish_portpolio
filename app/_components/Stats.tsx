const stats = [
  { value: "23+", label: "Years in markets", color: "text-root" },
  { value: "5", label: "Industries crossed", color: "text-sacral" },
  { value: "7", label: "Marquee brands served", color: "text-solar" },
  { value: "4", label: "Ventures founded", color: "text-heart" },
  { value: "3", label: "Pro certifications", color: "text-throat" },
  { value: "7", label: "Chakras on the path", color: "text-third-eye" },
  { value: "∞", label: "Devotion", color: "text-crown" },
];

export function Stats() {
  return (
    <section className="relative py-10 border-y border-border bg-surface/60 paper overflow-hidden">
      <div className="mx-auto max-w-6xl px-6 sm:px-10">
        <div className="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-x-4 gap-y-8">
          {stats.map((s) => (
            <div
              key={s.label}
              className="text-center sm:text-left"
            >
              <p
                className={`font-display text-4xl sm:text-5xl leading-none ${s.color}`}
              >
                {s.value}
              </p>
              <p className="text-[10px] tracking-[0.2em] uppercase text-muted mt-2 leading-tight">
                {s.label}
              </p>
            </div>
          ))}
        </div>
      </div>
    </section>
  );
}
