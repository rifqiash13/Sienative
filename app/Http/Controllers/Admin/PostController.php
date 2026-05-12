<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Helpers\ImageHelper;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.posts.index', compact('posts'));
    }

    public function create()
    {
        return view('admin.posts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'category' => 'nullable|string|max:255',
            'tags' => 'nullable|string',
            'author_name' => 'nullable|string|max:255',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'is_published' => 'boolean',
            'published_at' => 'nullable|date',
        ]);

        $validated['slug'] = Str::slug($request->title);
        $validated['tags'] = $request->tags ? array_map('trim', explode(',', $request->tags)) : null;
        $validated['author_name'] = $request->author_name ?? 'Admin Sienative';
        $validated['is_published'] = $request->has('is_published');
        $validated['published_at'] = $request->published_at ? \Carbon\Carbon::parse($request->published_at) : null;

        if ($request->hasFile('featured_image')) {
            $path = ImageHelper::uploadAndCompress($request->file('featured_image'), 'posts');
            if ($path) {
                $validated['featured_image'] = $path;
            }
        }

        Post::create($validated);

        return redirect()->route('admin.posts.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Post $post)
    {
        return view('admin.posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'category' => 'nullable|string|max:255',
            'tags' => 'nullable|string',
            'author_name' => 'nullable|string|max:255',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'is_published' => 'boolean',
            'published_at' => 'nullable|date',
        ]);

        if ($request->title !== $post->title) {
            $validated['slug'] = Str::slug($request->title);
        }

        $validated['tags'] = $request->tags ? array_map('trim', explode(',', $request->tags)) : null;
        $validated['is_published'] = $request->has('is_published');
        $validated['published_at'] = $request->published_at ? \Carbon\Carbon::parse($request->published_at) : null;

        if ($request->hasFile('featured_image')) {
            $path = ImageHelper::uploadAndCompress($request->file('featured_image'), 'posts');
            if ($path) {
                if ($post->featured_image) {
                    Storage::disk('public')->delete($post->featured_image);
                }
                $validated['featured_image'] = $path;
            }
        }

        $post->update($validated);

        return redirect()->route('admin.posts.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Post $post)
    {
        if ($post->featured_image) {
            Storage::disk('public')->delete($post->featured_image);
        }

        $post->delete();
        return redirect()->route('admin.posts.index')->with('success', 'Artikel berhasil dihapus.');
    }

    public function togglePublish(Post $post)
    {
        $post->update(['is_published' => !$post->is_published]);
        return back()->with('success', 'Status publikasi artikel berhasil diubah.');
    }
}
