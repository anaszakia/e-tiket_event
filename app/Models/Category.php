<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'description',
    ];

    // Relasi dengan Event jika ada
    public function events()
    {
        return $this->hasMany(Event::class);
    }
}
