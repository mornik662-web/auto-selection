<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class UserController extends Controller
{
    // Список всех пользователей с подсчётом активных автомобилей
    public function index(): View
    {
        $users = User::withCount('cars')->latest()->get();

        return view('users.index', compact('users'));
    }

    // Автомобили конкретного пользователя
    public function cars(User $user): View
    {
        // Если просматривает админ — показываем и удалённые записи
        if (Auth::check() && Auth::user()->isAdmin()) {
            $cars = $user->cars()->withTrashed()->latest()->get();
        } else {
            $cars = $user->cars()->latest()->get();
        }

        return view('users.cars', compact('user', 'cars'));
    }
}