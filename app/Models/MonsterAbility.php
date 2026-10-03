<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MonsterAbility extends Model
{
    use HasFactory;

    protected $fillable = [
        'monster_id',
        'name',
        'description',
        'created_by',
        'updated_by',
        'access_id',
    ];

    public function monster()
    {
        return $this->belongsTo(Monster::class, 'monster_id');
    }

    public function access() {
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
