<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ContactController extends Controller
{
    public const CATEGORIES = [
        'General enquiry',
        'State and Local Government implementation',
        'Technical and GIS enquiries',
        'Partnership opportunities',
        'Media enquiries',
        'Policy and standards',
        'Data access and verification',
    ];

    public static function categories(): array
    {
        $categories = content_lines('contact.categories', self::CATEGORIES);

        return $categories !== [] ? $categories : self::CATEGORIES;
    }

    public function show(Request $request): View
    {
        $categories = self::categories();

        return view('contact', [
            'categories' => $categories,
            'selectedCategory' => $request->query('category', $categories[0] ?? 'General enquiry'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if (filled($request->input('website'))) {
            return back()->with('status', 'Thank you, your message has been received.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'organisation' => ['nullable', 'string', 'max:180'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:30'],
            'category' => ['required', 'string', Rule::in(self::categories())],
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'min:15', 'max:5000'],
        ]);

        ContactMessage::create([
            ...$validated,
            'ip_address' => $request->ip(),
        ]);

        return back()->with('status', 'Thank you. Your message has been received and our team will respond shortly.');
    }
}
