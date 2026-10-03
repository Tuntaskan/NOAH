<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Monster extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'species',
        'diet',
        'habitat',
        'height',
        'weight',
        'weaknesses',
        'description',
        'threat_id',
        'created_by',
        'updated_by',
        'access_id',
    ];

    public function monsterAbility()
    {
        return $this->hasMany(MonsterAbility::class, 'monster_id');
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
}
