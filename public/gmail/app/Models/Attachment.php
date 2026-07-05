<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attachment extends Model
{
    use HasFactory;

    protected $fillable = [
        'email_id',
        'filename',
        'original_name',
        'mime_type',
        'size',
        'path'
    ];

    public function email()
    {
        return $this->belongsTo(Email::class);
    }
}
