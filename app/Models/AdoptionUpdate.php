<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdoptionUpdate extends Model
{
    protected $fillable = [
        'adoption_id',
        'user_id',
        'pet_id',
        'title',
        'story',
        'photo',
    ];

    public function adoption()
    {
        return $this->belongsTo(Adoption::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pet()
    {
        return $this->belongsTo(Pet::class);
    }
}
