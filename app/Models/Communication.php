<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Communication extends Model
{
    //
    protected $fillable = [
        'risk_id',
        'stakeholders',
        'media',
        'content'
    ];



    public function risk()
{
    return $this->belongsTo(Risk::class, 'risk_id');
}
}
