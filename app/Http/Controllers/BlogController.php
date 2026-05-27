<?php

namespace App\Http\Controllers;

use App\Models\Blog;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::orderByDesc('created_at')->get();
        return view('blog.index', compact('blogs'));
    }

    public function show(string $slug)
    {
        $blog = Blog::where('slug', $slug)->firstOrFail();
        $others = Blog::where('slug', '!=', $slug)->orderByDesc('created_at')->take(3)->get();
        return view('blog.show', compact('blog', 'others'));
    }
}
