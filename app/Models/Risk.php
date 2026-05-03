<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

use Illuminate\Database\Eloquent\Model;

class Risk extends Model
{
    //
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'objective_id',
        'owner_id'
    ];
//has many

    public function root_cause(): HasMany{
        return $this->hasMany(RiskRootCause::class);
    }

    public function risk_assessment(): HasMany{
        return $this->hasMany(RiskAssessment::class);

    }

    public function risk_control(): HasMany{
        return $this->hasMany(RiskControl::class);

    }

    public function risk_review(): HasMany{
        return $this->hasMany(RiskReview::class);

    }

    public function risk_event(): HasMany{
        return $this->hasMany(RiskEvent::class);

    }

    public function consultation(): HasMany{
        return $this->hasMany(Consultation::class);

    }

    public function communication(): HasMany{
        return $this->hasMany(Communication::class);

    }

    public function riskMonitoringList(): HasOne{
        return $this->hasOne(RiskMonitoringList::class);
    }

    //belong
    public function objective(): BelongsTo{
        return $this->belongsTo(Objective::class,'objective_id','id');
    }

    public function user(): BelongsTo{
        return $this->belongsTo(User::class,'owner_id','id');
    }

    public function category()
    {
    return $this->belongsTo(RiskCategory::class, 'category_id');
    }       
    
}
