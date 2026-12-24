<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\GuestProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login and Registration Pages
    |--------------------------------------------------------------------------
    */

    public function showLogin()
    {
        return view('auth.login');
    }

    public function showAdminLogin()
    {
        return view('auth.admin-login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function showAdminRegister()
    {
        return view('auth.admin-register');
    }

    /*
    |--------------------------------------------------------------------------
    | Student / Staff Forgot Password
    |--------------------------------------------------------------------------
    */

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function verifyForgotPassword(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'phone' => ['required', 'string', 'max:20'],
        ]);

        $email = strtolower(trim($validated['email']));

        $user = User::where('email', $email)
            ->where('phone', trim($validated['phone']))
            ->whereIn('role', ['student', 'staff'])
            ->where('is_active', true)
            ->first();

        if (!$user) {
            return back()
                ->withInput($request->only('email', 'phone'))
                ->withErrors([
                    'email' => 'The account details could not be verified. Please check your information.',
                ]);
        }

        $resetToken = Str::random(64);

        $request->session()->put('password_reset', [
            'user_id' => $user->id,
            'token_hash' => Hash::make($resetToken),
        ]);

        return view('auth.reset-password', [
            'resetToken' => $resetToken,
            'email' => $user->email,
        ]);
    }

    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $resetData = $request->session()->get('password_reset');

        if (
            !$resetData ||
            empty($resetData['user_id']) ||
            empty($resetData['token_hash']) ||
            !Hash::check($validated['token'], $resetData['token_hash'])
        ) {
            return redirect()
                ->route('password.request')
                ->withErrors([
                    'email' => 'Your password reset session is invalid or has expired. Please try again.',
                ]);
        }

        $user = User::where('id', $resetData['user_id'])
            ->whereIn('role', ['student', 'staff'])
            ->where('is_active', true)
            ->first();

        if (!$user) {
            $request->session()->forget('password_reset');

            return redirect()
                ->route('password.request')
                ->withErrors([
                    'email' => 'Unable to reset this account password.',
                ]);
        }

        $user->password = $validated['password'];
        $user->save();

        $request->session()->forget('password_reset');

        return redirect()
            ->route('login')
            ->with('success', 'Your password has been reset successfully. You can now sign in using your new password.');
    }

    /*
    |--------------------------------------------------------------------------
    | Student / Staff Login
    |--------------------------------------------------------------------------
    */

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt(
            $credentials,
            $request->boolean('remember')
        )) {
            throw ValidationException::withMessages([
                'email' => 'The email or password is incorrect.',
            ]);
        }

        $user = Auth::user();

        if (!$user->is_active) {
            return $this->rejectLogin(
                $request,
                'Your account has been deactivated. Please contact the administrator.'
            );
        }

        if (!in_array($user->role, ['student', 'staff'], true)) {
            return $this->rejectLogin(
                $request,
                'This is an administrator account. Please use the Admin Portal.'
            );
        }

        $request->session()->regenerate();

        return redirect()->route('user.dashboard');
    }

    /*
    |--------------------------------------------------------------------------
    | Administrator Login
    |--------------------------------------------------------------------------
    */

    public function adminLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'access_key' => ['required', 'string'],
        ]);

        $expectedKey = (string) config('services.admin_access_key', '');
        $submittedKey = (string) $credentials['access_key'];

        if (
            $expectedKey === '' ||
            !hash_equals($expectedKey, $submittedKey)
        ) {
            return back()
                ->withErrors([
                    'access_key' => 'Invalid Admin Access Key.',
                ])
                ->onlyInput('email');
        }

        if (!Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
        ], $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'The email or password is incorrect.',
            ]);
        }

        $user = Auth::user();

        if (!$user->is_active) {
            return $this->rejectLogin(
                $request,
                'This administrator account has been deactivated.'
            );
        }

        if ($user->role !== 'admin') {
            return $this->rejectLogin(
                $request,
                'Access denied. This account is not registered as an administrator.'
            );
        }

        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    /*
    |--------------------------------------------------------------------------
    | Administrator Registration
    |--------------------------------------------------------------------------
    */

    public function adminRegister(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'access_key' => ['required', 'string'],
        ]);

        $expectedKey = (string) config('services.admin_access_key', '');
        $submittedKey = (string) $validated['access_key'];

        if (
            $expectedKey === '' ||
            !hash_equals($expectedKey, $submittedKey)
        ) {
            return back()
                ->withErrors([
                    'access_key' => 'Invalid Admin Access Key. Registration denied.',
                ])
                ->withInput(
                    $request->except([
                        'password',
                        'password_confirmation',
                        'access_key',
                    ])
                );
        }

        $email = strtolower(trim($validated['email']));

        User::create([
            'name' => trim($validated['name']),
            'email' => $email,
            'password' => $validated['password'],
            'role' => 'admin',
            'is_active' => true,
        ]);

        return redirect()
            ->route('admin.login')
            ->with(
                'success',
                'Administrator account created successfully. You can now log in using your own credentials.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Reject Incorrect Login
    |--------------------------------------------------------------------------
    */

    private function rejectLogin(Request $request, string $message)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return back()
            ->withErrors([
                'email' => $message,
            ])
            ->onlyInput('email');
    }

    /*
    |--------------------------------------------------------------------------
    | Student / Staff Registration
    |--------------------------------------------------------------------------
    */

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $email = strtolower(trim($validated['email']));

        if (str_ends_with($email, '@student.uitm.edu.my')) {
            $role = 'student';
        } elseif (
            str_ends_with($email, '@uitm.edu.my') &&
            !str_ends_with($email, '@student.uitm.edu.my')
        ) {
            $role = 'staff';
        } else {
            return back()
                ->withInput(
                    $request->except([
                        'password',
                        'password_confirmation',
                    ])
                )
                ->withErrors([
                    'email' => 'Please use a valid UiTM student or staff email address.',
                ]);
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $email,
            'phone' => $validated['phone'] ?? null,
            'password' => $validated['password'],
            'role' => $role,
            'is_active' => true,
        ]);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()
            ->route('user.dashboard')
            ->with(
                'success',
                'Your account has been created successfully. Welcome!'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Student / Staff Logout
    |--------------------------------------------------------------------------
    */

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'You have logged out successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Guest Parking Access
    |--------------------------------------------------------------------------
    */

    public function guestAccess(Request $request)
    {
        $mode = $request->input('mode', 'new');

        if (!in_array($mode, ['new', 'returning'], true)) {
            abort(422, 'Invalid guest access type.');
        }

        if ($mode === 'new') {
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'phone' => ['required', 'string', 'max:20'],
                'ic_last4' => ['required', 'digits:4'],
            ]);

            $guestToken = (string) Str::uuid();

            $guest = GuestProfile::create([
                'name' => trim($validated['name']),
                'phone' => trim($validated['phone']),
                'ic_last4' => $validated['ic_last4'],
                'guest_token' => $guestToken,
            ]);

            $request->session()->put('guest_user', [
                'name' => $guest->name,
                'phone' => $guest->phone,
                'ic_last4' => $guest->ic_last4,
                'token' => $guest->guest_token,
            ]);

            $request->session()->regenerate();

            return redirect()
                ->route('guest.dashboard')
                ->with('success', 'Guest access created successfully.')
                ->with('guest_reference_code', $guest->guest_token);
        }

        $validated = $request->validate([
            'guest_token' => ['required', 'uuid'],
            'phone' => ['required', 'string', 'max:20'],
        ]);

        $guest = GuestProfile::where(
            'guest_token',
            $validated['guest_token']
        )
            ->where('phone', trim($validated['phone']))
            ->first();

        if (!$guest) {
            return back()
                ->withInput($request->only('guest_token'))
                ->withErrors([
                    'guest_token' => 'Invalid Guest Reference Code or phone number.',
                ]);
        }

        $request->session()->put('guest_user', [
            'name' => $guest->name,
            'phone' => $guest->phone,
            'ic_last4' => $guest->ic_last4,
            'token' => $guest->guest_token,
        ]);

        $request->session()->regenerate();

        return redirect()
            ->route('guest.dashboard')
            ->with('success', 'Welcome back, ' . $guest->name . '!');
    }

    /*
    |--------------------------------------------------------------------------
    | Retrieve Forgotten Guest Reference Code
    |--------------------------------------------------------------------------
    */

    public function retrieveGuestReference(Request $request)
    {
        $validated = $request->validate([
            'phone' => ['required', 'string', 'max:20'],
            'ic_last4' => ['required', 'digits:4'],
        ]);

        $guest = GuestProfile::where(
            'phone',
            trim($validated['phone'])
        )
            ->where('ic_last4', $validated['ic_last4'])
            ->first();

        if (!$guest) {
            return back()
                ->withInput($request->only('phone'))
                ->withErrors([
                    'phone' => 'No Guest Profile matches the provided phone number and IC digits.',
                ]);
        }

        return view('auth.guest-reference-recovered', [
            'guest' => $guest,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Guest Logout
    |--------------------------------------------------------------------------
    */

    public function guestLogout(Request $request)
    {
        $request->session()->forget('guest_user');

        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Guest session ended successfully.');
    }
}
