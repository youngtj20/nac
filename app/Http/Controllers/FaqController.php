<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\Contracts\View\View;

class FaqController extends Controller
{
    public function index(): View
    {
        $faqs = Faq::active()->get();
        $categories = $faqs->pluck('category')->unique()->values();

        return view('faqs.index', compact('faqs', 'categories'));
    }
}
