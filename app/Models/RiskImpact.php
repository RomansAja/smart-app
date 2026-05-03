<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiskImpact extends Model
{
    //
    protected $fillable = [
        'name',
        'score',
    ];

    public function risk_assessment(): HasMany{
        return $this->hasMany(RiskAssessment::class);

    }
}
