<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use HasFactory;

    protected $fillable = [
        'division_id',
        'assigned_to',
        'name',
        'whatsapp',
        'email',
        'institution',
        'domicile',
        'needs',
        'source_lead',
        'status'
    ];

    public function division()
    {
        return $this->belongsTo(Division::class);
    }
}
