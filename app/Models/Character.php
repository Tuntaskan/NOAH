<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Character extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'gender',
        'age',
        'status',
        'birth_place',
        'description',
        'image',
        'threat_id',
        'created_by',
        'updated_by',
        'access_id',
    ];

    public function characterAbility()
    {
        return $this->hasMany(CharacterAbility::class);
    }

    public function threat()
    {
        return $this->belongsTo(Threat::class, 'threat_id');
    }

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

    public function captain()
    {
        return $this->hasOne(Ship::class, 'captain', 'name');
    }

    public function viceCaptain()
    {
        return $this->hasOne(Ship::class, 'vice_captain', 'name');
    }
}
