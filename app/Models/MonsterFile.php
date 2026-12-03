<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MonsterFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'monster_id',
        'file_id',
    ];

    public function monster()
    {
        return $this->belongsTo(Monster::class);
    }

    public function file()
    {
        return $this->belongsTo(File::class);
    }
}
