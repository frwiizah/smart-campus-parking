<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

        // Verify shared Admin Access Key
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

        // Verify administrator email and password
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

        // Verify shared Admin Access Key before creating account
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

        // Create a separate administrator account
        User::create([
            'name' => trim($validated['name']),
            'email' => $email,
            'password' => $validated['password'],
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Do not automatically log in.
        // The new administrator must use the Admin Login page.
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
            'phone' => ['nullable', 'string', 'max:20'],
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
    | Logout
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
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'phone' => ['required', 'string', 'max:20'],
        'ic_last4' => ['required', 'digits:4'],
    ]);

    // Store guest information in the session.
    $request->session()->put('guest_user', [
        'name' => $validated['name'],
        'phone' => $validated['phone'],
        'ic_last4' => $validated['ic_last4'],
        'token' => (string) \Illuminate\Support\Str::uuid(),
    ]);

    // Regenerate the session ID for security.
    $request->session()->regenerate();

    return redirect()->route('guest.dashboard');
}


public function guestLogout(Request $request)
{
    $request->session()->forget('guest_user');

    $request->session()->regenerateToken();

    return redirect()->route('login');
}

}