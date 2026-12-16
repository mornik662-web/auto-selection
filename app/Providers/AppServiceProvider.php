<?php

namespace App\Providers;

use App\Models\Car;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use App\Models\Comment;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // управлять машиной может либо её владелец, либо админ
        Gate::define('manage-car', function (User $user, Car $car) {
            return $user->isAdmin() || $user->id === $car->user_id;
        });

        Gate::define('admin-only', function (User $user) {
            return $user->isAdmin();
        });
        
        Gate::define('delete-comment', function (User $user, Comment $comment) {
            return $user->isAdmin() || $user->id === $comment->user_id;
        });
    }
}