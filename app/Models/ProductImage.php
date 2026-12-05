<?php

namespace App\Models;

use App\Models\Concerns\ClearsCatalogCache;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['product_id', 'path', 'sort_order'])]
class ProductImage extends Model
{
    use ClearsCatalogCache;
}
