<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryImage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(): View
    {
        return view('admin.gallery.index', [
            'images' => GalleryImage::orderBy('sort_order')->paginate(18),
        ]);
    }

    public function create(): View
    {
        return view('admin.gallery.form', [
            'image' => new GalleryImage(['is_active' => true, 'album' => 'Events', 'sort_order' => (GalleryImage::max('sort_order') ?? 0) + 1]),
            'albums' => GalleryImage::query()->distinct()->pluck('album')->filter()->values(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, true);
        $data['image'] = upload_media($request->file('image'), 'gallery');

        GalleryImage::create($data);

        return redirect()->route('admin.gallery.index')->with('status', 'Photo added to the gallery.');
    }

    public function edit(GalleryImage $gallery): View
    {
        return view('admin.gallery.form', [
            'image' => $gallery,
            'albums' => GalleryImage::query()->distinct()->pluck('album')->filter()->values(),
        ]);
    }

    public function update(Request $request, GalleryImage $gallery): RedirectResponse
    {
        $data = $this->validated($request, false);
        $data['image'] = upload_media($request->file('image'), 'gallery', $gallery->image);

        $gallery->update($data);

        return redirect()->route('admin.gallery.index')->with('status', 'Photo updated.');
    }

    public function destroy(GalleryImage $gallery): RedirectResponse
    {
        delete_media($gallery->image);
        $gallery->delete();

        return redirect()->route('admin.gallery.index')->with('status', 'Photo removed.');
    }

    private function validated(Request $request, bool $requireImage): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'album' => ['required', 'string', 'max:80'],
            'caption' => ['nullable', 'string', 'max:500'],
            'image' => [$requireImage ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        unset($data['image']);
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
