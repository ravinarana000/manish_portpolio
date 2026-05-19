import Image from "next/image";

export function Hero() {
  return (
    <section
      id="top"
      className="relative min-h-screen flex items-center pt-28 pb-20 px-6 sm:px-10 overflow-hidden"
    >
      <div className="absolute inset-0 pointer-events-none">
        <div className="float-slow absolute top-1/4 -left-32 w-[36rem] h-[36rem] rounded-full bg-root/15 blur-[120px]" />
        <div className="float-slower absolute top-10 right-0 w-[30rem] h-[30rem] rounded-full bg-crown/15 blur-[120px]" />
        <div className="float-slow absolute bottom-0 left-1/3 w-[32rem] h-[32rem] rounded-full bg-heart/12 blur-[120px]" />
      </div>

      <div className="relative mx-auto max-w-6xl w-full grid lg:grid-cols-12 gap-12 items-center">
        <div className="lg:col-span-7 order-2 lg:order-1">
          <div className="rise rise-delay-1 flex items-center gap-3 mb-8">
            <span className="h-px w-10 divider-rainbow" />
            <span className="text-xs tracking-[0.3em] uppercase text-rainbow font-medium shimmer">
              Mumukshu · Seeker of Liberation
            </span>
          </div>

          <h1 className="rise rise-delay-2 font-display text-5xl sm:text-7xl md:text-[5.5rem] leading-[0.95] tracking-tight">
            Manish
            <br />
            <span className="italic text-rainbow">Goyalz</span>
          </h1>

          <p className="rise rise-delay-3 mt-10 max-w-2xl text-lg sm:text-xl text-foreground/75 leading-relaxed">
            Two decades across{" "}
            <em className="text-solar not-italic font-medium">capital markets</em>,
            a turn into{" "}
            <em className="text-sacral not-italic font-medium">entrepreneurship</em>,
            and a new chapter in{" "}
            <em className="text-heart not-italic font-medium">premium agritech</em> —
            shaped by a quiet, unwavering pursuit of the divine.
          </p>

          <div className="rise rise-delay-4 mt-10 flex flex-wrap gap-2.5">
            {[
              { label: "Financial Strategist", color: "solar" },
              { label: "Agritech Founder", color: "heart" },
              { label: "Certified Financial Planner", color: "throat" },
              { label: "Blockchain Certified", color: "third-eye" },
            ].map((tag) => (
              <span
                key={tag.label}
                className="px-3.5 py-1.5 text-xs tracking-wider uppercase border rounded-full font-medium"
                style={{
                  borderColor: `color-mix(in oklab, var(--color-${tag.color}) 50%, transparent)`,
                  color: `var(--color-${tag.color})`,
                  background: `color-mix(in oklab, var(--color-${tag.color}) 8%, transparent)`,
                }}
              >
                {tag.label}
              </span>
            ))}
          </div>

          <div className="rise rise-delay-4 mt-12 flex flex-col sm:flex-row gap-4">
            <a
              href="#journey"
              className="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full font-medium text-white bg-gradient-to-r from-root via-solar to-heart hover:brightness-110 transition-all shadow-lg shadow-solar/25"
            >
              Explore the journey
              <span aria-hidden>↓</span>
            </a>
            <a
              href="#reavon"
              className="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full font-medium border-2 border-heart/40 text-heart hover:bg-heart/10 transition-colors"
            >
              Reavon Agritech 2026 →
            </a>
          </div>
        </div>

        <div className="lg:col-span-5 order-1 lg:order-2 rise rise-delay-2">
          <PortraitCard />
        </div>
      </div>
    </section>
  );
}

function PortraitCard() {
  return (
    <div className="relative mx-auto max-w-sm">
      {/* Glowing rainbow ring behind portrait */}
      <div className="absolute -inset-3 divider-rainbow rounded-[2rem] opacity-40 blur-2xl ring-pulse" />
      <div className="absolute -inset-1 divider-rainbow rounded-[1.75rem] opacity-90" />

      <div className="relative aspect-[4/5] rounded-[1.5rem] overflow-hidden bg-surface shadow-2xl shadow-foreground/10">
        <Image
          src="/manish-portrait.jpeg"
          alt="Manish Goyalz Mumukshu — financial strategist and agritech founder"
          fill
          sizes="(max-width: 1024px) 80vw, 400px"
          className="object-cover object-top"
          priority
        />

        {/* Editorial caption overlay */}
        <div className="absolute inset-x-0 bottom-0 p-5 bg-gradient-to-t from-foreground/85 via-foreground/40 to-transparent">
          <p className="font-display italic text-white/90 text-lg leading-snug">
            &ldquo;My God is my goal.&rdquo;
          </p>
          <p className="text-[10px] tracking-[0.3em] uppercase text-white/70 mt-1">
            Beyond Universe · Est. 2023
          </p>
        </div>
      </div>

      {/* Floating card — stats badge */}
      <div className="absolute -bottom-6 -left-6 bg-surface border border-border rounded-2xl px-5 py-3.5 shadow-xl shadow-foreground/10 rotate-[-3deg]">
        <p className="font-display text-3xl leading-none text-rainbow">23+</p>
        <p className="text-[10px] tracking-[0.2em] uppercase text-muted mt-1">
          Years in markets
        </p>
      </div>

      {/* Floating card — badge */}
      <div className="absolute -top-4 -right-4 bg-surface border border-border rounded-full px-4 py-2 shadow-xl shadow-foreground/10 rotate-[4deg] flex items-center gap-1.5">
        <span className="h-2 w-2 rounded-full bg-heart shimmer" />
        <span className="text-[10px] tracking-[0.2em] uppercase text-foreground/80 font-medium">
          Reavon · 2026
        </span>
      </div>
    </div>
  );
}
