<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Post;
use App\Models\Programme;
use App\Models\Publication;
use App\Models\State;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $term = trim((string) $request->input('q', ''));
        $results = collect();
        $counts = ['news' => 0, 'pages' => 0, 'programmes' => 0, 'publications' => 0, 'states' => 0];

        if ($term !== '') {
            $like = '%'.$term.'%';

            $posts = Post::published()->with('category')
                ->where(fn ($q) => $q->where('title', 'like', $like)->orWhere('excerpt', 'like', $like)->orWhere('body', 'like', $like))
                ->latest('published_at')->take(10)->get()
                ->map(fn (Post $post) => [
                    'type' => 'News',
                    'title' => $post->title,
                    'excerpt' => excerpt_text($post->excerpt ?: $post->body, 170),
                    'meta' => $post->category?->name.' · '.$post->published_at?->format('d M Y'),
                    'url' => route('news.show', $post),
                ]);

            $pages = Page::published()
                ->where(fn ($q) => $q->where('title', 'like', $like)->orWhere('excerpt', 'like', $like)->orWhere('body', 'like', $like))
                ->take(10)->get()
                ->map(fn (Page $page) => [
                    'type' => 'Page',
                    'title' => $page->title,
                    'excerpt' => excerpt_text($page->excerpt ?: $page->body, 170),
                    'meta' => $page->subtitle,
                    'url' => route('page.show', $page->slug),
                ]);

            $programmes = Programme::active()
                ->where(fn ($q) => $q->where('title', 'like', $like)->orWhere('summary', 'like', $like)->orWhere('body', 'like', $like))
                ->take(10)->get()
                ->map(fn (Programme $programme) => [
                    'type' => 'Programme',
                    'title' => $programme->title,
                    'excerpt' => excerpt_text($programme->summary ?: $programme->body, 170),
                    'meta' => $programme->tagline,
                    'url' => route('programmes.show', $programme),
                ]);

            $publications = Publication::active()
                ->where(fn ($q) => $q->where('title', 'like', $like)->orWhere('description', 'like', $like))
                ->take(10)->get()
                ->map(fn (Publication $publication) => [
                    'type' => 'Publication',
                    'title' => $publication->title,
                    'excerpt' => excerpt_text($publication->description, 170),
                    'meta' => $publication->category.' · '.$publication->published_at?->format('M Y'),
                    'url' => route('publications.index'),
                ]);

            $states = State::active()
                ->where(fn ($q) => $q->where('name', 'like', $like)->orWhere('capital', 'like', $like)->orWhere('zone', 'like', $like))
                ->ordered()->take(10)->get()
                ->map(fn (State $state) => [
                    'type' => 'State',
                    'title' => $state->name,
                    'excerpt' => excerpt_text($state->summary, 170),
                    'meta' => $state->capital.' · '.$state->zone.' · '.$state->implementation_status,
                    'url' => route('states.show', $state),
                ]);

            $counts = [
                'news' => $posts->count(),
                'pages' => $pages->count(),
                'programmes' => $programmes->count(),
                'publications' => $publications->count(),
                'states' => $states->count(),
            ];

            $results = $posts->concat($pages)->concat($programmes)->concat($publications)->concat($states)->values();
        }

        return view('search', compact('term', 'results', 'counts'));
    }
}
