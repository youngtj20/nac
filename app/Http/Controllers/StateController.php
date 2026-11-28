<?php

namespace App\Http\Controllers;

use App\Models\State;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class StateController extends Controller
{
    public function index(Request $request): View
    {
        $states = State::active()
            ->when($request->filled('zone'), fn ($query) => $query->where('zone', $request->input('zone')))
            ->when($request->filled('status'), fn ($query) => $query->where('implementation_status', $request->input('status')))
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->input('q').'%';
                $query->where(fn ($q) => $q->where('name', 'like', $term)->orWhere('capital', 'like', $term));
            })
            ->ordered()
            ->get();

        $allStates = State::active()->ordered()->get();

        return view('states.index', [
            'states' => $states,
            'allStates' => $allStates,
            'zones' => State::active()->distinct()->orderBy('zone')->pluck('zone'),
            'statuses' => State::active()->distinct()->orderBy('implementation_status')->pluck('implementation_status'),
            'summary' => [
                'states' => State::active()->count(),
                'lgas' => State::active()->sum('lgas_total'),
                'committees' => State::active()->where('committee_status', 'Constituted')->count(),
                'active' => State::active()->whereIn('implementation_status', ['Implementation', 'Advanced'])->count(),
            ],
        ]);
    }

    public function show(State $state): View
    {
        abort_unless($state->is_active, 404);

        return view('states.show', [
            'state' => $state,
            'others' => State::active()->where('zone', $state->zone)->whereKeyNot($state->id)->ordered()->take(5)->get(),
            'states' => State::active()->ordered()->get(),
        ]);
    }
}
