<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Contact extends Model
{
    use HasFactory;

    protected $table = 'contacts';

    /**
     * Mass assignable fields
     */
    protected $fillable = [
        'user_id',
        'contact_type',
        'contact_value',
        'is_public',
    ];

    /**
     * Cast boolean and timestamps
     */
    protected $casts = [
        'is_public' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relationship: Contact belongs to a User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope to filter public contacts
     */
    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }
}