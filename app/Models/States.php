<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class States extends Model
{
    protected $fillable = [
        'name',
        'status',
    ];

    public function districts()
    {
        return $this->hasMany(District::class, 'states_id');
    }
}
