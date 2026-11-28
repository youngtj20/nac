<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AddressCode;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AddressCodeController extends Controller
{
    public function index(Request $request): View
    {
        $codes = AddressCode::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->input('q').'%';
                $query->where(fn ($q) => $q->where('code', 'like', $term)->orWhere('area', 'like', $term)->orWhere('lga', 'like', $term)->orWhere('state', 'like', $term));
            })
            ->orderBy('state')
            ->orderBy('lga')
            ->orderBy('area')
            ->paginate(20)
            ->withQueryString();

        return view('admin.address-codes.index', compact('codes'));
    }

    public function create(): View
    {
        return view('admin.address-codes.form', ['addressCode' => new AddressCode]);
    }

    public function store(Request $request): RedirectResponse
    {
        AddressCode::create($this->validated($request));

        return redirect()->route('admin.address-codes.index')->with('status', 'Address record created.');
    }

    public function edit(AddressCode $addressCode): View
    {
        return view('admin.address-codes.form', compact('addressCode'));
    }

    public function update(Request $request, AddressCode $addressCode): RedirectResponse
    {
        $addressCode->update($this->validated($request, $addressCode));

        return redirect()->route('admin.address-codes.index')->with('status', 'Address record updated.');
    }

    public function destroy(AddressCode $addressCode): RedirectResponse
    {
        $addressCode->delete();

        return redirect()->route('admin.address-codes.index')->with('status', 'Address record deleted.');
    }

    private function validated(Request $request, ?AddressCode $ignore = null): array
    {
        return $request->validate([
            'code' => ['required', 'string', 'max:40', 'unique:address_codes,code'.($ignore ? ','.$ignore->id : '')],
            'state' => ['required', 'string', 'max:100'],
            'lga' => ['required', 'string', 'max:150'],
            'ward' => ['nullable', 'string', 'max:150'],
            'area' => ['required', 'string', 'max:150'],
            'street' => ['nullable', 'string', 'max:180'],
        ]);
    }
}
