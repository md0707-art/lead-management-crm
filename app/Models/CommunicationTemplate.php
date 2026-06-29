<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommunicationTemplate extends Model
{
    protected $fillable=[
        'status',
        'code',
        'template_type',
        'name',
        'subject',
        'body'
    ];
}
