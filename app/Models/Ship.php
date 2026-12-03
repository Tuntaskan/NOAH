<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ship extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'captain',
        'vice_captain',
        'made_at',
        'location',
        'status',
        'description',
        'created_by',
        'updated_by',
        'access_id',
    ];

    public function access()
    {
        return $this->belongsTo(Access::class, 'access_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function room()
    {
        return $this->hasMany(Room::class, 'ship_id');
    }

    public function captain()
    {
        return $this->belongsTo(Character::class, 'character_name')
    }

    public function viceCaptain()
    {
        return $this->belongsTo(Character::class, 'character_name')
    }
}
