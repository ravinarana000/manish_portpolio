@extends('layouts.app')

@section('title', 'Manish Goyalz — Financial Strategist & Agritech Founder')

@section('content')

{{-- NAV --}}
<header class="fixed top-0 left-0 right-0 z-50 backdrop-blur-xl" style="background:rgba(250,246,238,0.75);border-bottom:1px solid rgba(26,20,16,0.1);">
    <div class="h-px w-full divider-rainbow" style="opacity:0.8;"></div>
    <nav class="mx-auto max-w-6xl px-6 sm:px-10 h-16 flex items-center justify-between">
        <a href="#top" class="group flex items-center gap-2.5">
            <span class="h-7 w-7 rounded-full divider-rainbow flex items-center justify-center text-white font-serif text-sm shadow-md">M</span>
            <span class="text-sm tracking-[0.18em] uppercase" style="color:rgba(26,20,16,0.8);">Manish Goyalz</span>
        </a>
        <ul class="hidden lg:flex items-center gap-6 text-sm">
            <li><a href="#about" class="transition-colors" style="color:rgba(26,20,16,0.7);">About</a></li>
            <li><a href="#approach" class="transition-colors" style="color:rgba(26,20,16,0.7);">Approach</a></li>
            <li><a href="#credentials" class="transition-colors" style="color:rgba(26,20,16,0.7);">Credentials</a></li>
            <li><a href="#journey" class="transition-colors" style="color:rgba(26,20,16,0.7);">Journey</a></li>
            <li><a href="#reavon" class="transition-colors" style="color:rgba(26,20,16,0.7);">Reavon</a></li>
            <li><a href="#voices" class="transition-colors" style="color:rgba(26,20,16,0.7);">Voices</a></li>
            <li><a href="#dharma" class="transition-colors" style="color:rgba(26,20,16,0.7);">Dharma</a></li>
            <li><a href="{{ route('blog.index') }}" class="transition-colors" style="color:rgba(26,20,16,0.7);">Writings</a></li>
        </ul>
        <a href="#contact" class="hidden sm:inline-flex items-center gap-1.5 text-sm px-4 py-2 rounded-full text-white font-medium shadow-md" style="background:linear-gradient(to right,#ea580c,#d97706,#c026d3);">
            Get in touch <span aria-hidden>→</span>
        </a>
    </nav>
</header>

{{-- HERO --}}
<section id="top" class="relative min-h-screen flex items-center pt-28 pb-20 px-6 sm:px-10 overflow-hidden">
    <div class="absolute inset-0 pointer-events-none">
        <div class="float-slow absolute top-1/4 -left-32 w-[36rem] h-[36rem] rounded-full blur-[120px]" style="background:rgba(225,29,72,0.15);"></div>
        <div class="float-slower absolute top-10 right-0 w-[30rem] h-[30rem] rounded-full blur-[120px]" style="background:rgba(192,38,211,0.15);"></div>
        <div class="float-slow absolute bottom-0 left-1/3 w-[32rem] h-[32rem] rounded-full blur-[120px]" style="background:rgba(21,128,61,0.12);"></div>
    </div>

    <div class="relative mx-auto max-w-6xl w-full grid lg:grid-cols-12 gap-12 items-center">
        <div class="lg:col-span-7 order-2 lg:order-1">
            <div class="rise rise-delay-1 flex items-center gap-3 mb-8">
                <span class="h-px w-10 divider-rainbow"></span>
                <span class="text-xs tracking-[0.3em] uppercase text-rainbow font-medium shimmer">Mumukshu · Seeker of Liberation</span>
            </div>
            <h1 class="rise rise-delay-2 font-serif text-5xl sm:text-7xl md:text-[5.5rem] leading-[0.95] tracking-tight">
                Manish<br>
                <span class="italic text-rainbow">Goyalz</span>
            </h1>
            <p class="rise rise-delay-3 mt-10 max-w-2xl text-lg sm:text-xl leading-relaxed" style="color:rgba(26,20,16,0.75);">
                Two decades across <em class="not-italic font-medium" style="color:#d97706;">capital markets</em>,
                a turn into <em class="not-italic font-medium" style="color:#ea580c;">entrepreneurship</em>,
                and a new chapter in <em class="not-italic font-medium" style="color:#15803d;">premium agritech</em> —
                shaped by a quiet, unwavering pursuit of the divine.
            </p>
            <div class="rise rise-delay-4 mt-10 flex flex-wrap gap-2.5">
                <span class="px-3.5 py-1.5 text-xs tracking-wider uppercase border rounded-full font-medium" style="border-color:rgba(217,119,6,0.5);color:#d97706;background:rgba(217,119,6,0.08);">Financial Strategist</span>
                <span class="px-3.5 py-1.5 text-xs tracking-wider uppercase border rounded-full font-medium" style="border-color:rgba(21,128,61,0.5);color:#15803d;background:rgba(21,128,61,0.08);">Agritech Founder</span>
                <span class="px-3.5 py-1.5 text-xs tracking-wider uppercase border rounded-full font-medium" style="border-color:rgba(14,116,144,0.5);color:#0e7490;background:rgba(14,116,144,0.08);">Certified Financial Planner</span>
                <span class="px-3.5 py-1.5 text-xs tracking-wider uppercase border rounded-full font-medium" style="border-color:rgba(79,70,229,0.5);color:#4f46e5;background:rgba(79,70,229,0.08);">Blockchain Certified</span>
            </div>
            <div class="rise rise-delay-4 mt-12 flex flex-col sm:flex-row gap-4">
                <a href="#journey" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full font-medium text-white transition-all shadow-lg" style="background:linear-gradient(to right,#e11d48,#d97706,#15803d);">
                    Explore the journey <span aria-hidden>↓</span>
                </a>
                <a href="#reavon" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full font-medium border-2 transition-colors" style="border-color:rgba(21,128,61,0.4);color:#15803d;">
                    Reavon Agritech 2026 →
                </a>
            </div>
        </div>

        <div class="lg:col-span-5 order-1 lg:order-2 rise rise-delay-2">
            <div class="relative mx-auto max-w-sm">
                <div class="absolute -inset-3 divider-rainbow rounded-[2rem] blur-2xl ring-pulse" style="opacity:0.4;"></div>
                <div class="absolute -inset-1 divider-rainbow rounded-[1.75rem]" style="opacity:0.9;"></div>
                <div class="relative overflow-hidden shadow-2xl" style="aspect-ratio:4/5;border-radius:1.5rem;background:#fff;">
                    <img src="/manish-portrait.jpeg" alt="Manish Goyalz — financial strategist and agritech founder" class="w-full h-full object-cover object-top">
                    <div class="absolute inset-x-0 bottom-0 p-5" style="background:linear-gradient(to top,rgba(26,20,16,0.85),rgba(26,20,16,0.4),transparent);">
                        <p class="font-serif italic text-lg leading-snug" style="color:rgba(255,255,255,0.9);">&ldquo;My God is my goal.&rdquo;</p>
                        <p class="text-[10px] tracking-[0.3em] uppercase mt-1" style="color:rgba(255,255,255,0.7);">Beyond Universe · Est. 2023</p>
                    </div>
                </div>
                <div class="absolute -bottom-6 -left-6 border rounded-2xl px-5 py-3.5 shadow-xl" style="background:#fff;border-color:rgba(26,20,16,0.1);transform:rotate(-3deg);">
                    <p class="font-serif text-3xl leading-none text-rainbow">23+</p>
                    <p class="text-[10px] tracking-[0.2em] uppercase mt-1" style="color:#7a7066;">Years in markets</p>
                </div>
                <div class="absolute -top-4 -right-4 border rounded-full px-4 py-2 shadow-xl flex items-center gap-1.5" style="background:#fff;border-color:rgba(26,20,16,0.1);transform:rotate(4deg);">
                    <span class="h-2 w-2 rounded-full shimmer" style="background:#15803d;"></span>
                    <span class="text-[10px] tracking-[0.2em] uppercase font-medium" style="color:rgba(26,20,16,0.8);">Reavon · 2026</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- STATS --}}
