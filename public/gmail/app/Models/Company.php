<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'subdomain',
        'email_domain',
        'settings',
        'is_active'
    ];

    protected $casts = [
        'settings' => 'json',
        'is_active' => 'boolean'
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function emails()
    {
        return $this->hasMany(Email::class);
    }
}
