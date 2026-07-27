<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class PublicProfileController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(User $user): View
    {
        abort_unless($user->is_published, 404);
        $user->load(['socialLinks' => fn ($query) => $query->orderBy('sort_order'), 'contactMethods' => fn ($query) => $query->orderBy('sort_order'), 'galleryImages' => fn ($query) => $query->orderBy('sort_order'), 'fieldValues.field', 'productSections' => fn ($query) => $query->orderBy('sort_order'), 'productSections.products' => fn ($query) => $query->where('is_active', true)]);

        return view('public-profile', compact('user'));
    }
}
