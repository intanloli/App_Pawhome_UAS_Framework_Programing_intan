<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Adoption extends Model
{
    protected $fillable = [
        'adoption_code',
        'user_id',
        'pet_id',
        'phone',
        'address',
        'reason',
        'status',
        'admin_note'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pet()
    {
        return $this->belongsTo(Pet::class);
    }

    public function updates()
    {
        return $this->hasMany(AdoptionUpdate::class)->latest();
    }
}
