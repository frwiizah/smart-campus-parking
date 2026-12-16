<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Display All Users
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $query = User::query()
            ->whereIn('role', ['student', 'staff']);

        // Search by name or email
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        // Filter by role
        if (in_array($request->role, ['student', 'staff'], true)) {
            $query->where('role', $request->role);
        }

        // Filter by account status
        if ($request->status === 'active') {
            $query->where('is_active', true);
        } elseif ($request->status === 'inactive') {
            $query->where('is_active', false);
        }

        $users = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    /*
    |--------------------------------------------------------------------------
    | Display User Details
    |--------------------------------------------------------------------------
    */

    public function show(User $user)
    {
        // Only Student and Staff accounts can be viewed here.
        abort_unless(
            in_array($user->role, ['student', 'staff'], true),
            404
        );

        return view('admin.users.show', compact('user'));
    }

    /*
    |--------------------------------------------------------------------------
    | Activate / Deactivate User Account
    |--------------------------------------------------------------------------
    */

    public function toggleStatus(User $user)
    {
        // Prevent changing Admin accounts.
        abort_unless(
            in_array($user->role, ['student', 'staff'], true),
            404
        );

        $newStatus = !$user->is_active;

        $user->forceFill([
            'is_active' => $newStatus,
        ])->save();

        $message = $newStatus
            ? 'User account has been activated successfully.'
            : 'User account has been deactivated successfully.';

        return redirect()
            ->route('admin.users.index')
            ->with('success', $message);
    }
}
