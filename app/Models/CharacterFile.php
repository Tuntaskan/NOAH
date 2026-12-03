<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CharacterFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'character_id',
        'file_id',
    ];

    public function character()
    {
        return $this->belongsTo(Character::class);
    }

    public function file()
    {
        return $this->belongsTo(File::class);
    }
}
