@extends('layouts.app')

@section('title', 'Admin · Edit post')

@section('content')

<main class="min-h-screen px-6 sm:px-10 py-16">
    <div class="mx-auto max-w-2xl">
        <div class="mb-8">
            <a href="{{ route('admin.index') }}" class="text-sm transition-colors" style="color:#7a7066;">← Back</a>
            <h1 class="font-serif text-4xl mt-3">Edit post</h1>
        </div>
        <form action="{{ route('admin.update', $blog->slug) }}" method="POST" class="space-y-5 rounded-3xl p-6 sm:p-8" style="background:#fff;border:1px solid rgba(26,20,16,0.1);">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs tracking-[0.18em] uppercase mb-1.5" style="color:#7a7066;">Title</label>
                <input type="text" name="title" required value="{{ old('title', $blog->title) }}"
                    class="w-full px-4 py-2.5 rounded-xl focus:outline-none"
                    style="background:#faf6ee;border:1px solid rgba(26,20,16,0.1);">
            </div>
            <div>
                <label class="block text-xs tracking-[0.18em] uppercase mb-1.5" style="color:#7a7066;">Cover image URL (optional)</label>
                <input type="url" name="cover" value="{{ old('cover', $blog->cover) }}" placeholder="https://..."
                    class="w-full px-4 py-2.5 rounded-xl focus:outline-none"
                    style="background:#faf6ee;border:1px solid rgba(26,20,16,0.1);">
            </div>
            <div>
                <label class="block text-xs tracking-[0.18em] uppercase mb-1.5" style="color:#7a7066;">Content</label>
                <textarea name="content" required rows="14"
                    class="w-full px-4 py-3 rounded-xl font-mono text-sm leading-relaxed focus:outline-none"
                    style="background:#faf6ee;border:1px solid rgba(26,20,16,0.1);">{{ old('content', $blog->content) }}</textarea>
            </div>
            @if($errors->any())
            <p class="text-sm" style="color:#e11d48;">Title and content are required.</p>
            @endif
            <div class="flex items-center gap-3">
                <button type="submit" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full text-white font-medium" style="background:linear-gradient(to right,#ea580c,#d97706,#c026d3);">
                    Save
                </button>
                <a href="{{ route('admin.index') }}" class="text-sm transition-colors" style="color:#7a7066;">Cancel</a>
            </div>
        </form>
    </div>
</main>

@endsection
