<?php

namespace App\Http\Controllers;

use App\Models\ProductSection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProductSectionController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:100']]);
        $request->user()->productSections()->create($data);

        return back()->with('success', 'Section added.');
    }

    public function destroy(Request $request, ProductSection $section): RedirectResponse
    {
        abort_unless($section->user_id === $request->user()->id, 403);
        $section->delete();

        return back()->with('success', 'Section deleted.');
    }
}
