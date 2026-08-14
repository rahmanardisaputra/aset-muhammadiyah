<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pcm extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function tanahs()
    {
        return $this->hasMany(Tanah::class);
    }

    public function gedungs()
    {
        return $this->hasMany(Gedung::class);
    }

    public function aums()
    {
        return $this->hasMany(Aum::class);
    }
}
