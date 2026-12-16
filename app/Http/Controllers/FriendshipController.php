<?php

namespace App\Http\Controllers;

use App\Events\FriendshipCreated;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class FriendshipController extends Controller
{
    // Добавление в друзья
    public function store(User $user): RedirectResponse
    {
        /** @var \App\Models\User $currentUser */
        $currentUser = Auth::user();

        if ($currentUser->id === $user->id) {
            return back()->with('status', 'Вы не можете добавить в друзья самого себя.');
        }

        // Добавляем связь
        $currentUser->friends()->syncWithoutDetaching([$user->id]);

        // Вызываем событие обоюдной дружбы
        event(new FriendshipCreated($currentUser, $user));

        return back()->with('status', 'Вы и ' . $user->name . ' теперь взаимные друзья!');
    }

    // Удаление из друзей
    public function destroy(User $user): RedirectResponse
    {
        /** @var \App\Models\User $currentUser */
        $currentUser = Auth::user();

        $currentUser->friends()->detach($user->id);
        $user->friends()->detach($currentUser->id);

        return back()->with('status', 'Пользователь ' . $user->name . ' удалён из друзей.');
    }
}