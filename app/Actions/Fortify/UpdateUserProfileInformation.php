<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\UpdatesUserProfileInformation;

/**
 * Lets an employee update their own contact details and profile photograph
 * from "My Profile". Department, job title and role are managed by administrators.
 */
class UpdateUserProfileInformation implements UpdatesUserProfileInformation
{
    /**
     * Validate and update the given user's profile information.
     *
     * @param  array<string, mixed>  $input
     *
     * @throws ValidationException
     */
    public function update(User $user, array $input): void
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+()\-\s]+$/'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_photo' => ['nullable', 'boolean'],
        ])->validateWithBag('updateProfileInformation');

        $photoPath = $user->profile_photo_path;

        if (! empty($input['remove_photo']) && $photoPath !== null) {
            Storage::disk('public')->delete($photoPath);
            $photoPath = null;
        }

        if (isset($input['photo']) && $input['photo'] instanceof UploadedFile) {
            if ($photoPath !== null) {
                Storage::disk('public')->delete($photoPath);
            }
            $photoPath = $input['photo']->store('profile-photos', 'public');
        }

        $user->forceFill([
            'name' => $input['name'],
            'email' => $input['email'],
            'phone' => $input['phone'] ?? null,
            'profile_photo_path' => $photoPath,
        ])->save();
    }
}
