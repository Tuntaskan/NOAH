<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Threat extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'priority',
        'description',
        'color',
    ];

    public function character()
    {
        return $this->hasMany(Character::class, 'threat_id');
    }

    public function monster()
    {
        return $this->hasMany(Monster::class, 'threat_id');
    }
}
