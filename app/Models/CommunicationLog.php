<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommunicationLog extends Model
{
    protected $fillable=[
        'party_id',
        'template_id',
        'to',
        'message',
        'status',
        'sent_at',
    ];
}
