<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StoreController extends Controller
{
    public function index(): View
    {
        return view('admin.stores.index', ['stores' => Store::query()->orderBy('city')->paginate(15)]);
    }

    public function create(): View
    {
        return view('admin.stores.form', ['store' => new Store(['is_active' => true, 'timings' => '10:30 AM - 9:30 PM'])]);
    }

    public function store(Request $request): RedirectResponse
    {
        Store::query()->create($this->validatedData($request));

        return redirect()->route('admin.stores.index')->with('success', 'Store added!');
    }

    public function edit(Store $store): View
    {
        return view('admin.stores.form', ['store' => $store]);
    }

    public function update(Request $request, Store $store): RedirectResponse
    {
        $store->update($this->validatedData($request));

        return redirect()->route('admin.stores.index')->with('success', 'Store updated!');
    }

    public function destroy(Store $store): RedirectResponse
    {
        $store->delete();

        return redirect()->route('admin.stores.index')->with('success', 'Store removed.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'city' => ['required', 'string', 'max:80'],
            'state' => ['required', 'string', 'max:80'],
            'address' => ['required', 'string', 'max:400'],
            'pincode' => ['required', 'string', 'max:15'],
            'phone' => ['nullable', 'string', 'max:30'],
            'timings' => ['nullable', 'string', 'max:100'],
        ]);

        return $validated + ['is_active' => $request->boolean('is_active')];
    }
}
