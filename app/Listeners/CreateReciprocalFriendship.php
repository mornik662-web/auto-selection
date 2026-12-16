<?php

namespace App\Listeners;

use App\Events\FriendshipCreated;

class CreateReciprocalFriendship
{
    public function handle(FriendshipCreated $event): void
    {
        // Автоматически создаем обратную связь: друг тоже добавляет пользователя к себе
        $event->friend->friends()->syncWithoutDetaching([$event->user->id]);
    }
}