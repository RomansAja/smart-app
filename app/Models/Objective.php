<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Objective extends Model
{
    //
    protected $fillable = [
        'title',
        'description',
        'year',
        'owner_id',
        'position_id'

    ];

    //Has
    public function risk(): HasOne{
        return $this->hasOne(Risk::class, 'objective_id', 'id');

    }

    //Belong
    public function position(): BelongsTo{
        return $this->belongsTo(Position::class,'position_id','id');
    }

    public function user(): BelongsTo{
        return $this->belongsTo(User::class,'owner_id','id');
    }
}
