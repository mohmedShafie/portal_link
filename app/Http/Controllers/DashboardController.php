<?php

namespace App\Http\Controllers;

use App\Models\ProfileField;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->loadCount(['products', 'orders'])->load(['orders' => fn ($query) => $query->latest()->limit(5), 'orders.items']);

        return view('dashboard', compact('user'));
    }

    public function profile(Request $request): View
    {
        $user = $request->user()->load(['socialLinks', 'contactMethods', 'fieldValues', 'galleryImages']);

        return view('dashboard.profile', ['user' => $user, 'fields' => ProfileField::where('is_active', true)->orderBy('sort_order')->get()]);
    }

    public function products(Request $request): View
    {
        return view('dashboard.products', ['user' => $request->user()->load('productSections.products')]);
    }

    public function orders(Request $request): View
    {
        return view('dashboard.orders', ['user' => $request->user(), 'orders' => $request->user()->orders()->with('items')->latest()->paginate(15)]);
    }
}
