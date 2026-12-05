<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Post;
use App\Models\Programme;
use App\Models\State;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $urls = collect([
            ['loc' => route('home'), 'priority' => '1.0'],
            ['loc' => route('news.index'), 'priority' => '0.9'],
            ['loc' => route('programmes.index'), 'priority' => '0.9'],
            ['loc' => route('states.index'), 'priority' => '0.9'],
            ['loc' => route('publications.index'), 'priority' => '0.8'],
            ['loc' => route('address.lookup'), 'priority' => '0.8'],
            ['loc' => route('leadership.index'), 'priority' => '0.7'],
            ['loc' => route('council-members.index'), 'priority' => '0.7'],
            ['loc' => route('gallery.index'), 'priority' => '0.6'],
            ['loc' => route('faqs.index'), 'priority' => '0.6'],
            ['loc' => route('contact.show'), 'priority' => '0.6'],
        ]);

        Page::published()->get()->each(fn (Page $page) => $urls->push([
            'loc' => route('page.show', $page->slug),
            'lastmod' => $page->updated_at?->toAtomString(),
            'priority' => '0.6',
        ]));

        Post::published()->get()->each(fn (Post $post) => $urls->push([
            'loc' => route('news.show', $post),
            'lastmod' => ($post->published_at ?? $post->updated_at)?->toAtomString(),
            'priority' => '0.7',
        ]));

        Programme::active()->get()->each(fn (Programme $programme) => $urls->push([
            'loc' => route('programmes.show', $programme),
            'lastmod' => $programme->updated_at?->toAtomString(),
            'priority' => '0.7',
        ]));

        State::active()->get()->each(fn (State $state) => $urls->push([
            'loc' => route('states.show', $state),
            'lastmod' => $state->updated_at?->toAtomString(),
            'priority' => '0.6',
        ]));

        return response()->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $content = "User-agent: *\nAllow: /\nDisallow: /admin\n\nSitemap: ".route('sitemap')."\n";

        return response($content, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