<section class="relative py-10 paper overflow-hidden" style="border-top:1px solid rgba(26,20,16,0.1);border-bottom:1px solid rgba(26,20,16,0.1);background:rgba(255,255,255,0.6);">
    <div class="mx-auto max-w-6xl px-6 sm:px-10">
        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-x-4 gap-y-8">
            <div class="text-center sm:text-left">
                <p class="font-serif text-4xl sm:text-5xl leading-none" style="color:#e11d48;">23+</p>
                <p class="text-[10px] tracking-[0.2em] uppercase mt-2 leading-tight" style="color:#7a7066;">Years in markets</p>
            </div>
            <div class="text-center sm:text-left">
                <p class="font-serif text-4xl sm:text-5xl leading-none" style="color:#ea580c;">5</p>
                <p class="text-[10px] tracking-[0.2em] uppercase mt-2 leading-tight" style="color:#7a7066;">Industries crossed</p>
            </div>
            <div class="text-center sm:text-left">
                <p class="font-serif text-4xl sm:text-5xl leading-none" style="color:#d97706;">7</p>
                <p class="text-[10px] tracking-[0.2em] uppercase mt-2 leading-tight" style="color:#7a7066;">Marquee brands served</p>
            </div>
            <div class="text-center sm:text-left">
                <p class="font-serif text-4xl sm:text-5xl leading-none" style="color:#15803d;">4</p>
                <p class="text-[10px] tracking-[0.2em] uppercase mt-2 leading-tight" style="color:#7a7066;">Ventures founded</p>
            </div>
            <div class="text-center sm:text-left">
                <p class="font-serif text-4xl sm:text-5xl leading-none" style="color:#0e7490;">3</p>
                <p class="text-[10px] tracking-[0.2em] uppercase mt-2 leading-tight" style="color:#7a7066;">Pro certifications</p>
            </div>
            <div class="text-center sm:text-left">
                <p class="font-serif text-4xl sm:text-5xl leading-none" style="color:#4f46e5;">7</p>
                <p class="text-[10px] tracking-[0.2em] uppercase mt-2 leading-tight" style="color:#7a7066;">Chakras on the path</p>
            </div>
            <div class="text-center sm:text-left">
                <p class="font-serif text-4xl sm:text-5xl leading-none" style="color:#c026d3;">∞</p>
                <p class="text-[10px] tracking-[0.2em] uppercase mt-2 leading-tight" style="color:#7a7066;">Devotion</p>
            </div>
        </div>
    </div>
</section>

{{-- ABOUT --}}
<section id="about" class="relative py-28 px-6 sm:px-10">
    <div class="mx-auto max-w-6xl">
        <div class="mb-14">
            <div class="flex items-center gap-3 mb-5">
                <span class="h-px w-8" style="background:#ea580c;"></span>
                <span class="text-xs tracking-[0.3em] uppercase" style="color:#ea580c;">Vision &amp; Mission</span>
            </div>
            <h2 class="font-serif text-4xl sm:text-5xl md:text-6xl leading-[1.05] tracking-tight max-w-3xl">
                A premium harvest, made <span class="italic" style="color:#ea580c;">affordable</span>.
            </h2>
        </div>
        <div class="grid md:grid-cols-5 gap-5">
            <article class="md:col-span-3 p-8 sm:p-12 rounded-3xl relative overflow-hidden" style="background:#fff;border:1px solid rgba(26,20,16,0.1);">
                <div class="absolute -top-24 -right-24 w-72 h-72 rounded-full blur-3xl" style="background:rgba(234,88,12,0.3);"></div>
                <div class="absolute -bottom-24 -left-24 w-64 h-64 rounded-full blur-3xl" style="background:rgba(217,119,6,0.2);"></div>
                <div class="relative">
                    <p class="inline-block text-xs tracking-[0.3em] uppercase mb-6 px-3 py-1 rounded-full" style="color:#ea580c;background:rgba(234,88,12,0.15);">Vision</p>
                    <p class="font-serif text-3xl sm:text-4xl leading-tight">
                        Provision of <span class="italic" style="color:#ea580c;">premium</span> commercial agri products at prices the <span class="italic" style="color:#d97706;">everyday household</span> can welcome home.
                    </p>
                    <p class="mt-8 leading-relaxed" style="color:rgba(26,20,16,0.7);">Quality should not be the privilege of the few. The promise of Reavon Agritech is to close that gap.</p>
                </div>
            </article>
            <article class="md:col-span-2 p-8 sm:p-12 rounded-3xl relative overflow-hidden" style="background:#fff;border:1px solid rgba(26,20,16,0.1);">
                <div class="absolute -bottom-24 -right-24 w-72 h-72 rounded-full blur-3xl" style="background:rgba(21,128,61,0.3);"></div>
                <div class="absolute -top-24 -left-24 w-64 h-64 rounded-full blur-3xl" style="background:rgba(14,116,144,0.2);"></div>
                <div class="relative">
                    <p class="inline-block text-xs tracking-[0.3em] uppercase mb-6 px-3 py-1 rounded-full" style="color:#15803d;background:rgba(21,128,61,0.15);">Mission</p>
                    <p class="font-serif text-3xl sm:text-4xl leading-tight">
                        Protection of the <span class="italic" style="color:#15803d;">nutritive</span> environment among humankind.
                    </p>
                    <p class="mt-8" style="color:rgba(26,20,16,0.7);">Food, soil, and life — stewarded as one.</p>
                </div>
            </article>
        </div>
    </div>
