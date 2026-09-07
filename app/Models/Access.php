<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Access extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'priority',
        'description',
    ];

    public function character()
    {
        return $this->hasMany(Character::class);
    }

    public function monster()
    {
        return $this->hasMany(Monster::class);
    }

    public function files()
    {
        return $this->hasMany(File::class);
    }

    public function region()
    {
        return $this->hasMany(Region::class);
    }

    public function timeline()
    {
        return $this->hasMany(Timeline::class);
    }

    public function ship()
    {
        return $this->hasMany(Ship::class);
    }
}
