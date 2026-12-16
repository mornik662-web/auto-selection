<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
    protected $fillable = [
        'car_id',
        'user_id',
        'content',
    ];

    // Связь: комментарий принадлежит автомобилю
    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }

    // Связь: комментарий принадлежит автору комментария
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}