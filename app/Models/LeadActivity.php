<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeadActivity extends Model
{
    use HasFactory;

    protected $fillable = [
        'lead_id',
        'activity_type',
        'activity_date',
        'remarks',
        'next_followup_date',
    ];

    protected $casts = [
        'activity_date' => 'date',
        'next_followup_date' => 'date',
    ];

    

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }
}