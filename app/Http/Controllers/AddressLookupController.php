<?php

namespace App\Http\Controllers;

use App\Models\AddressCode;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AddressLookupController extends Controller
{
    public function index(Request $request): View
    {
        $term = trim((string) $request->input('q', ''));
        $results = null;

        if ($term !== '') {
            $results = AddressCode::search($term)
                ->orderBy('state')
                ->orderBy('area')
                ->paginate(10)
                ->withQueryString();
        }

        return view('address-lookup', [
            'term' => $term,
            'results' => $results,
            'states' => AddressCode::query()->distinct()->orderBy('state')->pluck('state'),
            'total' => AddressCode::query()->count(),
            'samples' => $term === '' ? AddressCode::query()->inRandomOrder()->take(6)->get() : collect(),
        ]);
    }
}
