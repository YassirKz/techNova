<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with('categories', 'tags')
            ->orderByDesc('published_at')
            ->get();

        return view('admin.posts.index', compact('posts'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('admin.posts.create', compact('categories', 'tags'));
    }

    public function edit($id)
    {
        $post = Post::with('categories')->findOrFail($id);
        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('admin.posts.edit', compact('post', 'categories', 'tags'));
    }

    public function show($id)
    {
        $post = Post::with('categories', 'tags')->findOrFail($id);

        return view('admin.posts.show', compact('post'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:posts,slug',
            'category_id' => 'required|exists:categories,id',
            'tag_ids' => 'nullable|array',
            'tag_ids.*' => 'exists:tags,id',
            'status' => 'required|in:draft,published',
            'published_at' => 'nullable|date',
            'excerpt' => 'nullable|string|max:255',
            'content' => 'required|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('featured_image')) {
            $path = $request->file('featured_image')->store('posts', 'public');
            $data['featured_image'] = $path;
        }

        $user = User::first();
        if (! $user) {
            $user = User::create([
                'name' => 'Admin',
                'email' => 'admin@local.test',
                'password' => bcrypt('password'),
            ]);
        }

        $post = Post::create([
            'title' => $data['title'],
            'slug' => $data['slug'],
            'excerpt' => $data['excerpt'] ?? Str::limit($data['content'], 160),
            'content' => $data['content'],
            'status' => $data['status'],
            'published_at' => $data['published_at'] ?? now(),
            'user_id' => $user->id,
            'featured_image' => $data['featured_image'] ?? null,
        ]);

        $post->categories()->sync([$data['category_id']]);
        $post->tags()->sync($data['tag_ids'] ?? []);

        return redirect()->route('admin.posts.index')
            ->with('success', 'Article créé avec succès.');
    }

    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:posts,slug,' . $post->id,
            'category_id' => 'required|exists:categories,id',
            'tag_ids' => 'nullable|array',
            'tag_ids.*' => 'exists:tags,id',
            'status' => 'required|in:draft,published',
            'published_at' => 'nullable|date',
            'excerpt' => 'nullable|string|max:255',
            'content' => 'required|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('featured_image')) {
            // Delete old image if it exists and is not a URL
            if ($post->featured_image && !Str::startsWith($post->featured_image, 'http')) {
                Storage::disk('public')->delete($post->featured_image);
            }
            $path = $request->file('featured_image')->store('posts', 'public');
            $data['featured_image'] = $path;
        }

        $post->update([
            'title' => $data['title'],
            'slug' => $data['slug'],
            'excerpt' => $data['excerpt'] ?? Str::limit($data['content'], 160),
            'content' => $data['content'],
            'status' => $data['status'],
            'published_at' => $data['published_at'] ?? now(),
            'featured_image' => $data['featured_image'] ?? $post->featured_image,
        ]);

        $post->categories()->sync([$data['category_id']]);
        $post->tags()->sync($data['tag_ids'] ?? []);

        return redirect()->route('admin.posts.index')
            ->with('success', 'Article mis à jour.');
    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        $post->delete();

        return redirect()->route('admin.posts.index')
            ->with('success', 'Article supprimé.');
    }
}
