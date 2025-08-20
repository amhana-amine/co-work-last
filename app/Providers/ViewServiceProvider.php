<?php

namespace App\Providers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Share user permissions with all views
        View::composer('*', function ($view) {
            if (Auth::check()) {
                $user = Auth::user();
                $view->with([
                    'userPermissions' => [
                        'canCreateSpaces' => $user->can('create-spaces'),
                        'canEditSpaces' => $user->can('edit-spaces'),
                        'canDeleteSpaces' => $user->can('delete-spaces'),
                        'canViewSpaces' => $user->can('view-spaces'),
                        'canDeleteUsers' => $user->can('delete-users'),
                        'canViewUsers' => $user->can('view-users'),
                        'canCreateBookings' => $user->can('create-bookings'),
                        'canViewBookings' => $user->can('view-bookings'),
                        'canCancelBookings' => $user->can('cancel-bookings'),
                        'canViewStatistics' => $user->can('view-statistics'),
                        'canEditProfile' => $user->can('edit-profile'),
                        'isAdmin' => $user->hasRole('admin'),
                        'isMember' => $user->hasRole('member'),
                    ]
                ]);
            }
        });
    }
}
