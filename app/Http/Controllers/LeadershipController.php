<?php

namespace App\Http\Controllers;

use App\Models\TeamMember;
use Illuminate\Contracts\View\View;

class LeadershipController extends Controller
{
    public function index(): View
    {
        $leaders = TeamMember::active()->leadership()->get();

        return view('leadership.index', compact('leaders'));
    }
}
