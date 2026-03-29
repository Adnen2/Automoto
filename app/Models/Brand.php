<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'country', 'color', 'logo', 'is_active'];

    public function cars()
    {
        return $this->hasMany(Car::class);
    }
}
