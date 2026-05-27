@extends('layouts.app')

@section('title', $blog->title . ' — Manish Goyalz')
@section('description', Str::limit(preg_replace('/\s+/',' ',$blog->content), 160))

@section('content')

<header class="fixed top-0 left-0 right-0 z-50 backdrop-blur-xl" style="background:rgba(250,246,238,0.75);border-bottom:1px solid rgba(26,20,16,0.1);">
    <div class="h-px w-full divider-rainbow" style="opacity:0.8;"></div>
    <nav class="mx-auto max-w-6xl px-6 sm:px-10 h-16 flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
            <span class="h-7 w-7 rounded-full divider-rainbow flex items-center justify-center text-white font-serif text-sm shadow-md">M</span>
            <span class="text-sm tracking-[0.18em] uppercase" style="color:rgba(26,20,16,0.8);">Manish Goyalz</span>
        </a>
        <a href="{{ route('home') }}#contact" class="hidden sm:inline-flex items-center gap-1.5 text-sm px-4 py-2 rounded-full text-white font-medium shadow-md" style="background:linear-gradient(to right,#ea580c,#d97706,#c026d3);">
            Get in touch →
        </a>
    </nav>
</header>

<main class="pt-28 pb-24 px-6 sm:px-10">
    <article class="mx-auto max-w-2xl">
        <a href="{{ route('blog.index') }}" class="text-sm transition-colors" style="color:#7a7066;">← All writings</a>
        <header class="mt-6 mb-10">
            <p class="text-xs tracking-[0.3em] uppercase mb-4" style="color:#4f46e5;">{{ $blog->created_at->format('F j, Y') }}</p>
            <h1 class="font-serif text-4xl sm:text-5xl md:text-6xl leading-[1.05] tracking-tight">{{ $blog->title }}</h1>
        </header>

        @if($blog->cover)
        <img src="{{ $blog->cover }}" alt="" class="w-full object-cover rounded-3xl mb-10" style="aspect-ratio:16/9;">
        @endif

        <div>
            @foreach(array_filter(array_map('trim', preg_split('/\n{2,}/', $blog->content))) as $para)
            <p class="font-serif text-xl sm:text-2xl leading-relaxed mb-6" style="color:rgba(26,20,16,0.9);white-space:pre-wrap;">{{ $para }}</p>
            @endforeach
        </div>
    </article>

    @if($others->count() > 0)
    <section class="mx-auto max-w-5xl mt-24 pt-14" style="border-top:1px solid rgba(26,20,16,0.1);">
        <p class="text-xs tracking-[0.3em] uppercase mb-8" style="color:#7a7066;">Keep reading</p>
        <div class="grid md:grid-cols-3 gap-5">
            @foreach($others as $other)
            <a href="{{ route('blog.show', $other->slug) }}" class="block rounded-2xl p-6 transition-shadow hover:shadow-md" style="background:#fff;border:1px solid rgba(26,20,16,0.1);">
                <p class="text-xs mb-2" style="color:#7a7066;">{{ $other->created_at->format('M j, Y') }}</p>
                <p class="font-serif text-xl leading-tight">{{ $other->title }}</p>
            </a>
            @endforeach
        </div>
    </section>
    @endif
</main>

<footer class="relative px-6 sm:px-10 py-12" style="border-top:1px solid rgba(26,20,16,0.1);">
    <div class="absolute top-0 inset-x-0 h-px divider-rainbow" style="opacity:0.6;"></div>
    <div class="mx-auto max-w-6xl flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
        <div>
            <p class="font-serif text-2xl">Manish Goyalz <span class="italic text-rainbow">Mumukshu</span></p>
            <p class="text-sm mt-1" style="color:#7a7066;"><span style="color:#d97706;">Financial Strategist</span> · <span style="color:#15803d;">Agritech Founder</span> · <span style="color:#c026d3;">Seeker</span></p>
        </div>
        <div class="text-xs tracking-wider uppercase" style="color:#7a7066;">© {{ date('Y') }} · Built with intent</div>
    </div>
</footer>

@endsection
