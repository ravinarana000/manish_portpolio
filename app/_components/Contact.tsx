import { SectionHeading } from "./SectionHeading";

export function Contact() {
  return (
    <section id="contact" className="relative py-28 px-6 sm:px-10">
      <div className="mx-auto max-w-6xl">
        <SectionHeading
          eyebrow="Get in touch"
          title="Let's talk farming, finance, or first principles."
          italicWord="first principles"
          accent="crown"
        />

        <div className="grid md:grid-cols-2 gap-5">
          <a
            href="mailto:manishgoyalz1210@gmail.com"
            className="group p-8 sm:p-10 rounded-3xl bg-surface border border-border hover:border-sacral/50 transition-all relative overflow-hidden"
          >
            <div className="absolute -top-20 -right-20 w-72 h-72 rounded-full bg-sacral/25 blur-3xl opacity-50 group-hover:opacity-100 transition-opacity" />
            <div className="absolute -bottom-20 -left-20 w-64 h-64 rounded-full bg-solar/20 blur-3xl opacity-30 group-hover:opacity-100 transition-opacity" />
            <div className="relative">
              <p className="text-xs tracking-[0.3em] uppercase text-sacral mb-4 inline-block px-3 py-1 rounded-full bg-sacral/15">
                Email
              </p>
              <p className="font-display text-2xl sm:text-3xl break-all group-hover:text-sacral transition-colors">
                manishgoyalz1210@gmail.com
              </p>
              <p className="mt-6 text-sm text-foreground/70 flex items-center gap-1.5">
                Send a note
                <span
                  aria-hidden
                  className="group-hover:translate-x-1 transition-transform"
                >
                  →
                </span>
              </p>
            </div>
          </a>

          <a
            href="tel:+919115963565"
            className="group p-8 sm:p-10 rounded-3xl bg-surface border border-border hover:border-heart/50 transition-all relative overflow-hidden"
          >
            <div className="absolute -bottom-20 -left-20 w-72 h-72 rounded-full bg-heart/25 blur-3xl opacity-50 group-hover:opacity-100 transition-opacity" />
            <div className="absolute -top-20 -right-20 w-64 h-64 rounded-full bg-throat/20 blur-3xl opacity-30 group-hover:opacity-100 transition-opacity" />
            <div className="relative">
              <p className="text-xs tracking-[0.3em] uppercase text-heart mb-4 inline-block px-3 py-1 rounded-full bg-heart/15">
                Phone
              </p>
              <p className="font-display text-2xl sm:text-3xl group-hover:text-heart transition-colors">
                +91 91159 63565
              </p>
              <p className="mt-6 text-sm text-foreground/70 flex items-center gap-1.5">
                Call directly
                <span
                  aria-hidden
                  className="group-hover:translate-x-1 transition-transform"
                >
                  →
                </span>
              </p>
            </div>
          </a>
        </div>
      </div>
    </section>
  );
}
