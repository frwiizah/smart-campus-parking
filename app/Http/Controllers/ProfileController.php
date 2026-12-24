<?php

namespace App\Http\Controllers;

use App\Models\GuestProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Display Admin Profile
    |--------------------------------------------------------------------------
    */

    public function adminIndex()
    {
        return view('profile.index', [
            'user' => Auth::user(),
            'layout' => 'layouts.app',
            'profileRoute' => 'admin.profile.update',
            'passwordRoute' => 'admin.profile.password',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Display Student / Staff Profile
    |--------------------------------------------------------------------------
    */

    public function userIndex()
    {
        $user = Auth::user();

        return view('profile.index', [
            'user' => $user,
            'layout' => 'layouts.portal',
            'displayName' => $user->name,
            'role' => $user->role,
            'dashboardRoute' => route('user.dashboard'),
            'logoutRoute' => route('logout'),
            'profileRoute' => 'user.profile.update',
            'passwordRoute' => 'user.profile.password',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Display Guest Profile
    |--------------------------------------------------------------------------
    */

    public function guestIndex()
    {
        $guest = session('guest_user');

        if (!$guest || empty($guest['token'])) {
            return redirect()
                ->route('guest.access')
                ->with('error', 'Please complete Guest Access first.');
        }

        $guestProfile = GuestProfile::where(
            'guest_token',
            $guest['token']
        )->firstOrFail();

        return view('profile.guest', [
            'guest' => $guestProfile,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Update Profile Information
    |--------------------------------------------------------------------------
    */

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'phone' => [
                'nullable',
                'string',
                'max:20',
            ],
        ]);

        $emailChanged = $user->email !== $validated['email'];

        $user->forceFill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'email_verified_at' => $emailChanged
                ? null
                : $user->email_verified_at,
        ])->save();

        return redirect()
            ->back()
            ->with('success', 'Profile information updated successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Change Password
    |--------------------------------------------------------------------------
    */

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => [
                'required',
                'string',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        $user = Auth::user();

        if (!Hash::check($validated['current_password'], $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'Your current password is incorrect.',
            ]);
        }

        $user->forceFill([
            'password' => Hash::make($validated['password']),
        ])->save();

        return redirect()
            ->back()
            ->with('success', 'Your password has been changed successfully.');
    }
}
