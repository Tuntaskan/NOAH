<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BwHolder extends Model
{
    use HasFactory;

    protected $fillable = [
        'character_id',
        'bw_painting_id',
        'description',
        'obtained_date',
        'lost_date',
        'created_by',
        'updated_by',
        'access_id',
    ];

    public function BwPainting()
    {
        return $this->belongsTo(BwPainting::class);
    }
}
