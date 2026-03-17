<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @method Product withCategoryIds(bool $with = false)
 * @method Product withCategories(bool $with = false)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Product extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table = 'products';
    protected $fillable = [
        'image', 'price', 'name', 'description',
    ];
    protected $hidden = [
         'created_at', 'updated_at', 'deleted_at',
    ];
    public function scopeWithCategoryIds(Builder $query, $with = false)
    {
        if ($with) {
            return $query->with('categoryIds');
        }
        return $query;
    }
    public function scopeWithCategories(Builder $query, $with = false)
    {
        if ($with) {
            return $query->with('categories');
        }
        return $query;
    }
    public function categoryIds()
    {
        return $this->hasMany(ProductCategory::class, 'product_id');
    }
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'product_categories');
    }
}
