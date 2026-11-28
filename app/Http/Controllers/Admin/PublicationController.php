<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Publication;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PublicationController extends Controller
{
    public function index(): View
    {
        return view('admin.publications.index', [
            'publications' => Publication::orderByDesc('published_at')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.publications.form', [
            'publication' => new Publication(['is_active' => true, 'category' => 'Report']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = unique_slug(Publication::class, $data['slug'] ?: $data['title']);

        if ($file = $request->file('file')) {
            $data['file_path'] = $file->store('publications', 'public');
            $data['file_size'] = $file->getSize();
        }

        Publication::create($data);

        return redirect()->route('admin.publications.index')->with('status', 'Publication created.');
    }

    public function edit(Publication $publication): View
    {
        return view('admin.publications.form', compact('publication'));
    }

    public function update(Request $request, Publication $publication): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = unique_slug(Publication::class, $data['slug'] ?: $data['title'], $publication->id);

        if ($file = $request->file('file')) {
            $data['file_path'] = upload_media($file, 'publications', $publication->file_path);
            $data['file_size'] = $file->getSize();
        }

        $publication->update($data);

        return redirect()->route('admin.publications.index')->with('status', 'Publication updated.');
    }

    public function destroy(Publication $publication): RedirectResponse
    {
        delete_media($publication->file_path);
        $publication->delete();

        return redirect()->route('admin.publications.index')->with('status', 'Publication deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:800'],
            'category' => ['required', 'string', 'max:60'],
            'published_at' => ['nullable', 'date'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:20480'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        unset($data['file']);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
