<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Mass assignable
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'photo_profile',
        'short_bio',
    ];

    /**
     * Hidden fields
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casting
     */
    protected $casts = [
        'password' => 'hashed',
    ];

    /**
     * Appends accessor
     */
    protected $appends = ['photo_profile_url'];

    /**
     * Accessor untuk foto profile
     */
    public function getPhotoProfileUrlAttribute(): string
    {
        return $this->photo_profile
            ? asset('storage/' . $this->photo_profile)
            : asset('images/default.png');
    }
}