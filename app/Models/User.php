<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'is_admin',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
        ];
    }

    // Связь: один пользователь имеет много добавленных автомобилей
    public function cars(): HasMany
    {
        return $this->hasMany(Car::class);
    }

    // Проверка, является ли пользователь администратором
    public function isAdmin(): bool
    {
        return (bool) $this->is_admin;
    }

    // Искать пользователя по полю username
    public function getRouteKeyName(): string
    {
        return 'username';
    }
        public function friends(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'friends', 'user_id', 'friend_id')->withTimestamps();
    }

    // Комментарии оставленные пользователем
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    // Проверка: является ли переданный пользователь другом текущего
    public function isFriendWith(User $user): bool
    {
        return $this->friends()->where('friend_id', $user->id)->exists();
    }
}