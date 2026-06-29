<?php
// app/Models/Party.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Party extends Model
{
    protected $fillable = [
        'party_type',
        'lead_id',
        'status',
        'document_number',
        'code',
        'first_name',
        'middle_name',
        'last_name',
        'company_name',
        'designation',
        'email',
        'phone',
        'remarks',
        'source',
        'city',
        'country',
        'subscribed',
        'created_by',
        'updated_by',
    ];

    // Relationship with lead
    public function lead()
    {
        return $this->belongsTo(Lead::class, 'lead_id');
    }

    // Get full name
    public function getFullNameAttribute()
    {
        return trim($this->first_name . ' ' . ($this->middle_name ? $this->middle_name . ' ' : '') . $this->last_name);
    }
}