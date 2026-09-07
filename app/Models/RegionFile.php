<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegionFile extends Model
{
    use HasFactory;

    public function Region() {
        return $this->belongsTo(Region::class);
    }

    public function File() {
        return $this->belongsTo(File::class);
    }
}
