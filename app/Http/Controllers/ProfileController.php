<?php

namespace App\Http\Controllers;

use App\Http\Requests\Profile\ChangePasswordRequest;
use App\Http\Requests\Profile\ChangeProfilePictureRequest;
use App\Http\Requests\Profile\ProfileEditRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function editView(Request $request): View
    {
        $section = "edit-profile";
        if (($request->filled('section')) && ($request->section == 'change-password')) {
            $section = $request->section;
        }

        return view('profile.edit', [
            'user' => $request->user(),
        ], compact('section'));
    }

    public function changePasswordView(){
        return view('profile.partials.update-password-form');
    }

    /**
     * Update the user's profile information.
     */
    public function editData(ProfileEditRequest $request): RedirectResponse
    {
        // Retrieve the authenticated user
        $user = $request->user();

        // Assign the validated data to the user model
        $user->fill($request->validated());

        // Save the updated user to the database
        $user->save();

        // Redirect with a success message
        return Redirect::route('profile.edit.view')->with('success', 'Profile updated successfully!');
    }

    public function changePasswordData(ChangePasswordRequest $request): RedirectResponse
    {
        // Retrieve the authenticated user
        $user = $request->user();

        // Update the password
        $user->password = Hash::make($request->input('password'));
        $user->save();

        // Redirect with success message
        return redirect()->route('profile.edit.view', ['section' => 'change-password'])->with('success', 'Password updated successfully!');
    }

    public function changeProfilePictureData(ChangeProfilePictureRequest $request): RedirectResponse
    {
        // Retrieve the authenticated user
        $user = $request->user();

        // Get the old photo URL and file name
        $oldPhotoUrl = $user->photo_url;

        // If there is an old photo, delete it from storage
        if ($oldPhotoUrl) {
            // Extract the file name from the URL
            $oldFileName = Str::replaceFirst(env('APP_URL') . '/storage/', '', $oldPhotoUrl);

            // Delete the old file from storage
            Storage::disk('public')->delete($oldFileName);
        }

        $path = $request->file('file')->store("images/profile", 'public');
        $urlImage = env('APP_URL') . Storage::url($path);

        // Update the photo url
        $user->photo_url = $urlImage;
        $user->save();

        // Redirect with success message
        return redirect()->route('profile.edit.view')->with('success', 'Profile picture updated successfully!');
    }
}
