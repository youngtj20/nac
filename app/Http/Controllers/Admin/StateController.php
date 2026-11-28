<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\State;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StateController extends Controller
{
    public function index(): View
    {
        return view('admin.states.index', [
            'states' => State::ordered()->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.states.form', [
            'state' => new State(['is_active' => true, 'implementation_status' => 'Engagement', 'committee_status' => 'Not yet constituted']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = unique_slug(State::class, $data['slug'] ?: $data['name']);

        State::create($data);

        return redirect()->route('admin.states.index')->with('status', 'State profile created.');
    }

    public function edit(State $state): View
    {
        return view('admin.states.form', compact('state'));
    }

    public function update(Request $request, State $state): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = unique_slug(State::class, $data['slug'] ?: $data['name'], $state->id);

        $state->update($data);

        return redirect()->route('admin.states.index')->with('status', 'State profile updated.');
    }

    public function destroy(State $state): RedirectResponse
    {
        $state->delete();

        return redirect()->route('admin.states.index')->with('status', 'State profile deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:150'],
            'code' => ['required', 'string', 'max:4'],
            'capital' => ['nullable', 'string', 'max:120'],
            'zone' => ['required', 'string', 'max:60'],
            'lgas_total' => ['nullable', 'integer', 'min:0', 'max:999'],
            'lgas_participating' => ['nullable', 'integer', 'min:0', 'max:999'],
            'committee_status' => ['required', 'string', 'max:60'],
            'implementation_status' => ['required', 'string', 'max:60'],
            'summary' => ['nullable', 'string', 'max:2000'],
            'focal_officer' => ['nullable', 'string', 'max:150'],
            'focal_email' => ['nullable', 'email', 'max:180'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');
        $data['code'] = Str::upper($data['code']);
        $data['slug'] = $data['slug'] ?: null;

        return $data;
    }
}
