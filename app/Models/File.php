<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class File extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'path',
        'type',
        'description',
        'uploaded_by',
        'access_id',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function access()
    {
        return $this->belongsTo(Access::class, 'access_id');
    }

    public function uploadedBy()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function monsterFiles()
    {
        return $this->hasMany(MonsterFile::class);
    }

    public function characterFiles()
    {
        return $this->hasMany(CharacterFile::class);
    }

    public function regionFiles()
    {
        return $this->hasMany(RegionFile::class);
    }

    public function shipFiles()
    {
        return $this->hasMany(ShipFile::class);
    }

    public function timelineFiles()
    {
        return $this->hasMany(TimelineFile::class);
    }

    public function bwFiles()
    {
        return $this->hasMany(BwFile::class);
    }
}
