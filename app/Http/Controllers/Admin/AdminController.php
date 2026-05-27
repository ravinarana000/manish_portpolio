<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function index()
    {
        $blogs = Blog::orderByDesc('created_at')->get();
        return view('admin.index', compact('blogs'));
    }

    public function create()
    {
        return view('admin.create');
    }

    public function store(Request $request)
    {
        $request->validate(['title' => 'required', 'content' => 'required']);

        $slug = $this->uniqueSlug(Str::slug($request->title) ?: 'post-' . time());

        Blog::create([
            'slug'    => $slug,
            'title'   => trim($request->title),
            'cover'   => $request->cover ?: null,
            'content' => $request->content,
        ]);

        return redirect()->route('admin.index');
    }

    public function edit(string $slug)
    {
        $blog = Blog::where('slug', $slug)->firstOrFail();
        return view('admin.edit', compact('blog'));
    }

    public function update(Request $request, string $slug)
    {
        $request->validate(['title' => 'required', 'content' => 'required']);

        $blog = Blog::where('slug', $slug)->firstOrFail();
        $blog->update([
            'title'   => trim($request->title),
            'cover'   => $request->cover ?: null,
            'content' => $request->content,
        ]);

        return redirect()->route('admin.index');
    }

    public function destroy(string $slug)
    {
        Blog::where('slug', $slug)->firstOrFail()->delete();
        return redirect()->route('admin.index');
    }

    private function uniqueSlug(string $base): string
    {
        $slug = $base;
        $i = 2;
        while (Blog::where('slug', $slug)->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }
        return $slug;
    }
}
