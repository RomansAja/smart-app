<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiskAssessment extends Model
{
    //
    protected $fillable = [
        'risk_id',
        'inherent_likelihood_id',
        'inherent_impact_id',
        'inherent_score',
        'residual_likelihood_id',
        'residual_impact_id',
        'residual_score',
        'risk_control_id',
        'risk_control_is_adequate'
    ];


//belong To

    public function risk(): BelongsTo{
        return $this->belongsTo(Risk::class,'risk_id','id');
    }

    public function inherentrisklikelihood(): BelongsTo{
        return $this->belongsTo(RiskLikelihood::class,'inherent_likelihood_id','id');
    }

    public function inherentriskimpact(): BelongsTo{
        return $this->belongsTo(RiskLikelihood::class,'inherent_impact_id','id');
    }

    public function residualrisklikelihood(): BelongsTo{
        return $this->belongsTo(RiskImpact::class,'residual_likelihood_id','id');
    }

    public function residualriskimpact(): BelongsTo{
        return $this->belongsTo(RiskImpact::class,'residual_impact_id','id');
    }

    public function risk_control(): BelongsTo{
        return $this->belongsTo(RiskControl::class,'risk_control_id','id');
    }
    



}
    
