<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class About extends Model
{
    use HasFactory;

    /**
     * Table name (opsional)
     */
    protected $table = 'abouts';

    /**
     * Mass assignable
     */
    protected $fillable = [
        'user_id',
        'description',
        'professional_vision',
        'mission',
        'location',
        'date_of_birth',
    ];

    /**
     * Casting tipe data
     */
    protected $casts = [
        'date_of_birth' => 'date',
    ];

    /**
     * Relasi ke User (belongsTo)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Accessor: ambil umur dari tanggal lahir
     */
    public function getAgeAttribute()
    {
        return $this->date_of_birth
            ? Carbon::parse($this->date_of_birth)->age
            : null;
    }
}