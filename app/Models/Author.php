<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Author extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'full_name',
        'email',
        'password',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
    protected $casts = [
        'avatar' => 'array',
        'email_verified_at' => 'datetime',
    ];

    protected function avatarUrl(): Attribute
    {
        return Attribute::get(function () {
            return $this->avatar
                ? asset('storage/' . $this->avatar['path'])
                : asset('images/default-avatar.png');
        });
    }

    protected function avatar(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => is_string($value)
                ? ['path' => $value]
                : $value
        );
    }

    public function news()
    {
        return $this->hasMany(News::class);
    }

}
