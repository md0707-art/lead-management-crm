<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeadAssignment extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'lead_id',
        'user_id',
        'assigned_by',
        'assigned_date',
        'remarks',
    ];

    protected $casts = [
        'assigned_date' => 'date',
    ];


    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }
}