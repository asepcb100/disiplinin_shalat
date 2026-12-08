<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        $removeAvatar = $request->boolean('remove_avatar');
        if ($removeAvatar && ! $request->hasFile('avatar')) {
            if ($user->avatar_url && File::exists(public_path($user->avatar_url))) {
                File::delete(public_path($user->avatar_url));
            }
            $data['avatar_url'] = null;
        }

        if ($request->hasFile('avatar') && $request->file('avatar')->isValid()) {
            $uploadPath = public_path('uploads/avatars');
            if (! File::exists($uploadPath)) {
                File::makeDirectory($uploadPath, 0755, true);
            }

            if ($user->avatar_url && File::exists(public_path($user->avatar_url))) {
                File::delete(public_path($user->avatar_url));
            }

            $manager = new ImageManager(new Driver);
            $filename = 'avatar_'.$user->id.'_'.time().'_'.Str::random(5).'.webp';
            $image = $manager->decode($request->file('avatar')->getRealPath());
            $image->scaleDown(width: 512, height: 512)->encode(new WebpEncoder(80))->save($uploadPath.'/'.$filename);
            $data['avatar_url'] = 'uploads/avatars/'.$filename;
        }

        unset($data['avatar'], $data['remove_avatar']);
        $user->fill($data);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        if ($user->hasRole('student') && $user->student) {
            $user->student->fill($request->only([
                'nis', 'nisn', 'birthplace', 'date_of_birth', 'gender', 'parent_name', 'parent_phone',
            ]))->save();
        }

        if ($user->hasRole('teacher') && $user->teacher) {
            $user->teacher->fill($request->only([
                'employee_number', 'specialization', 'max_hours_per_week',
            ]))->save();
        }

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
