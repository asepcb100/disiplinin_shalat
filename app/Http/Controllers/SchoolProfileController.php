<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateSchoolProfileRequest;
use App\Models\SchoolProfile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;

class SchoolProfileController extends Controller
{
    public function edit()
    {
        $profile = SchoolProfile::current();

        return view('master.school-profile', compact('profile'));
    }

    public function update(UpdateSchoolProfileRequest $request)
    {
        $profile = SchoolProfile::current();
        $data = $request->validated();

        $manager = new ImageManager(new Driver);
        $uploadPath = public_path('uploads/profiles');

        if (! File::exists($uploadPath)) {
            File::makeDirectory($uploadPath, 0755, true);
        }

        $imageFields = [
            'logo' => 'logo_path',
            'image_background' => 'image_background',
            'school_stamp' => 'school_stamp_path',
            'principal_signature' => 'principal_signature_path',
        ];

        foreach ($imageFields as $input => $dbField) {
            if ($request->hasFile($input)) {
                // Delete old file if exists
                if ($profile->{$dbField} && File::exists(public_path($profile->{$dbField}))) {
                    File::delete(public_path($profile->{$dbField}));
                }

                // Process new file and convert to webp
                $file = $request->file($input);
                $filename = $input.'_'.time().'_'.Str::random(5).'.webp';

                $image = $manager->decode($file->getRealPath());
                $image->encode(new WebpEncoder(80))->save($uploadPath.'/'.$filename);

                $data[$dbField] = 'uploads/profiles/'.$filename;
            }
        }

        // Remove raw file inputs from data array to avoid SQL error.
        // Keep image_background because its uploaded field name matches the DB column name.
        unset($data['logo'], $data['school_stamp'], $data['principal_signature']);

        $profile->update($data);

        return redirect()->back()->with('success', 'Profil Sekolah berhasil diperbarui.');
    }
}
