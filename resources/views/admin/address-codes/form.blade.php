@extends('layouts.admin')

@section('title', $addressCode->exists ? 'Edit address record' : 'New address record')
@section('heading', $addressCode->exists ? 'Edit address record' : 'New address record')

@section('content')
    <x-admin.page-header
        :title="$addressCode->exists ? 'Edit address record' : 'New address record'"
        subtitle="Records are published instantly to the public address verification lookup."
        :back="route('admin.address-codes.index')"
    />

    <form action="{{ $addressCode->exists ? route('admin.address-codes.update', $addressCode) : route('admin.address-codes.store') }}" method="POST" class="max-w-3xl">
        @csrf
        @if ($addressCode->exists) @method('PUT') @endif

        <div class="admin-card space-y-4 p-5 sm:p-6">
            <x-admin.text-field name="code" label="Digital address reference" :value="$addressCode->code" required placeholder="NG-FC-AMAC-4K7Q" hint="Format: NG-STATE-LGA-CODE. Must be unique." />
            <div class="grid gap-4 sm:grid-cols-2">
                <x-admin.text-field name="state" label="State / territory" :value="$addressCode->state" required placeholder="e.g. Lagos" list="state-options" />
                <datalist id="state-options">
                    @foreach (['Federal Capital Territory', 'Abia', 'Adamawa', 'Akwa Ibom', 'Anambra', 'Bauchi', 'Bayelsa', 'Benue', 'Borno', 'Cross River', 'Delta', 'Ebonyi', 'Edo', 'Ekiti', 'Enugu', 'Gombe', 'Imo', 'Jigawa', 'Kaduna', 'Kano', 'Katsina', 'Kebbi', 'Kogi', 'Kwara', 'Lagos', 'Nasarawa', 'Niger', 'Ogun', 'Ondo', 'Osun', 'Oyo', 'Plateau', 'Rivers', 'Sokoto', 'Taraba', 'Yobe', 'Zamfara'] as $state)
                        <option value="{{ $state }}"></option>
                    @endforeach
                </datalist>
                <x-admin.text-field name="lga" label="Local government area" :value="$addressCode->lga" required />
                <x-admin.text-field name="ward" label="Ward" :value="$addressCode->ward" />
                <x-admin.text-field name="area" label="Area / district" :value="$addressCode->area" required />
            </div>
            <x-admin.text-field name="street" label="Street" :value="$addressCode->street" placeholder="e.g. Constitution Avenue" />
        </div>

        <div class="mt-5 flex items-center gap-2.5">
            <button type="submit" class="admin-btn-primary">
                <x-icon name="check" class="h-4 w-4" />
                {{ $addressCode->exists ? 'Save changes' : 'Create record' }}
            </button>
            <a href="{{ route('admin.address-codes.index') }}" class="admin-btn-light">Cancel</a>
        </div>
    </form>
@endsection
