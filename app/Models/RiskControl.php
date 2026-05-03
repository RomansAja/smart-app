<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiskControl extends Model
{
    //
    protected $fillable = [
        'risk_id',
        'title',
        'description',
        'obstacle',
        'control_owner_id',
        'due_date',
        'realization_date'
    ];


    //has many
    public function risk_assessment(): HasMany{
        return $this->hasMany(RiskAssessment::class);

    }

    public function risk(): BelongsTo{
        return $this->belongsTo(Risk::class,'risk_id','id');
    }

    public function user(): BelongsTo{
        return $this->belongsTo(User::class,'control_owner_id','id');
    }
}
