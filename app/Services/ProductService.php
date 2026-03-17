<?php

namespace App\Services;

use App\DTO\ProductDTO;
use App\Exceptions\BaseException;
use App\Repositories\ProductCategoryRepository;
use App\Repositories\ProductRepository;
use App\Utils\ImageUtil;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Collection;

class ProductService
{
    private ProductRepository $productRepository;
    private ProductCategoryRepository $productCategoryRepository;
    private ImageUtil $imageUtil;
    private string $pathToImages;
    private string $pathToImagesMini;


    public function __construct(
        ProductRepository         $productRepository,
        ProductCategoryRepository $productCategoryRepository,
        ImageUtil                 $imageUtil
    )
    {
        $this->productRepository = $productRepository;
        $this->productCategoryRepository = $productCategoryRepository;
        $this->imageUtil = $imageUtil;
        $this->pathToImages = config('filesystems.path_inside_disk.products.images');
        $this->pathToImagesMini = config('filesystems.path_inside_disk.products.images_mini');
    }

    private function preparedProductImageUrls(Model &$product): void
    {
        $product['image_mini'] = $this->imageUtil->getUrl($this->pathToImagesMini . $product['image']);
        $product['image'] = $this->imageUtil->getUrl($this->pathToImages . $product['image']);
    }

    public function getAll(): Collection
    {
        $response = collect([]);
        $products = $this->productRepository->getAllWithCategoriesId(true);
        foreach ($products as $product) {
            $this->preparedProductImageUrls($product);
            $product['categories'] = $product->categoryIds->pluck('category_id');
            $product = $product->toArray();
            unset($product['category_ids']);
            $response->push($product);
        }
        return $response;
    }

    public function getAllWithPagination(bool $withCategory = false, int $countElem = 30): LengthAwarePaginator
    {
        $paginatorProducts = $this->productRepository->getAllWithCategoriesIdWithPaginate($withCategory, $countElem);
        foreach ($paginatorProducts as $product) {
            $this->preparedProductImageUrls($product);
            $product['categories'] = $product->categoryIds->pluck('category_id');
            unset($product['categoryIds']);
        }
        return $paginatorProducts;
    }

    public function find(int $id): array
    {
        $product = $this->productRepository->findWithCategoriesId($id, true);
        $this->preparedProductImageUrls($product);
        $product['categories'] = $product->categoryIds->pluck('category_id');
        $product = $product->toArray();
        unset($product['category_ids']);
        return $product;
    }
    public function findWithCategories(int $id, bool $with = false): Model
    {
        $product = $this->productRepository->findWithCategories($id, $with);
        $this->preparedProductImageUrls($product);
        return $product;
    }
    public function store(ProductDTO $productDTO): array
    {
        $imageName = null;
        try {
            $imageName = $this->imageUtil->save($productDTO->image, $this->pathToImages, $this->pathToImagesMini);
            DB::beginTransaction();
            $product = $this->productRepository->store([
                'image' => $imageName,
                'name' => $productDTO->name,
                'price' => $productDTO->price,
                'description' => $productDTO->description,
            ]);

            $categoriesForInsert = [];
            foreach (array_unique($productDTO->categories) as $categoryId) {
                $categoriesForInsert[] = [
                    'product_id' => $product->id,
                    'category_id' => $categoryId,
                ];
            }
            $this->productCategoryRepository->insert($categoriesForInsert);

            $product['categories'] = array_unique($productDTO->categories);
            $this->preparedProductImageUrls($product);

            DB::commit();
            return $product->toArray();

        } catch (\Throwable $exception) {
            DB::rollBack();
            if ($imageName) {
                $this->imageUtil->delete(
                    $this->pathToImages . $imageName,
                    $this->pathToImagesMini . $imageName
                );
            }
            throw new BaseException('product_is_not_stored', $exception);
        }
    }

    /**
     * @return ImageUtil
     */
    public function destroy(int $id): bool
    {
        try {
            DB::beginTransaction();
            $this->productCategoryRepository->destroyByProductId($id);
            $product = $this->productRepository->find($id);
            $imageName = $product->image;
            $this->imageUtil->delete(
                $this->pathToImages . $imageName,
                $this->pathToImagesMini . $imageName
            );
            $product->delete();
            DB::commit();
            return true;
        } catch (\Throwable $exception) {
            DB::rollBack();
            throw new BaseException('file_is_not_destroy', $exception);
        }
        return false;
    }

    /**
     * @return ImageUtil
     */
    /**
     * @return string
     */
    public function update(ProductDTO $productDTO, int $id): array
    {
        $product = $this->productRepository->find($id);
        $originalImageName = $product->image;
        $imageName = $originalImageName;
        $inCategories = array_unique($productDTO->categories);
        try {
            DB::beginTransaction();
            //если файл загружен для обновления
            if (!is_null($productDTO->image)) {
                $imageName = $this->imageUtil->save($productDTO->image, $this->pathToImages, $this->pathToImagesMini);
            }

            $categoriesInProduct = $this->productCategoryRepository->getByProductID($id);
            //удаляем категории, которые не пересекаются с новыми
            foreach ($categoriesInProduct->whereNotIn('category_id', $inCategories) as $category) {
                $category->delete();
            }
            // Находим категории которые нужно добваить в таблицу product_category
            $insertCategories = array_diff(
                $inCategories,
                $categoriesInProduct->pluck('category_id')->toArray());
            //заполняем таблицу product_category новыми категориями
            $categoriesForInsert = [];
            foreach ($insertCategories as $categoryId) {
                $categoriesForInsert[] = [
                    'product_id' => $product->id,
                    'category_id' => $categoryId,
                ];
            }
            $this->productCategoryRepository->insert($categoriesForInsert);

            //обновляем продукт
            $product->fill([
                'image' => $imageName,
                'name' => $productDTO->name,
                'price' => $productDTO->price,
                'description' => $productDTO->description,
            ])->save();
            $this->preparedProductImageUrls($product);
            $product['categories'] = $productDTO->categories;
            DB::commit();
        } catch (\Throwable $exception) {
            DB::rollBack();
            //если произошла ошибка, а файл уже сохранен
            if ($originalImageName !== $imageName) {
                $this->imageUtil->delete(
                    $this->pathToImages . $imageName,
                    $this->pathToImagesMini . $imageName
                );
            }
            throw new BaseException('product_is_not_updated', $exception);
        }
        try {
            //если файл загружен для обновления
            if (!is_null($productDTO->image)) {
                $this->imageUtil->delete(
                    $this->pathToImages . $originalImageName,
                    $this->pathToImagesMini . $originalImageName
                );
            }
        } catch (\Throwable $exception) {
            Log::error($exception);
        }
        return $product->toArray();
    }

}
