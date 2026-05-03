<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Position extends Model
{
    protected $fillable = [
        'name',
        'description',
        'code',
    ];
    //Position hasmany user
    //position have method user
    public function user(): HasMany{
        return $this->hasMany(User::class);

    }

    public function objective(): HasMany{
        return $this->hasMany(Objective::class);

    }
    
}
