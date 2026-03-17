<?php


namespace App\Repositories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Class CategoriesItemRepository
 * @package App\Repositories
 */
class ProductRepository extends CoreRepository
{
    public function getModelClass(): string
    {
        return Product::class;
    }

    public function getAllWithCategoriesIdWithPaginate(bool $with = false, int $count = 30): LengthAwarePaginator
    {
        return $this->model->withCategoryIds($with)->paginate($count);
    }
    public function findWithCategories(int $id, bool $with = false): Model
    {
        return $this->model->withCategories($with)->findOrFail($id);
    }
    public function findWithCategoriesId(int $id, bool $with = false): Model
    {
        return $this->model->withCategoryIds($with)->findOrFail($id);
    }
    public function getAllWithCategoriesId(bool $with = false): Collection
    {
        return $this->model->withCategoryIds($with)->get();
    }

}
