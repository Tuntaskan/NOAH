<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BwFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'bw_painting_id',
        'file_id',
    ];

    public function BwPainting()
    {
        return $this->belongsTo(BwPainting::class);
    }

    public function file()
    {
        return $this->belongsTo(File::class);
    }
}


