<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Survivor extends Model
{
    use HasFactory;

    protected $fillable = [
        'region_id',
        'population',
        'survivor',
        'dead',
        'missing',
        'record_date',
        'created_by',
        'updated_by',
    ];

    public function region()
    {
        return $this->belongsTo(Region::class, 'region_id');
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
