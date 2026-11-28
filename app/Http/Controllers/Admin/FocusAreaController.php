<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FocusArea;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FocusAreaController extends Controller
{
    public function index(): View
    {
        return view('admin.focus-areas.index', [
            'areas' => FocusArea::orderBy('sort_order')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.focus-areas.form', [
            'area' => new FocusArea(['is_active' => true, 'sort_order' => (FocusArea::max('sort_order') ?? 0) + 1]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        FocusArea::create($this->validated($request));

        return redirect()->route('admin.focus-areas.index')->with('status', 'Focus area created.');
    }

    public function edit(FocusArea $focusArea): View
    {
        return view('admin.focus-areas.form', ['area' => $focusArea]);
    }

    public function update(Request $request, FocusArea $focusArea): RedirectResponse
    {
        $focusArea->update($this->validated($request));

        return redirect()->route('admin.focus-areas.index')->with('status', 'Focus area updated.');
    }

    public function destroy(FocusArea $focusArea): RedirectResponse
    {
        $focusArea->delete();

        return redirect()->route('admin.focus-areas.index')->with('status', 'Focus area deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:600'],
            'icon' => ['nullable', 'string', 'max:50'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['icon'] = $data['icon'] ?: 'map-pin';
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
