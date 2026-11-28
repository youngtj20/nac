<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email', 'max:180'],
        ]);

        NewsletterSubscriber::firstOrCreate(
            ['email' => $request->string('email')->lower()->toString()],
            ['is_active' => true]
        );

        return back()->with('status', 'You are subscribed. Thank you for following the work of the Council.');
    }
}
