@extends('layouts.app')

@section('title', 'Admin Login')

@section('content')

<main class="min-h-screen flex items-center justify-center px-6">
    <div class="w-full max-w-sm rounded-3xl p-8 shadow-xl" style="background:#fff;border:1px solid rgba(26,20,16,0.1);">
        <div class="mb-6">
            <p class="text-xs tracking-[0.3em] uppercase mb-2" style="color:#7a7066;">Admin</p>
            <h1 class="font-serif text-3xl">Sign in</h1>
        </div>
        <form action="{{ route('admin.login.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs tracking-[0.18em] uppercase mb-1.5" style="color:#7a7066;">Email</label>
                <input type="email" name="email" required autofocus autocomplete="email"
                    class="w-full px-4 py-2.5 rounded-xl focus:outline-none"
                    style="background:#faf6ee;border:1px solid rgba(26,20,16,0.1);">
            </div>
            <div>
                <label class="block text-xs tracking-[0.18em] uppercase mb-1.5" style="color:#7a7066;">Password</label>
                <input type="password" name="password" required autocomplete="current-password"
                    class="w-full px-4 py-2.5 rounded-xl focus:outline-none"
                    style="background:#faf6ee;border:1px solid rgba(26,20,16,0.1);">
            </div>
            @if(session('error'))
            <p class="text-sm" style="color:#e11d48;">{{ session('error') }}</p>
            @endif
            <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl text-white font-medium" style="background:linear-gradient(to right,#ea580c,#d97706,#c026d3);">
                Enter
            </button>
        </form>
    </div>
</main>

@endsection
