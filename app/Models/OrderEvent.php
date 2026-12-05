<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['order_id', 'admin_id', 'label'])]
class OrderEvent extends Model
{
    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class);
    }
}
