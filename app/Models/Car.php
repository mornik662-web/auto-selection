<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Car extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'name', 'body_type', 'description', 'release_date', 'image_path',
    ];

    // Проверка прав на уровне модели через замыкания
    protected static function booted(): void
    {
        // Защита при обновлении объекта
        static::updating(function (Car $car) {
            if (auth()->check()) {
                $user = auth()->user();
                // Если не админ и не владелец — блокируем на уровне модели
                if (!$user->isAdmin() && $car->getOriginal('user_id') !== $user->id) {
                    abort(403, 'Запрещено: вы не являетесь владельцем этого объекта (Model Level).');
                }
            }
        });

        // Защита при удалении объекта
        static::deleting(function (Car $car) {
            if (auth()->check()) {
                $user = auth()->user();
                if (!$user->isAdmin() && $car->user_id !== $user->id) {
                    abort(403, 'Запрещено: вы не являетесь владельцем этого объекта (Model Level).');
                }
            }
        });
    }

    // Связь с владельцем
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class)->latest();
    }

    protected function releaseDate(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? Carbon::parse($value) : null,
            set: fn ($value) => Carbon::parse($value)->format('Y-m-d'),
        );
    }

    protected function name(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => trim($value),
        );
    }

    protected function bodyType(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => mb_strtoupper(mb_substr($value, 0, 1)) . mb_substr($value, 1),
            set: fn ($value) => mb_strtolower(trim($value)),
        );
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->image_path
                ? asset('storage/' . $this->image_path)
                : asset('images/placeholder.svg'),
        );
    }
}