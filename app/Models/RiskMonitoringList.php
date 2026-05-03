<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiskMonitoringList extends Model
{
    //
    protected $fillable = [
        'risk_id',
        'risk_event_one_year',
        'recommendations'
    ];

    public function risk(): BelongsTo{
        return $this->belongsTo(Risk::class,'risk_id','id');
    }
}
