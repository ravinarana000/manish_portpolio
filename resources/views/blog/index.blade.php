@extends('layouts.app')

@section('title', 'Writings — Manish Goyalz')
@section('description', 'Notes, essays, and reflections.')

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
    <div class="mx-auto max-w-5xl">
        <div class="mb-14">
            <div class="flex items-center gap-3 mb-5">
                <span class="h-px w-8" style="background:#4f46e5;"></span>
                <span class="text-xs tracking-[0.3em] uppercase" style="color:#4f46e5;">Writings</span>
            </div>
            <h1 class="font-serif text-4xl sm:text-5xl md:text-6xl leading-[1.05] tracking-tight">
                Notes &amp; <span class="italic" style="color:#4f46e5;">essays</span>.
            </h1>
        </div>

        @if($blogs->isEmpty())
            <p style="color:#7a7066;">No posts yet — check back soon.</p>
        @else
            <div class="grid md:grid-cols-2 gap-5">
                @foreach($blogs as $blog)
                <a href="{{ route('blog.show', $blog->slug) }}" class="group block rounded-3xl overflow-hidden transition-all hover:shadow-xl" style="background:#fff;border:1px solid rgba(26,20,16,0.1);">
                    @if($blog->cover)
                    <img src="{{ $blog->cover }}" alt="" class="w-full object-cover" style="aspect-ratio:16/9;">
                    @endif
                    <div class="p-7">
                        <p class="text-xs tracking-[0.2em] uppercase mb-3" style="color:#7a7066;">{{ $blog->created_at->format('F j, Y') }}</p>
                        <h2 class="font-serif text-2xl sm:text-3xl leading-tight mb-3 transition-colors group-hover:text-[#4f46e5]">{{ $blog->title }}</h2>
                        <p class="text-sm leading-relaxed" style="color:rgba(26,20,16,0.7);">{{ Str::limit(preg_replace('/\s+/',' ',$blog->content), 180) }}</p>
                    </div>
                </a>
                @endforeach
            </div>
        @endif
    </div>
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
