<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use App\Services\FileUploadService;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'string', 'in:member,admin'],
            'profile_photo' => ['nullable', 'image', 'max:10240'], // 10MB max
        ]);

        $profilePhotoPath = null;

        // Handle profile photo upload
        if ($request->hasFile('profile_photo')) {
            $fileUploadService = new FileUploadService();
            $profilePhotoPath = $fileUploadService->uploadProfilePhoto($request->file('profile_photo'));
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'profile_photo' => $profilePhotoPath,
        ]);

        // Assign role to user
        try {
            $user->assignRole($request->role);
        } catch (\Spatie\Permission\Exceptions\RoleDoesNotExist $e) {
            // If role doesn't exist, create it and then assign
            \Spatie\Permission\Models\Role::firstOrCreate(['name' => $request->role]);
            $user->assignRole($request->role);
        }

        event(new Registered($user));

        Auth::login($user);

        // Redirect based on user role
        if ($user->hasRole('admin')) {
            return redirect(route('admin.dashboard', absolute: false));
        } else {
            return redirect(route('member.dashboard', absolute: false));
        }
    }


}
