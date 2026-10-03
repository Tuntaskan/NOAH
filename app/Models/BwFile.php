<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BwFile extends Model
{
    use HasFactory;

    public function BwPainting()
    {
        return $this->belongsTo(BwPainting::class);
    }
}


