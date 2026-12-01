<?php

namespace App\Http\Controllers;

use App\Models\Official;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OfficialController extends Controller
{
    public function index(): View
    {
        return view('pages.reference.official.index', [
            'data' => Official::latest()->paginate(10),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'position' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:officials,email'],
            'is_active' => ['nullable'],
        ]);
        $validated['is_active'] = $request->has('is_active');
        Official::create($validated);
        return back()->with('success', __('menu.general.success'));
    }

    public function update(Request $request, Official $official): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'position' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('officials', 'email')->ignore($official->id)],
            'is_active' => ['nullable'],
        ]);
        $validated['is_active'] = $request->has('is_active');
        $official->update($validated);
        return back()->with('success', __('menu.general.success'));
    }

    public function destroy(Official $official): RedirectResponse
    {
        $official->delete();
        return back()->with('success', __('menu.general.success'));
    }
}
