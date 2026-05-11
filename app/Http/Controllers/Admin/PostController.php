<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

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
        $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'category' => 'nullable|string|max:255',
            'tags' => 'nullable|string',
            'author_name' => 'nullable|string|max:255',
            'featured_image' => 'nullable|image|max:10240',
            'is_published' => 'boolean',
            'published_at' => 'nullable|date',
        ]);

        $data = $request->except(['featured_image', 'tags']);
        
        $data['slug'] = Str::slug($request->title);
        $data['tags'] = $request->tags ? array_map('trim', explode(',', $request->tags)) : null;
        $data['author_name'] = $request->author_name ?? 'Admin Sienative';
        $data['is_published'] = $request->has('is_published');
        $data['published_at'] = $request->published_at ? \Carbon\Carbon::parse($request->published_at) : null;

        if ($request->hasFile('featured_image')) {
            $file = $request->file('featured_image');
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/posts'), $filename);
            $data['featured_image'] = 'uploads/posts/' . $filename;
        }

        Post::create($data);

        return redirect()->route('admin.posts.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Post $post)
    {
        return view('admin.posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'category' => 'nullable|string|max:255',
            'tags' => 'nullable|string',
            'author_name' => 'nullable|string|max:255',
            'featured_image' => 'nullable|image|max:10240',
            'is_published' => 'boolean',
            'published_at' => 'nullable|date',
        ]);

        $data = $request->except(['featured_image', 'tags']);
        
        // Update slug only if title changes
        if ($request->title !== $post->title) {
            $data['slug'] = Str::slug($request->title);
        }

        $data['tags'] = $request->tags ? array_map('trim', explode(',', $request->tags)) : null;
        $data['is_published'] = $request->has('is_published');
        $data['published_at'] = $request->published_at ? \Carbon\Carbon::parse($request->published_at) : null;

        if ($request->hasFile('featured_image')) {
            // Delete old image
            if ($post->featured_image && file_exists(public_path($post->featured_image))) {
                unlink(public_path($post->featured_image));
            }

            $file = $request->file('featured_image');
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/posts'), $filename);
            $data['featured_image'] = 'uploads/posts/' . $filename;
        }

        $post->update($data);

        return redirect()->route('admin.posts.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Post $post)
    {
        if ($post->featured_image && file_exists(public_path($post->featured_image))) {
            unlink(public_path($post->featured_image));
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
