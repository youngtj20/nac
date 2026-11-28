<?php

namespace App\Http\Controllers;

use App\Models\GalleryImage;
use Illuminate\Contracts\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        $images = GalleryImage::active()->get();
        $albums = $images->pluck('album')->unique()->values();

        return view('gallery.index', compact('images', 'albums'));
    }
}
