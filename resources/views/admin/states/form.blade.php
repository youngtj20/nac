@extends('layouts.admin')

@section('title', $state->exists ? 'Edit state profile' : 'New state profile')
@section('heading', $state->exists ? 'Edit state profile' : 'New state profile')

@section('content')
    <x-admin.page-header
        :title="$state->exists ? 'Edit '.$state->name : 'New state profile'"
        subtitle="Profiles power the public states directory, implementation tracker and map."
        :back="route('admin.states.index')"
    />

    <form action="{{ $state->exists ? route('admin.states.update', $state) : route('admin.states.store') }}" method="POST">
        @csrf
        @if ($state->exists) @method('PUT') @endif

        <div class="grid gap-5 lg:grid-cols-3">
            <div class="space-y-5 lg:col-span-2">
                <div class="admin-card space-y-4 p-5 sm:p-6">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-admin.text-field name="name" label="State name" :value="$state->name" required />
                        <x-admin.text-field name="code" label="ISO code" :value="$state->code" required placeholder="e.g. LA" hint="Two-letter state code used in digital references." />
                        <x-admin.text-field name="capital" label="Capital" :value="$state->capital" />
                        <x-admin.select-field name="zone" label="Geopolitical zone" :options="[
                            'North Central' => 'North Central',
                            'North East' => 'North East',
                            'North West' => 'North West',
                            'South East' => 'South East',
                            'South South' => 'South South',
                            'South West' => 'South West',
                        ]" :selected="$state->zone" required />
                        <x-admin.text-field name="slug" label="URL slug" :value="$state->slug" placeholder="leave-blank-to-generate" hint="Leave blank to generate automatically." />
                        <x-admin.text-field name="sort_order" label="Sort order" type="number" :value="$state->sort_order ?? 0" min="0" />
                    </div>
                    <x-admin.textarea-field name="summary" label="Profile summary" :value="$state->summary" :rows="4" placeholder="Short description of the state's addressing implementation." />
                </div>

                <div class="admin-card space-y-4 p-5 sm:p-6">
                    <h2 class="font-display text-[13.5px] font-semibold text-slate-900">Implementation</h2>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-admin.text-field name="lgas_total" label="Total LGAs" type="number" :value="$state->lgas_total ?? 0" min="0" />
                        <x-admin.text-field name="lgas_participating" label="Participating LGAs" type="number" :value="$state->lgas_participating" min="0" hint="Leave blank if to be confirmed." />
                        <x-admin.select-field name="committee_status" label="Committee status" :options="[
                            'Constituted' => 'Constituted',
                            'In progress' => 'In progress',
                            'Not yet constituted' => 'Not yet constituted',
                        ]" :selected="$state->committee_status" required />
                        <x-admin.select-field name="implementation_status" label="Implementation status" :options="[
                            'Engagement' => 'Engagement',
                            'Assessment' => 'Assessment',
                            'Implementation' => 'Implementation',
                            'Advanced' => 'Advanced',
                        ]" :selected="$state->implementation_status" required />
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-admin.text-field name="focal_officer" label="Focal officer" :value="$state->focal_officer" />
                        <x-admin.text-field name="focal_email" label="Focal officer email" type="email" :value="$state->focal_email" />
                    </div>
                    <x-admin.toggle name="is_active" label="Active" :checked="$state->is_active" description="Inactive profiles are hidden from the public directory." />
                </div>
            </div>

            <aside class="space-y-5">
                <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-[11.5px] leading-relaxed text-amber-800">
                    <p class="font-semibold">Display only verified data</p>
                    <p class="mt-1">The 2017 Standard and the proposal recommend publishing implementation figures only after verification by the Secretariat. The current seeded figures are illustrative.</p>
                </div>
                <div class="admin-card flex flex-col gap-2.5 p-5">
                    <button type="submit" class="admin-btn-primary w-full">
                        <x-icon name="check" class="h-4 w-4" />
                        {{ $state->exists ? 'Save changes' : 'Create state profile' }}
                    </button>
                    <a href="{{ route('admin.states.index') }}" class="admin-btn-light w-full">Cancel</a>
                    @if ($state->exists)
                        <a href="{{ route('states.show', $state) }}" target="_blank" rel="noopener" class="mt-1 text-center text-[11.5px] font-medium text-slate-400 hover:text-brand-700">View public profile</a>
                    @endif
                </div>
            </aside>
        </div>
    </form>
@endsection
