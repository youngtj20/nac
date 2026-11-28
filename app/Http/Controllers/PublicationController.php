<?php

namespace App\Http\Controllers;

use App\Models\Publication;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PublicationController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Publication::active()->distinct()->pluck('category')->filter()->values();

        $publications = Publication::active()
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->string('q')->toString();
                $query->where(fn ($q) => $q->where('title', 'like', "%{$term}%")->orWhere('description', 'like', "%{$term}%"));
            })
            ->when($request->filled('category'), fn ($query) => $query->where('category', $request->input('category')))
            ->paginate(10)
            ->withQueryString();

        return view('publications.index', compact('publications', 'categories'));
    }

    public function download(Publication $publication)
    {
        abort_unless($publication->is_active && $publication->file_path, 404);

        $disk = Storage::disk('public');

        abort_unless($disk->exists($publication->file_path), 404);

        $publication->increment('downloads');

        $extension = pathinfo($publication->file_path, PATHINFO_EXTENSION) ?: 'pdf';

        return $disk->download($publication->file_path, Str::slug($publication->title).'.'.$extension);
    }
}
