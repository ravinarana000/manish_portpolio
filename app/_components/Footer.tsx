export function Footer() {
  return (
    <footer className="relative px-6 sm:px-10 py-12 border-t border-border">
      <div className="absolute top-0 inset-x-0 h-px divider-rainbow opacity-60" />
      <div className="mx-auto max-w-6xl flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
        <div>
          <p className="font-display text-2xl">
            Manish Goyalz{" "}
            <span className="italic text-rainbow">Mumukshu</span>
          </p>
          <p className="text-sm text-muted mt-1">
            <span className="text-solar">Financial Strategist</span> ·{" "}
            <span className="text-heart">Agritech Founder</span> ·{" "}
            <span className="text-crown">Seeker</span>
          </p>
        </div>
        <div className="text-xs text-muted tracking-wider uppercase">
          © {new Date().getFullYear()} · Built with intent
        </div>
      </div>
    </footer>
  );
}
