<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeadStatus extends Model
{
    use HasFactory;

    protected $fillable = [
        'status_name',
        'description',
        'color', 
        'is_active',
    ];


    public function leads()
    {
        return $this->hasMany(Lead::class);
    }
}