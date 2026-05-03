<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiskRootCause extends Model
{
    //
    protected $fillable = [
        'risk_id',
        'cause',
        'source',
        'created_at'
    ];

    public function risk(): BelongsTo{
        return $this->belongsTo(Risk::class);
    }

    //has many

    public function risk_event(): HasMany{
        return $this->hasMany(RiskEvent::class);

    }
}
