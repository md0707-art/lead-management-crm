<?php
// app/Models/Lead.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use HasFactory;

    protected $fillable = [
        'party_id', 
        'doc_code', 
        'lead_name',
        'lead_source_id',
        'lead_status_id',
        'assigned_to',
        'created_by',
        'description',
        'expected_value',
        'address',
        'city',
        'country',
    ];

    // Remove these from fillable as they'll come from party:
    // 'company_name', 'email', 'phone'
    
    public function party()
    {
        return $this->belongsTo(Party::class, 'party_id');
    }

    // Accessor for email (from party)
    public function getEmailAttribute()
    {
        return $this->party ? $this->party->email : null;
    }

    // Accessor for phone (from party)
    public function getPhoneAttribute()
    {
        return $this->party ? $this->party->phone : null;
    }

    // Accessor for company_name (from party)
    public function getCompanyNameAttribute()
    {
        return $this->party ? $this->party->company_name : null;
    }

    // Other relationships remain the same
    public function source()
    {
        return $this->belongsTo(LeadSource::class, 'lead_source_id');
    }

    public function status()
    {
        return $this->belongsTo(LeadStatus::class, 'lead_status_id');
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function activities()
    {
        return $this->hasMany(LeadActivity::class);
    }

    public function assignments()
    {
        return $this->hasMany(LeadAssignment::class);
    }

    public function contacts()
    {
        return $this->hasMany(LeadContact::class);
    }

    public function notes()
    {
        return $this->hasMany(LeadNote::class);
    }
}