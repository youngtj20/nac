<?php

namespace App\Http\Controllers;

use App\Models\TeamMember;
use Illuminate\Contracts\View\View;

class CouncilMemberController extends Controller
{
    public function index(): View
    {
        return view('council-members.index', [
            'members' => TeamMember::active()->councilMembers()->get(),
        ]);
    }
}
