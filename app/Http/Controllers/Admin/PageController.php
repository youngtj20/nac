<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index(): View
    {
        return view('admin.pages.index', [
            'pages' => Page::orderBy('nav_order')->orderBy('title')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.pages.form', [
            'page' => new Page(['status' => 'published', 'template' => 'default']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = unique_slug(Page::class, $data['slug'] ?: $data['title']);
        $data['featured_image'] = upload_media($request->file('featured_image'), 'pages');

        Page::create($data);

        return redirect()->route('admin.pages.index')->with('status', 'Page created.');
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.form', compact('page'));
    }

    public function update(Request $request, Page $page): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = unique_slug(Page::class, $data['slug'] ?: $data['title'], $page->id);
        $data['featured_image'] = upload_media($request->file('featured_image'), 'pages', $page->featured_image);

        $page->update($data);

        return redirect()->route('admin.pages.index')->with('status', 'Page updated.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        delete_media($page->featured_image);
        $page->delete();

        return redirect()->route('admin.pages.index')->with('status', 'Page deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:190'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:600'],
            'body' => ['nullable', 'string'],
            'featured_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'template' => ['nullable', 'string', 'max:60'],
            'status' => ['required', 'in:draft,published'],
            'show_in_nav' => ['nullable', 'boolean'],
            'show_in_footer' => ['nullable', 'boolean'],
            'nav_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'meta_title' => ['nullable', 'string', 'max:190'],
            'meta_description' => ['nullable', 'string', 'max:300'],
        ]);

        $data['show_in_nav'] = $request->boolean('show_in_nav');
        $data['show_in_footer'] = $request->boolean('show_in_footer');
        $data['template'] = $data['template'] ?: 'default';
        $data['nav_order'] = $data['nav_order'] ?? 0;

        return $data;
    }
}
