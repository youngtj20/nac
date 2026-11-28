<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\FocusArea;
use App\Models\GalleryImage;
use App\Models\NewsletterSubscriber;
use App\Models\Page;
use App\Models\Post;
use App\Models\Programme;
use App\Models\Publication;
use App\Models\Slider;
use App\Models\State;
use App\Models\TeamMember;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $counts = [
            'posts' => Post::count(),
            'pages' => Page::count(),
            'programmes' => Programme::count(),
            'publications' => Publication::count(),
            'gallery' => GalleryImage::count(),
            'team' => TeamMember::count(),
            'sliders' => Slider::count(),
            'subscribers' => NewsletterSubscriber::count(),
            'unread' => ContactMessage::where('is_read', false)->count(),
            'messages' => ContactMessage::count(),
            'states' => State::active()->count(),
            'focus_areas' => FocusArea::active()->count(),
            'lgas' => State::active()->sum('lgas_total'),
            'committees' => State::active()->where('committee_status', 'Constituted')->count(),
        ];

        $recentPosts = Post::with('category')->latest()->take(5)->get();
        $recentMessages = ContactMessage::latest()->take(4)->get();

        $months = collect(range(5, 0))->map(function (int $offset) {
            $date = now()->startOfMonth()->subMonths($offset);

            return [
                'label' => $date->format('M'),
                'total' => Post::whereYear('created_at', $date->year)->whereMonth('created_at', $date->month)->count(),
            ];
        });

        $maxMonthly = max(1, $months->max('total'));

        return view('admin.dashboard', compact('counts', 'recentPosts', 'recentMessages', 'months', 'maxMonthly'));
    }
}
