<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Email extends Model
{
    use HasFactory;

    protected $table = 'emails';

    protected $fillable = [
        'sender_name',
        'sender_email',
        'recipient_email',
        'subject',
        'body',
        'is_read',
        'is_starred',
        'has_attachment',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'is_starred' => 'boolean',
        'has_attachment' => 'boolean',
    ];

    // Optional snippet for preview in inbox
    public function getSnippetAttribute()
    {
        return strlen($this->body) > 50 ? substr($this->body, 0, 50).'...' : $this->body;
    }
}
    