<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Lead;

class Deal extends Model
{
    protected $fillable = [
        'division_id',
        'lead_id',
        'user_id',
        'product_name',
        'omzet',
        'payment_method',
        'payment_type',
        'transaction_date',
        'status',
        'lead_source'
    ];

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}