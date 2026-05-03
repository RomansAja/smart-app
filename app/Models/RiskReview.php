<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiskReview extends Model
{
    //
    protected $fillable = [
        'risk_id',
        'status',
        'description',
    ];



    public function risk()
{
    return $this->belongsTo(Risk::class, 'risk_id');
}
}
