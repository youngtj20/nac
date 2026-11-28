<?php

namespace App\Http\Controllers;

use App\Models\FocusArea;
use App\Models\Partner;
use App\Models\Post;
use App\Models\Programme;
use App\Models\Publication;
use App\Models\Slider;
use App\Models\State;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $slides = Slider::active()->get();

        $featured = Post::published()->featured()->with('category')->latest('published_at')->first()
            ?? Post::published()->with('category')->latest('published_at')->first();

        $latestPosts = Post::published()
            ->with('category')
            ->when($featured, fn ($query) => $query->whereKeyNot($featured->id))
            ->latest('published_at')
            ->take(3)
            ->get();

        $states = State::active()->ordered()->get();

        return view('home', [
            'slides' => $slides,
            'featuredPost' => $featured,
            'latestPosts' => $latestPosts,
            'focusAreas' => FocusArea::active()->get(),
            'programmes' => Programme::active()->take(6)->get(),
            'publications' => Publication::active()->take(4)->get(),
            'partners' => Partner::active()->get(),
            'states' => $states,
            'coverage' => [
                'states' => $states->count(),
                'lgas' => $states->sum('lgas_total'),
                'committees' => $states->where('committee_status', 'Constituted')->count(),
                'active' => $states->whereIn('implementation_status', ['Implementation', 'Advanced'])->count(),
            ],
        ]);
    }
}
