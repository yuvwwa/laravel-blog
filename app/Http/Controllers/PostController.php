<?php

namespace App\Http\Controllers;

use App\Events\PostPublished;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::where('status', 'published')->latest('published_at')->get();
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'status' => 'required|in:draft,scheduled,published',
            'scheduled_at' => 'nullable|date|after:now',
        ]);

        if ($validated['status'] === 'published') {
            $validated['published_at'] = now();
        }

        $post = Post::create($validated);

        if ($post->status === 'published') {
            event(new PostPublished($post));
        }

        return redirect()->route('posts.index')->with('success', 'Статья создана!');
    }

    public function show(Post $post)
    {
        if ($post->status !== 'published') {
            abort(404);
        }

        $post->load('approvedComments');
        return view('posts.show', compact('post'));
    }

    public function edit(Post $post)
    {
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'status' => 'required|in:draft,scheduled,published',
            'scheduled_at' => 'nullable|date',
        ]);

        $wasPublished = $post->status === 'published';

        if ($validated['status'] === 'published' && !$wasPublished) {
            $validated['published_at'] = now();
        }

        $post->update($validated);

        if ($post->status === 'published' && !$wasPublished) {
            event(new PostPublished($post));
        }

        return redirect()->route('posts.index')->with('success', 'Статья обновлена');
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('posts.index')->with('success', 'Статья удалена');
    }
}