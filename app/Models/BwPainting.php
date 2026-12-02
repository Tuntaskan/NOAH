<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\BwHolder;
class BwPainting extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'artist',
        'year',
        'description',
        'status',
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

    public function bwPaintingFiles()
    {
        return $this->hasMany(BwFile::class);
    }

    public function bwHolder()
    {
        return $this->hasMany(BwHolder::class);
    }
}
