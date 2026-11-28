<?php

namespace App\Http\Controllers;

use App\Models\Programme;
use Illuminate\Contracts\View\View;

class ProgrammeController extends Controller
{
    public function index(): View
    {
        return view('programmes.index', [
            'programmes' => Programme::active()->get(),
        ]);
    }

    public function show(Programme $programme): View
    {
        abort_unless($programme->is_active, 404);

        return view('programmes.show', [
            'programme' => $programme,
            'others' => Programme::active()->whereKeyNot($programme->id)->take(4)->get(),
        ]);
    }
}
