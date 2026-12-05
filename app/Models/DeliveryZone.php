<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['slug', 'name', 'charge'])]
class DeliveryZone extends Model
{
    public function districts(): HasMany
    {
        return $this->hasMany(District::class);
    }
}
