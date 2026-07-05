<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    protected $fillable = [
        'states_id',
        'name',
        'status',
    ];

    public function state()
    {
        return $this->belongsTo(States::class, 'states_id');
    }
}
