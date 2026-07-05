<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Email extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'sender_id',
        'subject',
        'body',
        'message_id',
        'thread_id',
        'status',
        'is_starred',
        'is_read',
        'folder'
    ];

    protected $casts = [
        'is_starred' => 'boolean',
        'is_read' => 'boolean'
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function recipients()
    {
        return $this->hasMany(EmailRecipient::class);
    }

    public function attachments()
    {
        return $this->hasMany(Attachment::class);
    }
}
