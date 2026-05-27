@extends('layouts.app')

@section('title', 'Admin · Blogs')

@section('content')

<main class="min-h-screen px-6 sm:px-10 py-16">
    <div class="mx-auto max-w-4xl">
        <div class="flex items-end justify-between mb-10 gap-4 flex-wrap">
            <div>
                <p class="text-xs tracking-[0.3em] uppercase mb-2" style="color:#7a7066;">Admin</p>
                <h1 class="font-serif text-4xl sm:text-5xl">Blog posts</h1>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-white font-medium text-sm" style="background:linear-gradient(to right,#ea580c,#d97706,#c026d3);">
                    + New post
                </a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-sm px-4 py-2 rounded-full transition-colors" style="border:1px solid rgba(26,20,16,0.1);">
                        Logout
                    </button>
                </form>
            </div>
        </div>

        @if($blogs->isEmpty())
        <div class="rounded-3xl p-12 text-center" style="background:#fff;border:1px solid rgba(26,20,16,0.1);">
            <p class="mb-4" style="color:#7a7066;">No posts yet.</p>
            <a href="{{ route('admin.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-sm text-white" style="background:#1a1410;">
                Create your first post
            </a>
        </div>
        @else
        <ul class="space-y-3">
            @foreach($blogs as $blog)
            <li class="rounded-2xl px-5 py-4 flex items-center justify-between gap-4 transition-shadow hover:shadow-md" style="background:#fff;border:1px solid rgba(26,20,16,0.1);">
                <div class="min-w-0 flex-1">
                    <p class="font-serif text-xl truncate">{{ $blog->title }}</p>
                    <p class="text-xs mt-0.5" style="color:#7a7066;">{{ $blog->created_at->format('M j, Y') }} · /blog/{{ $blog->slug }}</p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('blog.show', $blog->slug) }}" target="_blank" class="text-sm px-3 py-1.5 rounded-full transition-colors" style="border:1px solid rgba(26,20,16,0.1);">View</a>
                    <a href="{{ route('admin.edit', $blog->slug) }}" class="text-sm px-3 py-1.5 rounded-full transition-colors" style="border:1px solid rgba(26,20,16,0.1);">Edit</a>
                    <form action="{{ route('admin.destroy', $blog->slug) }}" method="POST" onsubmit="return confirm('Delete this post?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm px-3 py-1.5 rounded-full transition-colors" style="border:1px solid rgba(26,20,16,0.1);color:#e11d48;">Delete</button>
                    </form>
                </div>
            </li>
            @endforeach
        </ul>
        @endif
    </div>
</main>

@endsection