</section>

{{-- PHILOSOPHY --}}
<section id="approach" class="relative py-28 px-6 sm:px-10">
    <div class="mx-auto max-w-6xl">
        <div class="mb-14">
            <div class="flex items-center gap-3 mb-5">
                <span class="h-px w-8" style="background:#4f46e5;"></span>
                <span class="text-xs tracking-[0.3em] uppercase" style="color:#4f46e5;">Approach</span>
            </div>
            <h2 class="font-serif text-4xl sm:text-5xl md:text-6xl leading-[1.05] tracking-tight max-w-3xl">
                Four principles that run through <span class="italic" style="color:#4f46e5;">every chapter</span>.
            </h2>
        </div>
        <div class="grid sm:grid-cols-2 gap-5">
            <article class="group relative p-8 sm:p-10 rounded-3xl transition-all overflow-hidden" style="background:#fff;border:1px solid rgba(26,20,16,0.1);">
                <div class="absolute -top-20 -right-20 w-56 h-56 rounded-full blur-3xl transition-opacity opacity-60 group-hover:opacity-100" style="background:rgba(225,29,72,0.1);"></div>
                <div class="relative">
                    <div class="flex items-center gap-4 mb-5">
                        <span class="font-mono text-xs px-2.5 py-1 rounded-md" style="color:#e11d48;background:rgba(225,29,72,0.1);">01</span>
                        <span class="h-px flex-1" style="background:rgba(225,29,72,0.1);"></span>
                    </div>
                    <h3 class="font-serif text-3xl sm:text-4xl mb-4 leading-tight">Long horizons</h3>
                    <p class="leading-relaxed" style="color:rgba(26,20,16,0.7);">Capital markets reward patience. Farms reward patience. So does the path inward. The good things compound on the same timescale.</p>
                </div>
            </article>
            <article class="group relative p-8 sm:p-10 rounded-3xl transition-all overflow-hidden" style="background:#fff;border:1px solid rgba(26,20,16,0.1);">
                <div class="absolute -top-20 -right-20 w-56 h-56 rounded-full blur-3xl transition-opacity opacity-60 group-hover:opacity-100" style="background:rgba(234,88,12,0.1);"></div>
                <div class="relative">
                    <div class="flex items-center gap-4 mb-5">
                        <span class="font-mono text-xs px-2.5 py-1 rounded-md" style="color:#ea580c;background:rgba(234,88,12,0.1);">02</span>
                        <span class="h-px flex-1" style="background:rgba(234,88,12,0.1);"></span>
                    </div>
                    <h3 class="font-serif text-3xl sm:text-4xl mb-4 leading-tight">Honest abundance</h3>
                    <p class="leading-relaxed" style="color:rgba(26,20,16,0.7);">Premium quality should not be the privilege of the few. The promise is to widen the gate, not narrow it — across investments, food, and counsel.</p>
                </div>
            </article>
            <article class="group relative p-8 sm:p-10 rounded-3xl transition-all overflow-hidden" style="background:#fff;border:1px solid rgba(26,20,16,0.1);">
                <div class="absolute -top-20 -right-20 w-56 h-56 rounded-full blur-3xl transition-opacity opacity-60 group-hover:opacity-100" style="background:rgba(14,116,144,0.1);"></div>
                <div class="relative">
                    <div class="flex items-center gap-4 mb-5">
                        <span class="font-mono text-xs px-2.5 py-1 rounded-md" style="color:#0e7490;background:rgba(14,116,144,0.1);">03</span>
                        <span class="h-px flex-1" style="background:rgba(14,116,144,0.1);"></span>
                    </div>
                    <h3 class="font-serif text-3xl sm:text-4xl mb-4 leading-tight">Body as instrument</h3>
                    <p class="leading-relaxed" style="color:rgba(26,20,16,0.7);">The Beyond Universe program is built on a simple premise — the body is the only laboratory we have. Ksheer Sagar Manthan is performed within.</p>
                </div>
            </article>
            <article class="group relative p-8 sm:p-10 rounded-3xl transition-all overflow-hidden" style="background:#fff;border:1px solid rgba(26,20,16,0.1);">
                <div class="absolute -top-20 -right-20 w-56 h-56 rounded-full blur-3xl transition-opacity opacity-60 group-hover:opacity-100" style="background:rgba(192,38,211,0.1);"></div>
                <div class="relative">
                    <div class="flex items-center gap-4 mb-5">
                        <span class="font-mono text-xs px-2.5 py-1 rounded-md" style="color:#c026d3;background:rgba(192,38,211,0.1);">04</span>
                        <span class="h-px flex-1" style="background:rgba(192,38,211,0.1);"></span>
                    </div>
                    <h3 class="font-serif text-3xl sm:text-4xl mb-4 leading-tight">Trust over leverage</h3>
                    <p class="leading-relaxed" style="color:rgba(26,20,16,0.7);">Profit-sharing, not extraction. Contract farming, not coercion. A discipline that asks the partner to remain a partner long after the trade settles.</p>
                </div>
            </article>
        </div>
    </div>
</section>

