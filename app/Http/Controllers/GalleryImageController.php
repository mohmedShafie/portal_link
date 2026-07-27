<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGalleryImagesRequest;
use App\Models\GalleryImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryImageController extends Controller
{
    public function store(StoreGalleryImagesRequest $request): RedirectResponse
    {
        $start = $request->user()->galleryImages()->max('sort_order') ?? 0;
        foreach ($request->file('images') as $index => $image) {
            $request->user()->galleryImages()->create(['image_path' => $image->store('galleries', 'public'), 'sort_order' => $start + $index + 1]);
        }

        return back()->with('success', 'Gallery images added.');
    }

    public function destroy(Request $request, GalleryImage $galleryImage): RedirectResponse
    {
        abort_unless($galleryImage->user_id === $request->user()->id, 403);
        Storage::disk('public')->delete($galleryImage->image_path);
        $galleryImage->delete();

        return back()->with('success', 'Gallery image removed.');
    }
}
