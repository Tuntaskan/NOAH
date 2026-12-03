<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShipFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'ship_id',
        'file_id',
    ];

    public function Ship()
    {
        return $this->belongsTo(Ship::class);
    }

    public function File()
    {
        return $this->belongsTo(File::class);
    }
}
