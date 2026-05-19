const links = [
  { href: "#about", label: "About" },
  { href: "#approach", label: "Approach" },
  { href: "#credentials", label: "Credentials" },
  { href: "#journey", label: "Journey" },
  { href: "#reavon", label: "Reavon" },
  { href: "#voices", label: "Voices" },
  { href: "#dharma", label: "Dharma" },
  { href: "/blog", label: "Writings" },
];

export function Nav() {
  return (
    <header className="fixed top-0 left-0 right-0 z-50 backdrop-blur-xl bg-background/75 border-b border-border">
      <div className="h-px w-full divider-rainbow opacity-80" />
      <nav className="mx-auto max-w-6xl px-6 sm:px-10 h-16 flex items-center justify-between">
        <a href="#top" className="group flex items-center gap-2.5">
          <span className="h-7 w-7 rounded-full divider-rainbow flex items-center justify-center text-white font-display text-sm shadow-md">
            M
          </span>
          <span className="text-sm tracking-[0.18em] uppercase text-foreground/80 group-hover:text-foreground transition-colors">
            Manish Goyalz
          </span>
        </a>
        <ul className="hidden lg:flex items-center gap-6 text-sm">
          {links.map((l) => (
            <li key={l.href}>
              <a
                href={l.href}
                className="text-foreground/70 hover:text-foreground transition-colors"
              >
                {l.label}
              </a>
            </li>
          ))}
        </ul>
        <a
          href="#contact"
          className="hidden sm:inline-flex items-center gap-1.5 text-sm px-4 py-2 rounded-full text-white font-medium bg-gradient-to-r from-sacral via-solar to-crown hover:opacity-90 transition-opacity shadow-md shadow-crown/20"
        >
          Get in touch
          <span aria-hidden>→</span>
        </a>
      </nav>
    </header>
  );
}
