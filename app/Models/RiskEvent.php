<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiskEvent extends Model
{
    //
    protected $fillable = [
        'risk_id',
        'description',
        'date',
        'location',
        'risk_root_cause_id'
    ];

    public function risk()
{
    return $this->belongsTo(Risk::class, 'risk_id');
}

public function riskRootCause()
{
    return $this->belongsTo(RiskRootCause::class, 'risk_root_cause_id');
}



}
