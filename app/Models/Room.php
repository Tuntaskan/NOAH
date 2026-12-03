<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'ship_id',
        'name',
        'location',
        'facility',
        'status',
        'reservation',
        'image',
        'description',
        'created_by',
        'updated_by',
        'access_id',
    ];

    public function ship()
    {
        return $this->belongsTo(Ship::class, 'ship_id');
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
