<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TimelineFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'timeline_id',
        'file_id',
    ];

    public function Timeline()
    {
        return $this->belongsTo(Timeline::class);
    }

    public function File()
    {
        return $this->belongsTo(File::class);
    }
}
