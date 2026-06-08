<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index()
    {
        return view('staff.profile');
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([

            'name' => 'required',

            'email' => 'required|email|unique:users,email,' . $user->id,

            'old_password' => 'nullable',

            'cropped_image' => 'nullable|string',

            'password' => 'nullable|min:8',

        ], [

            'password.min' => 'Password minimal 8 karakter',

            'email.unique' => 'Email sudah digunakan',

        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->cropped_image) {

            $image = $request->cropped_image;

            $image = str_replace(
                'data:image/png;base64,',
                '',
                $image
            );

            $image = str_replace(' ', '+', $image);

            $imageName = 'profiles/' . Str::random(10) . '.png';

            Storage::disk('public')->put(
                $imageName,
                base64_decode($image)
            );

            $user->photo = $imageName;
        }

        $passwordUpdated = false;

        if ($request->password) {

            if (!$request->old_password) {

                return back()->withErrors([
                    'old_password' => 'Password lama wajib diisi'
                ]);
            }

            if (!Hash::check($request->old_password, $user->password)) {

                return back()->withErrors([
                    'old_password' => 'Password lama tidak sesuai'
                ]);
            }

            $user->password = Hash::make($request->password);

            $passwordUpdated = true;
        }

        $user->save();

        if ($passwordUpdated) {

            return back()->with(
                'success',
                'Profile dan password berhasil diupdate'
            );
        }

        return back()->with(
            'success',
            'Profile berhasil diupdate'
        );
    }
}
