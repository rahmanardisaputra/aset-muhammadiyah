<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aum extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function pcm()
    {
        return $this->belongsTo(Pcm::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
