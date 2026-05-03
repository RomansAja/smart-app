<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class RiskCategory extends Model
{
    //
    protected $fillable = [
        'name',
        'description',
    ];


    public function risks(): HasMany{
        return $this->hasMany(Risk::class);

    }
}
