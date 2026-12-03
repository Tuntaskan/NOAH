<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CharacterAbility extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'character_id',
        'name',
        'description',
        'created_by',
        'updated_by',
        'access_id',
    ];

    public function character()
    {
        return $this->belongsTo(Character::class);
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
}
