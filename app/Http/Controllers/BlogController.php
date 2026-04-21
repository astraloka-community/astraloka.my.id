<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Page;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;

class BlogController extends Controller
{
    public function index(): View
    {
        $posts = Post::published()
            ->with(['category', 'author', 'tags'])
            ->latest('published_at')
            ->paginate(9);

        $categories = Category::withCount('posts')->whereHas('posts')->get();
        $recentPosts = Post::published()->latest('published_at')->limit(5)->get();
        $tags = Tag::withCount('posts')->whereHas('posts')->get();

        return view('blog.index', compact('posts', 'categories', 'recentPosts', 'tags'));
    }

    public function show(string $slug): View|Response
    {
        $post = Post::published()
            ->with(['category', 'author', 'tags'])
            ->where('slug', $slug)
            ->firstOrFail();

        $related = Post::published()
            ->where('id', '!=', $post->id)
            ->where('category_id', $post->category_id)
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('blog.show', compact('post', 'related'));
    }

    public function category(string $slug): View|Response
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        $posts = Post::published()
            ->where('category_id', $category->id)
            ->with(['category', 'author', 'tags'])
            ->latest('published_at')
            ->paginate(9);

        $categories = Category::withCount('posts')->whereHas('posts')->get();
        $tags = Tag::withCount('posts')->whereHas('posts')->get();

        return view('blog.category', compact('posts', 'category', 'categories', 'tags'));
    }

    public function tag(string $slug): View|Response
    {
        $tag = Tag::where('slug', $slug)->firstOrFail();

        $posts = Post::published()
            ->whereHas('tags', fn ($q) => $q->where('slug', $slug))
            ->with(['category', 'author', 'tags'])
            ->latest('published_at')
            ->paginate(9);

        $categories = Category::withCount('posts')->whereHas('posts')->get();
        $tags = Tag::withCount('posts')->whereHas('posts')->get();

        return view('blog.tag', compact('posts', 'tag', 'categories', 'tags'));
    }

    public function page(string $slug): View|Response
    {
        $page = Page::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        return view('blog.page', compact('page'));
    }
}
