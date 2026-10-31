<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Http\Filters\V1\QueryFilter;
use Illuminate\Database\Eloquent\Builder;
/** 
 * Product that belongs to the user (its author).
 * Fillable lists the columns that may be mass assigned with Product::create([...]). 
 */
#[Fillable(['product', 'description', 'status', 'user_id'])]
class Product extends Model
{
    // Binibigyan ang model ng access sa factory() method para sa testing at seeders
    use HasFactory;

    /**
     * Get the user that owns the product.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
     public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopeFilter(Builder $builder, QueryFilter $filter)
    {
        return $filter->apply($builder);
    }

}