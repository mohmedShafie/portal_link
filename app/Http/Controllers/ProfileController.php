<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use App\Models\ProfileField;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->safe()->except(['image', 'links', 'contacts', 'fields']);
        if ($request->hasFile('image')) {
            if ($user->image_path) {
                Storage::disk('public')->delete($user->image_path);
            } $data['image_path'] = $request->file('image')->store('profiles', 'public');
        }
        $user->update($data);
        $user->socialLinks()->delete();
        foreach ($request->validated('links', []) as $index => $link) {
            $user->socialLinks()->create($link + ['sort_order' => $index]);
        }
        $user->contactMethods()->delete();
        foreach ($request->validated('contacts', []) as $index => $contact) {
            $user->contactMethods()->create($contact + ['sort_order' => $index]);
        }
        $allowed = ProfileField::where('is_active', true)->pluck('id');
        foreach ($request->validated('fields', []) as $fieldId => $value) {
            if ($allowed->contains((int) $fieldId) && filled($value)) {
                $user->fieldValues()->updateOrCreate(['profile_field_id' => $fieldId], ['value' => $value]);
            } else {
                $user->fieldValues()->where('profile_field_id', $fieldId)->delete();
            }
        }

        return back()->with('success', 'Profile updated.');
    }
}
