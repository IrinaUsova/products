<?php

namespace App\Repositories;

use App\Models\ProductCategory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class ProductCategoryRepository extends CoreRepository
{
    public function getModelClass(): string
    {
        return ProductCategory::class;
    }

    public function destroyByProductId(int $productId): int
    {
        return $this->model->where('product_id', $productId)->delete();
    }
    public function getByProductID(int $productId): Collection
    {
        return $this->model->where('product_id', $productId)->get();
    }
}
