<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function show(Request $request, string $slug): View
    {
        $page = Page::published()->where('slug', $slug)->firstOrFail();

        $sections = [];
        if ($page->body && preg_match_all('/<h2[^>]*id="([^"]+)"[^>]*>(.*?)<\/h2>/is', $page->body, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $match) {
                $sections[] = [
                    'id' => $match[1],
                    'title' => trim(html_entity_decode(strip_tags($match[2]))),
                ];
            }
        }

        $relatedPages = Page::published()
            ->whereIn('slug', ['about', 'mandate', 'national-addressing-system', 'digital-addressing', 'address-standards', 'stakeholders', 'capacity-building', 'governance'])
            ->whereKeyNot($page->id)
            ->orderBy('nav_order')
            ->get();

        return view('pages.show', [
            'page' => $page,
            'sections' => $sections,
            'relatedPages' => $relatedPages,
        ]);
    }
}
