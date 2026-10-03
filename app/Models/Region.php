<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Region extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'country',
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

    public function survivor()
    {
        return $this->hasMany(Survivor::class, 'region_id');
    }
}
