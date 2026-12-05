<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\TeamMember;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TeamMemberController extends Controller
{
    public function index(Request $request): View
    {
        $group = $request->query('group');
        $group = in_array($group, ['leadership', 'council'], true) ? $group : null;

        return view('admin.team.index', [
            'members' => TeamMember::query()
                ->when($group, fn ($query) => $query->where('member_group', $group))
                ->orderBy('sort_order')
                ->paginate(15)
                ->withQueryString(),
            'group' => $group,
        ]);
    }

    public function create(Request $request): View
    {
        $group = $request->query('group') === 'council' ? 'council' : 'leadership';

        return view('admin.team.form', [
            'member' => new TeamMember([
                'member_group' => $group,
                'is_active' => true,
                'sort_order' => (TeamMember::max('sort_order') ?? 0) + 1,
            ]),
        ]);
    }

    public function updateCardSize(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'council_card_size' => ['required', 'in:compact,standard,large'],
        ]);

        Setting::updateOrCreate(
            ['key' => 'council_card_size'],
            ['value' => $data['council_card_size'], 'group' => 'general']
        );

        return back()->with('status', 'Council member card size updated.');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $photo = $this->photoOptions($request);

        $data['photo'] = $request->hasFile('photo')
            ? ($request->boolean('optimize_photo', true)
                ? store_optimised_team_photo($request->file('photo'), null, $photo['width'], $photo['height'], $photo['quality'], $photo['crop'])
                : upload_media($request->file('photo'), 'team'))
            : null;

        TeamMember::create($data);

        return redirect()->route('admin.team.index')->with('status', 'Member added.');
    }

    public function edit(TeamMember $team): View
    {
        return view('admin.team.form', ['member' => $team]);
    }

    public function update(Request $request, TeamMember $team): RedirectResponse
    {
        $data = $this->validated($request);
        $photo = $this->photoOptions($request);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->boolean('optimize_photo', true)
                ? store_optimised_team_photo($request->file('photo'), $team->photo, $photo['width'], $photo['height'], $photo['quality'], $photo['crop'])
                : upload_media($request->file('photo'), 'team', $team->photo);
        } elseif ($request->boolean('reoptimize_photo') && $team->photo) {
            $optimised = optimise_existing_team_photo($team->photo, $photo['width'], $photo['height'], $photo['quality'], $photo['crop']);

            if (! $optimised) {
                return back()->withErrors([
                    'photo' => 'The current photo is not in the managed media folder and cannot be re-optimised. Upload a new photo instead.',
                ])->withInput();
            }

            $data['photo'] = $optimised;
        } else {
            $data['photo'] = $team->photo;
        }

        $team->update($data);

        return redirect()->route('admin.team.index')->with('status', 'Member updated.');
    }

    public function destroy(TeamMember $team): RedirectResponse
    {
        delete_media($team->photo);
        $team->delete();

        return redirect()->route('admin.team.index')->with('status', 'Member removed.');
    }

    private function photoOptions(Request $request): array
    {
        $data = $request->validate([
            'photo_width' => ['nullable', 'integer', 'min:200', 'max:2000'],
            'photo_height' => ['nullable', 'integer', 'min:200', 'max:2500'],
            'photo_quality' => ['nullable', 'integer', 'min:50', 'max:95'],
            'photo_crop' => ['nullable', 'boolean'],
        ]);

        return [
            'width' => (int) ($data['photo_width'] ?? 1000),
            'height' => (int) ($data['photo_height'] ?? 1250),
            'quality' => (int) ($data['photo_quality'] ?? 82),
            'crop' => $request->boolean('photo_crop'),
        ];
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'position' => ['required', 'string', 'max:150'],
            'organisation' => ['nullable', 'string', 'max:180'],
            'member_group' => ['required', 'in:leadership,council'],
            'bio' => ['nullable', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'email' => ['nullable', 'email', 'max:180'],
            'linkedin' => ['nullable', 'url', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
