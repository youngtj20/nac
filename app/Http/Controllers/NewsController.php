<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::withCount(['posts' => fn ($query) => $query->published()])
            ->orderBy('name')
            ->get();

        $posts = Post::published()
            ->with('category')
            ->when($request->filled('category'), fn ($query) => $query->whereHas('category', fn ($q) => $q->where('slug', $request->input('category'))))
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('news.index', compact('posts', 'categories'));
    }

    public function show(Post $post): View
    {
        abort_unless($post->status === 'published' && ($post->published_at === null || $post->published_at->isPast()), 404);

        $post->increment('views');

        $related = Post::published()
            ->with('category')
            ->whereKeyNot($post->id)
            ->when($post->category_id, fn ($query) => $query->orderByRaw('category_id = ? DESC', [$post->category_id]))
            ->latest('published_at')
            ->take(3)
            ->get();

        if ($related->count() < 3) {
            $related = $related->concat(
                Post::published()
                    ->with('category')
                    ->whereKeyNot($post->id)
                    ->whereNotIn('id', $related->pluck('id'))
                    ->latest('published_at')
                    ->take(3 - $related->count())
                    ->get()
            );
        }

        $recent = Post::published()
            ->with('category')
            ->whereKeyNot($post->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('news.show', compact('post', 'related', 'recent'));
    }

    public function category(Category $category): View
    {
        $posts = $category->posts()
            ->published()
            ->with('category')
            ->latest('published_at')
            ->paginate(9);

        $categories = Category::withCount(['posts' => fn ($query) => $query->published()])->orderBy('name')->get();

        return view('news.index', compact('posts', 'categories', 'category'));
    }
}
