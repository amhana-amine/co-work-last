<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class UserController extends Controller
{
    // Middleware is handled in routes/web.php

    /**
     * Display a listing of users
     */
    public function index(Request $request): View
    {
        $query = User::with('roles');

        // Filter by role
        if ($request->filled('role')) {
            $query->role($request->role);
        }

        // Search by name or email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Display the specified user
     */
    public function show(User $user): View
    {
        $user->load(['roles', 'bookings.space']);
        return view('admin.users.show', compact('user'));
    }

    /**
     * Remove the specified user from storage
     */
    public function destroy(User $user): RedirectResponse
    {
        // Prevent admin from deleting themselves
        if ($user->id === Auth::id()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'You cannot delete your own account.');
        }

        // Prevent deleting other admins
        if ($user->hasRole('admin')) {
            return redirect()->route('admin.users.index')
                ->with('error', 'You cannot delete other admin accounts.');
        }

        // Delete user's profile photo if exists
        if ($user->profile_photo) {
            $fileUploadService = new \App\Services\FileUploadService();
            $fileUploadService->deleteFile($user->profile_photo);
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }
}
