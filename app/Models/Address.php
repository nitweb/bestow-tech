<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['label', 'name', 'phone', 'district_id', 'area_id', 'street', 'is_default'])]
class Address extends Model
{
    public const LABELS = ['Home', 'Office', 'Other'];

    protected function casts(): array
    {
        return ['is_default' => 'boolean'];
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    public function line(): string
    {
        return "{$this->street}, {$this->area->name}, {$this->district->name}";
    }
}
