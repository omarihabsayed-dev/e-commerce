<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    public function division()
    {
        return $this->belongsTo(Division::class);
    }

    public function states()
    {
        return $this->hasMany(State::class);
    }
}
