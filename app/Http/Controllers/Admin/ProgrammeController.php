<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Programme;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProgrammeController extends Controller
{
    public function index(): View
    {
        return view('admin.programmes.index', [
            'programmes' => Programme::orderBy('sort_order')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.programmes.form', [
            'programme' => new Programme(['is_active' => true, 'icon' => 'map-pin']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = unique_slug(Programme::class, $data['slug'] ?: $data['title']);
        $data['image'] = upload_media($request->file('image'), 'programmes');

        Programme::create($data);

        return redirect()->route('admin.programmes.index')->with('status', 'Programme created.');
    }

    public function edit(Programme $programme): View
    {
        return view('admin.programmes.form', compact('programme'));
    }

    public function update(Request $request, Programme $programme): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = unique_slug(Programme::class, $data['slug'] ?: $data['title'], $programme->id);
        $data['image'] = upload_media($request->file('image'), 'programmes', $programme->image);

        $programme->update($data);

        return redirect()->route('admin.programmes.index')->with('status', 'Programme updated.');
    }

    public function destroy(Programme $programme): RedirectResponse
    {
        delete_media($programme->image);
        $programme->delete();

        return redirect()->route('admin.programmes.index')->with('status', 'Programme deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:190'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'summary' => ['nullable', 'string', 'max:600'],
            'body' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:50'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['icon'] = $data['icon'] ?: 'map-pin';
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