{{-- CREDENTIALS --}}
<section id="credentials" class="relative py-28 px-6 sm:px-10">
    <div class="mx-auto max-w-6xl">
        <div class="mb-14">
            <div class="flex items-center gap-3 mb-5">
                <span class="h-px w-8" style="background:#d97706;"></span>
                <span class="text-xs tracking-[0.3em] uppercase" style="color:#d97706;">Credentials</span>
            </div>
            <h2 class="font-serif text-4xl sm:text-5xl md:text-6xl leading-[1.05] tracking-tight max-w-3xl">
                Disciplined study across <span class="italic" style="color:#d97706;">finance</span> and the new economy.
            </h2>
        </div>
        <div class="grid lg:grid-cols-2 gap-12">
            <div>
                <p class="text-xs tracking-[0.3em] uppercase mb-6" style="color:#7a7066;">Academic</p>
                <ul class="space-y-3">
                    <li class="group flex items-start justify-between gap-6 p-6 rounded-2xl transition-all" style="border:1px solid rgba(26,20,16,0.1);background:rgba(255,255,255,0.6);">
                        <div>
                            <h3 class="font-serif text-2xl">M.B.A.</h3>
                            <p class="mt-1" style="color:rgba(26,20,16,0.6);">International Marketing &amp; Finance</p>
                        </div>
                        <span class="text-xs tracking-wider uppercase px-3 py-1 rounded-full whitespace-nowrap" style="background:rgba(217,119,6,0.15);color:#d97706;">Completed</span>
                    </li>
                    <li class="group flex items-start justify-between gap-6 p-6 rounded-2xl transition-all" style="border:1px solid rgba(26,20,16,0.1);background:rgba(255,255,255,0.6);">
                        <div>
                            <h3 class="font-serif text-2xl">Certified Financial Planner</h3>
                            <p class="mt-1" style="color:rgba(26,20,16,0.6);">CFP — Comprehensive Wealth Practice</p>
                        </div>
                        <span class="text-xs tracking-wider uppercase px-3 py-1 rounded-full whitespace-nowrap" style="background:rgba(21,128,61,0.15);color:#15803d;">Pursuing</span>
                    </li>
                </ul>
            </div>
            <div>
                <p class="text-xs tracking-[0.3em] uppercase mb-6" style="color:#7a7066;">Professional</p>
                <ul class="space-y-3">
                    <li class="group flex items-start gap-5 p-6 rounded-2xl transition-all" style="border:1px solid rgba(26,20,16,0.1);background:rgba(255,255,255,0.6);">
                        <span class="font-mono text-[10px] tracking-wider px-2.5 py-1 rounded-md whitespace-nowrap mt-0.5" style="background:rgba(14,116,144,0.15);color:#0e7490;">NISM</span>
                        <div>
                            <h3 class="text-lg">Securities Markets Certification</h3>
                            <p class="text-sm mt-0.5" style="color:rgba(26,20,16,0.6);">Stock, Commodity &amp; Currency Trading</p>
                        </div>
                    </li>
                    <li class="group flex items-start gap-5 p-6 rounded-2xl transition-all" style="border:1px solid rgba(26,20,16,0.1);background:rgba(255,255,255,0.6);">
                        <span class="font-mono text-[10px] tracking-wider px-2.5 py-1 rounded-md whitespace-nowrap mt-0.5" style="background:rgba(234,88,12,0.15);color:#ea580c;">IRDAI</span>
                        <div>
                            <h3 class="text-lg">Insurance Certified</h3>
                            <p class="text-sm mt-0.5" style="color:rgba(26,20,16,0.6);">Regulatory authority of India</p>
                        </div>
                    </li>
                    <li class="group flex items-start gap-5 p-6 rounded-2xl transition-all" style="border:1px solid rgba(26,20,16,0.1);background:rgba(255,255,255,0.6);">
                        <span class="font-mono text-[10px] tracking-wider px-2.5 py-1 rounded-md whitespace-nowrap mt-0.5" style="background:rgba(192,38,211,0.15);color:#c026d3;">CARDANO</span>
                        <div>
                            <h3 class="text-lg">Foundations of Blockchain</h3>
                            <p class="text-sm mt-0.5" style="color:rgba(26,20,16,0.6);">Certified Practitioner</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

