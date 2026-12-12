<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    protected $fillable = [
        'name'
    ];

    public function tracks()
    {
        return $this->belongsToMany(Track::class);
    }
}