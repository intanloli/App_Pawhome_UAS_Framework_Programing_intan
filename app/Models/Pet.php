<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pet extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'breed',
        'age',
        'gender',
        'vaccine_status',
        'description',
        'image',
        'status',
        'is_featured',
        'adoption_fee',
        'location',
        'health_info',
        'whatsapp',
        'views_count'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function adoptions()
    {
        return $this->hasMany(Adoption::class);
    }

    public function updates()
    {
        return $this->hasMany(AdoptionUpdate::class)->latest();
    }
}