{{-- JOURNEY --}}
<section id="journey" class="relative py-28 px-6 sm:px-10">
    <div class="mx-auto max-w-6xl">
        <div class="mb-14">
            <div class="flex items-center gap-3 mb-5">
                <span class="h-px w-8" style="background:#15803d;"></span>
                <span class="text-xs tracking-[0.3em] uppercase" style="color:#15803d;">The Journey</span>
            </div>
            <h2 class="font-serif text-4xl sm:text-5xl md:text-6xl leading-[1.05] tracking-tight max-w-3xl">
                Four chapters, one <span class="italic" style="color:#15803d;">continuous</span> thread.
            </h2>
        </div>
        <ol class="relative">
            <div class="absolute left-3 sm:left-5 top-2 bottom-2 w-0.5 divider-rainbow" style="opacity:0.5;"></div>

            <li class="relative pl-12 sm:pl-20 pb-16">
                <span class="absolute left-0 top-1.5 h-7 w-7 sm:h-11 sm:w-11 rounded-full border-2 flex items-center justify-center font-mono text-[10px] sm:text-xs" style="border-color:#e11d48;background:rgba(225,29,72,0.2);color:#e11d48;box-shadow:0 0 0 4px rgba(225,29,72,0.2);">01</span>
                <div class="relative p-6 sm:p-8 rounded-3xl transition-colors overflow-hidden" style="background:rgba(255,255,255,0.6);border:1px solid rgba(26,20,16,0.1);">
                    <div class="absolute -top-20 -right-20 w-64 h-64 rounded-full blur-3xl pointer-events-none" style="background:rgba(225,29,72,0.1);"></div>
                    <div class="relative">
                        <div class="flex flex-wrap items-baseline gap-x-4 gap-y-1 mb-3">
                            <span class="font-mono text-xs tracking-[0.2em] uppercase" style="color:#7a7066;">Chapter One</span>
                            <span class="font-mono text-xs" style="color:#e11d48;">2002 — 2018</span>
                        </div>
                        <h3 class="font-serif text-2xl sm:text-3xl leading-tight mb-4 max-w-2xl">Corporate years across the financial spectrum</h3>
                        <p class="max-w-2xl leading-relaxed" style="color:rgba(26,20,16,0.7);">Sixteen years inside the engine rooms of telecom, insurance, mutual funds, brokerage, and real estate — learning how money, regulation, and trust move at scale.</p>
                        <ul class="mt-5 flex flex-wrap gap-2">
                            @foreach(['Reliance Communications','Reliance Life Insurance','Finvasia','Religare Securities','Reconsult Advisory'] as $p)
                            <li class="text-xs px-3 py-1.5 rounded-full transition-colors" style="border:1px solid rgba(26,20,16,0.1);background:rgba(250,246,238,0.4);color:rgba(26,20,16,0.8);">{{ $p }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </li>

            <li class="relative pl-12 sm:pl-20 pb-16">
                <span class="absolute left-0 top-1.5 h-7 w-7 sm:h-11 sm:w-11 rounded-full border-2 flex items-center justify-center font-mono text-[10px] sm:text-xs" style="border-color:#ea580c;background:rgba(234,88,12,0.2);color:#ea580c;box-shadow:0 0 0 4px rgba(234,88,12,0.2);">02</span>
                <div class="relative p-6 sm:p-8 rounded-3xl transition-colors overflow-hidden" style="background:rgba(255,255,255,0.6);border:1px solid rgba(26,20,16,0.1);">
                    <div class="absolute -top-20 -right-20 w-64 h-64 rounded-full blur-3xl pointer-events-none" style="background:rgba(234,88,12,0.1);"></div>
                    <div class="relative">
                        <div class="flex flex-wrap items-baseline gap-x-4 gap-y-1 mb-3">
                            <span class="font-mono text-xs tracking-[0.2em] uppercase" style="color:#7a7066;">Chapter Two</span>
                            <span class="font-mono text-xs" style="color:#ea580c;">2019 — 2022</span>
                        </div>
                        <h3 class="font-serif text-2xl sm:text-3xl leading-tight mb-4 max-w-2xl">Dent-o-Paint — first venture, first scars</h3>
                        <p class="max-w-2xl leading-relaxed" style="color:rgba(26,20,16,0.7);">Founded a professional denting and painting service for automotive and industrial machinery. A hands-on apprenticeship in operations, clients, and grit.</p>
                        <ul class="mt-5 flex flex-wrap gap-2">
                            @foreach(['IndiGo Airlines','Coca-Cola','PepsiCo','Rajindra India'] as $p)
                            <li class="text-xs px-3 py-1.5 rounded-full transition-colors" style="border:1px solid rgba(26,20,16,0.1);background:rgba(250,246,238,0.4);color:rgba(26,20,16,0.8);">{{ $p }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </li>

            <li class="relative pl-12 sm:pl-20 pb-16">
                <span class="absolute left-0 top-1.5 h-7 w-7 sm:h-11 sm:w-11 rounded-full border-2 flex items-center justify-center font-mono text-[10px] sm:text-xs" style="border-color:#0e7490;background:rgba(14,116,144,0.2);color:#0e7490;box-shadow:0 0 0 4px rgba(14,116,144,0.2);">03</span>
                <div class="relative p-6 sm:p-8 rounded-3xl transition-colors overflow-hidden" style="background:rgba(255,255,255,0.6);border:1px solid rgba(26,20,16,0.1);">
                    <div class="absolute -top-20 -right-20 w-64 h-64 rounded-full blur-3xl pointer-events-none" style="background:rgba(14,116,144,0.1);"></div>
                    <div class="relative">
                        <div class="flex flex-wrap items-baseline gap-x-4 gap-y-1 mb-3">
                            <span class="font-mono text-xs tracking-[0.2em] uppercase" style="color:#7a7066;">Chapter Three</span>
                            <span class="font-mono text-xs" style="color:#0e7490;">2023 — 2025</span>
                        </div>
                        <h3 class="font-serif text-2xl sm:text-3xl leading-tight mb-4 max-w-2xl">Buddies Financial Consultant</h3>
                        <p class="max-w-2xl leading-relaxed" style="color:rgba(26,20,16,0.7);">Advisory partner to CLBP System Pvt. Ltd. clients — building investment portfolios across crypto, equities, commodities, and currency markets on a profit-sharing basis.</p>
                    </div>
                </div>
            </li>

            <li class="relative pl-12 sm:pl-20">
                <span class="absolute left-0 top-1.5 h-7 w-7 sm:h-11 sm:w-11 rounded-full border-2 flex items-center justify-center font-mono text-[10px] sm:text-xs" style="border-color:#15803d;background:rgba(21,128,61,0.2);color:#15803d;box-shadow:0 0 0 4px rgba(21,128,61,0.2);">04</span>
                <div class="relative p-6 sm:p-8 rounded-3xl transition-colors overflow-hidden" style="background:rgba(255,255,255,0.6);border:1px solid rgba(26,20,16,0.1);">
                    <div class="absolute -top-20 -right-20 w-64 h-64 rounded-full blur-3xl pointer-events-none" style="background:rgba(21,128,61,0.1);"></div>
                    <div class="relative">
                        <div class="flex flex-wrap items-baseline gap-x-4 gap-y-1 mb-3">
                            <span class="font-mono text-xs tracking-[0.2em] uppercase" style="color:#7a7066;">Chapter Four</span>
                            <span class="font-mono text-xs" style="color:#15803d;">2026 →</span>
                        </div>
                        <h3 class="font-serif text-2xl sm:text-3xl leading-tight mb-4 max-w-2xl">Reavon Agritech</h3>
                        <p class="max-w-2xl leading-relaxed" style="color:rgba(26,20,16,0.7);">A pioneer firm bringing organic, premium commercial agri products to affordable shelves — through self-farming, contract farming, and multi-dimensional agro projects.</p>
                    </div>
                </div>
            </li>
        </ol>
    </div>
</section>

{{-- REAVON --}}
<section id="reavon" class="relative py-28 px-6 sm:px-10">
    <div class="absolute inset-x-0 top-20 bottom-20 bg-aurora opacity-30 pointer-events-none rounded-[4rem]"></div>
    <div class="relative mx-auto max-w-6xl">
        <div class="mb-14">
            <div class="flex items-center gap-3 mb-5">
                <span class="h-px w-8" style="background:#15803d;"></span>
                <span class="text-xs tracking-[0.3em] uppercase" style="color:#15803d;">Featured Venture · 2026 →</span>
            </div>
            <h2 class="font-serif text-4xl sm:text-5xl md:text-6xl leading-[1.05] tracking-tight max-w-3xl">
                <span class="italic" style="color:#15803d;">Reavon</span> Agritech.
            </h2>
        </div>
        <div class="grid lg:grid-cols-12 gap-5">
            <div class="lg:col-span-7 p-8 sm:p-12 rounded-3xl relative overflow-hidden" style="background:#fff;border:1px solid rgba(26,20,16,0.1);">
                <div class="absolute -top-32 -right-32 w-96 h-96 rounded-full blur-3xl" style="background:rgba(21,128,61,0.25);"></div>
                <div class="absolute -bottom-32 -left-32 w-80 h-80 rounded-full blur-3xl" style="background:rgba(217,119,6,0.2);"></div>
                <p class="relative font-serif text-3xl sm:text-4xl leading-tight">
                    A pioneer firm providing <span class="italic" style="color:#15803d;">organic</span>, <span class="italic" style="color:#d97706;">premium</span> commercial agro products at prices that respect the household budget.
                </p>
                <p class="relative mt-8 max-w-xl leading-relaxed" style="color:rgba(26,20,16,0.7);">The developmental program rests on three pillars — vertically integrated, deliberately patient, and designed to outlast trends.</p>
            </div>
            <div class="lg:col-span-5 p-8 sm:p-10 rounded-3xl border-2 relative overflow-hidden" style="border-color:rgba(21,128,61,0.3);background:linear-gradient(135deg,rgba(21,128,61,0.1),rgba(217,119,6,0.05),rgba(14,116,144,0.1));">
                <div class="absolute -bottom-20 -right-20 w-56 h-56 rounded-full blur-3xl" style="background:rgba(21,128,61,0.2);"></div>
                <p class="relative text-xs tracking-[0.3em] uppercase mb-3" style="color:#15803d;">The Triangle</p>
                <p class="relative font-serif text-2xl sm:text-3xl leading-tight">
                    <span style="color:#d97706;">Premium quality.</span> <span style="color:#15803d;">Affordable price.</span> <span style="color:#0e7490;">Nutritive integrity.</span>
                </p>
                <p class="relative mt-6 text-sm leading-relaxed" style="color:rgba(26,20,16,0.7);">Every food system claims this triangle. Few honour it. Reavon is built so that all three can hold at once.</p>
            </div>
        </div>
        <div class="grid md:grid-cols-3 gap-5 mt-5">
            <article class="p-7 rounded-2xl relative overflow-hidden transition-colors" style="background:#fff;border:1px solid rgba(26,20,16,0.1);">
                <div class="absolute -top-16 -right-16 w-40 h-40 rounded-full blur-2xl pointer-events-none" style="background:rgba(21,128,61,0.15);"></div>
                <div class="relative">
                    <span class="font-mono text-xs" style="color:#15803d;">01</span>
                    <h3 class="font-serif text-2xl mt-3 mb-3">Self farming</h3>
                    <p class="text-sm leading-relaxed" style="color:rgba(26,20,16,0.7);">Owned land, owned standards. The cleanest input the soil can give.</p>
                </div>
            </article>
            <article class="p-7 rounded-2xl relative overflow-hidden transition-colors" style="background:#fff;border:1px solid rgba(26,20,16,0.1);">
                <div class="absolute -top-16 -right-16 w-40 h-40 rounded-full blur-2xl pointer-events-none" style="background:rgba(217,119,6,0.15);"></div>
                <div class="relative">
                    <span class="font-mono text-xs" style="color:#d97706;">02</span>
                    <h3 class="font-serif text-2xl mt-3 mb-3">Contract farming</h3>
                    <p class="text-sm leading-relaxed" style="color:rgba(26,20,16,0.7);">Partnering with farmers under a fair, premium-quality protocol.</p>
                </div>
            </article>
            <article class="p-7 rounded-2xl relative overflow-hidden transition-colors" style="background:#fff;border:1px solid rgba(26,20,16,0.1);">
                <div class="absolute -top-16 -right-16 w-40 h-40 rounded-full blur-2xl pointer-events-none" style="background:rgba(14,116,144,0.15);"></div>
                <div class="relative">
                    <span class="font-mono text-xs" style="color:#0e7490;">03</span>
                    <h3 class="font-serif text-2xl mt-3 mb-3">Multi-dimensional projects</h3>
                    <p class="text-sm leading-relaxed" style="color:rgba(26,20,16,0.7);">Commercial agro projects designed to multiply value across the supply chain.</p>
                </div>
            </article>
        </div>
    </div>
</section>

{{-- VOICES --}}
<section id="voices" class="relative py-28 px-6 sm:px-10">
    <div class="mx-auto max-w-6xl">
        <div class="mb-14">
            <div class="flex items-center gap-3 mb-5">
                <span class="h-px w-8" style="background:#ea580c;"></span>
                <span class="text-xs tracking-[0.3em] uppercase" style="color:#ea580c;">Voices</span>
            </div>
            <h2 class="font-serif text-4xl sm:text-5xl md:text-6xl leading-[1.05] tracking-tight max-w-3xl">
                What <span class="italic" style="color:#ea580c;">collaborators</span> say.
            </h2>
        </div>
        <div class="grid md:grid-cols-3 gap-5">
            <article class="relative p-8 rounded-3xl transition-all overflow-hidden flex flex-col" style="background:#fff;border:1px solid rgba(26,20,16,0.1);">
                <div class="absolute top-6 right-6 font-serif text-7xl leading-none opacity-15" style="color:#0e7490;" aria-hidden>&ldquo;</div>
                <p class="relative font-serif text-xl sm:text-2xl leading-snug mb-8 flex-1" style="color:rgba(26,20,16,0.9);">He treats a portfolio the way a farmer treats his soil — gently, patiently, and with an eye on the next decade, not the next quarter.</p>
                <div class="relative flex items-center gap-4 pt-5" style="border-top:1px solid rgba(26,20,16,0.1);">
                    <div class="h-10 w-10 rounded-full flex items-center justify-center font-serif text-lg" style="background:rgba(14,116,144,0.15);color:#0e7490;">C</div>
                    <div><p class="text-sm font-medium">Client</p><p class="text-xs" style="color:#7a7066;">CLBP System Pvt. Ltd.</p></div>
                </div>
            </article>
            <article class="relative p-8 rounded-3xl transition-all overflow-hidden flex flex-col" style="background:#fff;border:1px solid rgba(26,20,16,0.1);">
                <div class="absolute top-6 right-6 font-serif text-7xl leading-none opacity-15" style="color:#ea580c;" aria-hidden>&ldquo;</div>
                <p class="relative font-serif text-xl sm:text-2xl leading-snug mb-8 flex-1" style="color:rgba(26,20,16,0.9);">Manish ran our paint floor like a balance sheet. Cleanest discipline I have seen in industrial finishing — and a partner who never short-changed the work.</p>
                <div class="relative flex items-center gap-4 pt-5" style="border-top:1px solid rgba(26,20,16,0.1);">
                    <div class="h-10 w-10 rounded-full flex items-center justify-center font-serif text-lg" style="background:rgba(234,88,12,0.15);color:#ea580c;">P</div>
                    <div><p class="text-sm font-medium">Procurement Lead</p><p class="text-xs" style="color:#7a7066;">Aviation Client</p></div>
                </div>
            </article>
            <article class="relative p-8 rounded-3xl transition-all overflow-hidden flex flex-col" style="background:#fff;border:1px solid rgba(26,20,16,0.1);">
                <div class="absolute top-6 right-6 font-serif text-7xl leading-none opacity-15" style="color:#c026d3;" aria-hidden>&ldquo;</div>
                <p class="relative font-serif text-xl sm:text-2xl leading-snug mb-8 flex-1" style="color:rgba(26,20,16,0.9);">There is a steadiness to him that you only meet in someone who has spent years in his own inner laboratory. The Beyond Universe practice shows.</p>
                <div class="relative flex items-center gap-4 pt-5" style="border-top:1px solid rgba(26,20,16,0.1);">
                    <div class="h-10 w-10 rounded-full flex items-center justify-center font-serif text-lg" style="background:rgba(192,38,211,0.15);color:#c026d3;">P</div>
                    <div><p class="text-sm font-medium">Practitioner</p><p class="text-xs" style="color:#7a7066;">Beyond Universe Circle</p></div>
                </div>
            </article>
        </div>
        <p class="text-center mt-10 text-xs tracking-[0.25em] uppercase" style="color:#7a7066;">Illustrative placeholders — to be replaced with verified testimonials</p>
    </div>
</section>

{{-- SPIRITUAL --}}
<section id="dharma" class="relative py-28 px-6 sm:px-10">
    <div class="mx-auto max-w-6xl">
        <div class="mb-14">
            <div class="flex items-center gap-3 mb-5">
                <span class="h-px w-8" style="background:#c026d3;"></span>
                <span class="text-xs tracking-[0.3em] uppercase" style="color:#c026d3;">Spiritual Ambitions</span>
            </div>
            <h2 class="font-serif text-4xl sm:text-5xl md:text-6xl leading-[1.05] tracking-tight max-w-3xl">
                My <span class="italic" style="color:#c026d3;">God</span> is my goal.
            </h2>
        </div>
        <div class="grid lg:grid-cols-12 gap-5 items-start">
            <div class="lg:col-span-7 p-8 sm:p-12 rounded-3xl relative overflow-hidden shadow-sm" style="background:#fff;border:1px solid rgba(26,20,16,0.1);">
                <div class="absolute -top-24 -left-24 w-80 h-80 rounded-full blur-3xl" style="background:rgba(192,38,211,0.2);"></div>
                <div class="absolute -bottom-24 -right-24 w-72 h-72 rounded-full blur-3xl" style="background:rgba(79,70,229,0.2);"></div>
                <p class="relative font-serif text-2xl sm:text-3xl leading-relaxed">
                    Through the <span class="italic text-rainbow font-medium">Beyond Universe</span> program — a churning of the body, just as the gods churned the ocean of milk in <span class="italic" style="color:#4f46e5;">Ksheer Sagar Manthan</span> to bring forth the nectar of immortality.
                </p>
                <p class="relative mt-8 leading-relaxed text-lg" style="color:rgba(26,20,16,0.75);">
                    The practice is the inner travel of the <em class="not-italic font-medium" style="color:#d97706;">Aatma</em> — from the root <em class="not-italic font-medium" style="color:#e11d48;">Muladhar</em> chakra, rising through every centre, until it reaches the <em class="not-italic font-medium" style="color:#c026d3;">Crown</em>, and from there makes its way to the kingdom of God — <em class="not-italic font-medium text-rainbow">Parampita</em>.
                </p>
            </div>
            <div class="lg:col-span-5 p-8 sm:p-10 rounded-3xl relative overflow-hidden shadow-sm" style="background:#fff;border:1px solid rgba(26,20,16,0.1);">
                <div class="absolute inset-x-0 top-0 h-1 divider-rainbow"></div>
                <p class="text-xs tracking-[0.3em] uppercase text-rainbow mb-6 font-medium">The seven stations</p>
                <ol class="space-y-4">
                    <li class="flex items-center gap-4 group">
                        <span class="font-mono text-[10px] w-5" style="color:#7a7066;">01</span>
                        <span class="h-3 w-3 rounded-full transition-transform group-hover:scale-150" style="background:#e11d48;box-shadow:0 0 14px #e11d48;"></span>
                        <span class="flex-1 flex items-baseline justify-between gap-2">
                            <span class="font-serif text-lg" style="color:#e11d48;">Muladhar</span>
                            <span class="text-xs" style="color:#7a7066;">Ground of being</span>
                        </span>
                    </li>
                    <li class="flex items-center gap-4 group">
                        <span class="font-mono text-[10px] w-5" style="color:#7a7066;">02</span>
                        <span class="h-3 w-3 rounded-full transition-transform group-hover:scale-150" style="background:#ea580c;box-shadow:0 0 14px #ea580c;"></span>
                        <span class="flex-1 flex items-baseline justify-between gap-2">
                            <span class="font-serif text-lg" style="color:#ea580c;">Svadhisthana</span>
                            <span class="text-xs" style="color:#7a7066;">Wellspring</span>
                        </span>
                    </li>
                    <li class="flex items-center gap-4 group">
                        <span class="font-mono text-[10px] w-5" style="color:#7a7066;">03</span>
                        <span class="h-3 w-3 rounded-full transition-transform group-hover:scale-150" style="background:#d97706;box-shadow:0 0 14px #d97706;"></span>
                        <span class="flex-1 flex items-baseline justify-between gap-2">
                            <span class="font-serif text-lg" style="color:#d97706;">Manipura</span>
                            <span class="text-xs" style="color:#7a7066;">Inner fire</span>
                        </span>
                    </li>
                    <li class="flex items-center gap-4 group">
                        <span class="font-mono text-[10px] w-5" style="color:#7a7066;">04</span>
                        <span class="h-3 w-3 rounded-full transition-transform group-hover:scale-150" style="background:#15803d;box-shadow:0 0 14px #15803d;"></span>
                        <span class="flex-1 flex items-baseline justify-between gap-2">
                            <span class="font-serif text-lg" style="color:#15803d;">Anahata</span>
                            <span class="text-xs" style="color:#7a7066;">Compassion</span>
                        </span>
                    </li>
                    <li class="flex items-center gap-4 group">
                        <span class="font-mono text-[10px] w-5" style="color:#7a7066;">05</span>
                        <span class="h-3 w-3 rounded-full transition-transform group-hover:scale-150" style="background:#0e7490;box-shadow:0 0 14px #0e7490;"></span>
                        <span class="flex-1 flex items-baseline justify-between gap-2">
                            <span class="font-serif text-lg" style="color:#0e7490;">Vishuddha</span>
                            <span class="text-xs" style="color:#7a7066;">Pure expression</span>
                        </span>
                    </li>
                    <li class="flex items-center gap-4 group">
                        <span class="font-mono text-[10px] w-5" style="color:#7a7066;">06</span>
                        <span class="h-3 w-3 rounded-full transition-transform group-hover:scale-150" style="background:#4f46e5;box-shadow:0 0 14px #4f46e5;"></span>
                        <span class="flex-1 flex items-baseline justify-between gap-2">
                            <span class="font-serif text-lg" style="color:#4f46e5;">Ajna</span>
                            <span class="text-xs" style="color:#7a7066;">Inner sight</span>
                        </span>
                    </li>
                    <li class="flex items-center gap-4 group">
                        <span class="font-mono text-[10px] w-5" style="color:#7a7066;">07</span>
                        <span class="h-3 w-3 rounded-full transition-transform group-hover:scale-150" style="background:#c026d3;box-shadow:0 0 14px #c026d3;"></span>
                        <span class="flex-1 flex items-baseline justify-between gap-2">
                            <span class="font-serif text-lg" style="color:#c026d3;">Sahasrara</span>
                            <span class="text-xs" style="color:#7a7066;">Kingdom of God</span>
                        </span>
                    </li>
                </ol>
            </div>
        </div>
        <p class="mt-10 font-serif italic text-xl sm:text-2xl max-w-3xl" style="color:rgba(26,20,16,0.65);">
            &ldquo;Here we practice the travelling of Aatma from <span style="color:#e11d48;">Muladhar</span> to <span style="color:#c026d3;">Crown</span> — and then, the way to <span class="text-rainbow">Parampita</span>.&rdquo;
        </p>
    </div>
</section>

{{-- WRITINGS --}}
@if($blogs->count() > 0)
<section id="writings" class="relative py-28 px-6 sm:px-10">
    <div class="mx-auto max-w-6xl">
        <div class="mb-14">
            <div class="flex items-center gap-3 mb-5">
                <span class="h-px w-8" style="background:#4f46e5;"></span>
                <span class="text-xs tracking-[0.3em] uppercase" style="color:#4f46e5;">Writings</span>
            </div>
            <h2 class="font-serif text-4xl sm:text-5xl md:text-6xl leading-[1.05] tracking-tight max-w-3xl">
                Notes and <span class="italic" style="color:#4f46e5;">reflections</span>.
            </h2>
        </div>
        <div class="grid md:grid-cols-3 gap-5">
            @foreach($blogs as $blog)
            <a href="{{ route('blog.show', $blog->slug) }}" class="group block rounded-3xl overflow-hidden transition-all hover:shadow-xl" style="background:#fff;border:1px solid rgba(26,20,16,0.1);">
                @if($blog->cover)
                <img src="{{ $blog->cover }}" alt="" class="w-full object-cover" style="aspect-ratio:16/10;">
                @else
                <div class="w-full bg-aurora" style="aspect-ratio:16/10;"></div>
                @endif
                <div class="p-6">
                    <p class="text-xs tracking-[0.2em] uppercase mb-2" style="color:#7a7066;">{{ $blog->created_at->format('M j, Y') }}</p>
                    <h3 class="font-serif text-2xl leading-tight mb-2 transition-colors group-hover:text-[#4f46e5]">{{ $blog->title }}</h3>
                    <p class="text-sm leading-relaxed" style="color:rgba(26,20,16,0.7);">{{ Str::limit(preg_replace('/\s+/',' ',$blog->content), 140) }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- CONTACT --}}
<section id="contact" class="relative py-28 px-6 sm:px-10">
    <div class="mx-auto max-w-6xl">
        <div class="mb-14">
            <div class="flex items-center gap-3 mb-5">
                <span class="h-px w-8" style="background:#c026d3;"></span>
                <span class="text-xs tracking-[0.3em] uppercase" style="color:#c026d3;">Get in touch</span>
            </div>
            <h2 class="font-serif text-4xl sm:text-5xl md:text-6xl leading-[1.05] tracking-tight max-w-3xl">
                Let's talk farming, finance, or <span class="italic" style="color:#c026d3;">first principles</span>.
            </h2>
        </div>
        <div class="grid md:grid-cols-2 gap-5">
            <a href="mailto:manishgoyalz1210@gmail.com" class="group p-8 sm:p-10 rounded-3xl transition-all relative overflow-hidden" style="background:#fff;border:1px solid rgba(26,20,16,0.1);">
                <div class="absolute -top-20 -right-20 w-72 h-72 rounded-full blur-3xl opacity-50 transition-opacity group-hover:opacity-100" style="background:rgba(234,88,12,0.25);"></div>
                <div class="absolute -bottom-20 -left-20 w-64 h-64 rounded-full blur-3xl opacity-30 transition-opacity group-hover:opacity-100" style="background:rgba(217,119,6,0.2);"></div>
                <div class="relative">
                    <p class="text-xs tracking-[0.3em] uppercase mb-4 inline-block px-3 py-1 rounded-full" style="color:#ea580c;background:rgba(234,88,12,0.15);">Email</p>
                    <p class="font-serif text-2xl sm:text-3xl break-all transition-colors group-hover:text-[#ea580c]">manishgoyalz1210@gmail.com</p>
                    <p class="mt-6 text-sm flex items-center gap-1.5" style="color:rgba(26,20,16,0.7);">Send a note <span aria-hidden class="transition-transform group-hover:translate-x-1">→</span></p>
                </div>
            </a>
            <a href="tel:+919115963565" class="group p-8 sm:p-10 rounded-3xl transition-all relative overflow-hidden" style="background:#fff;border:1px solid rgba(26,20,16,0.1);">
                <div class="absolute -bottom-20 -left-20 w-72 h-72 rounded-full blur-3xl opacity-50 transition-opacity group-hover:opacity-100" style="background:rgba(21,128,61,0.25);"></div>
                <div class="absolute -top-20 -right-20 w-64 h-64 rounded-full blur-3xl opacity-30 transition-opacity group-hover:opacity-100" style="background:rgba(14,116,144,0.2);"></div>
                <div class="relative">
                    <p class="text-xs tracking-[0.3em] uppercase mb-4 inline-block px-3 py-1 rounded-full" style="color:#15803d;background:rgba(21,128,61,0.15);">Phone</p>
                    <p class="font-serif text-2xl sm:text-3xl transition-colors group-hover:text-[#15803d]">+91 91159 63565</p>
                    <p class="mt-6 text-sm flex items-center gap-1.5" style="color:rgba(26,20,16,0.7);">Call directly <span aria-hidden class="transition-transform group-hover:translate-x-1">→</span></p>
                </div>
            </a>
        </div>
    </div>
</section>

{{-- FOOTER --}}
<footer class="relative px-6 sm:px-10 py-12" style="border-top:1px solid rgba(26,20,16,0.1);">
    <div class="absolute top-0 inset-x-0 h-px divider-rainbow" style="opacity:0.6;"></div>
    <div class="mx-auto max-w-6xl flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
        <div>
            <p class="font-serif text-2xl">Manish Goyalz <span class="italic text-rainbow">Mumukshu</span></p>
            <p class="text-sm mt-1" style="color:#7a7066;">
                <span style="color:#d97706;">Financial Strategist</span> ·
                <span style="color:#15803d;">Agritech Founder</span> ·
                <span style="color:#c026d3;">Seeker</span>
            </p>
        </div>
        <div class="text-xs tracking-wider uppercase" style="color:#7a7066;">© {{ date('Y') }} · Built with intent</div>
    </div>
</footer>

@endsection
