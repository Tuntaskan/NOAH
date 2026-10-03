<?php

namespace App\Models;

use App\Models\Access;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Timeline extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'event_date',
        'location',
        'importance',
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

    public function timelineFiles()
    {
        return $this->hasMany(TimelineFile::class);
    }
}
