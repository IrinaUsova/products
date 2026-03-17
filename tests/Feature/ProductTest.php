<?php

namespace Tests\Feature;

use App\Exceptions\NoReportException;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Repositories\ProductCategoryRepository;
use App\Repositories\ProductRepository;
use App\Utils\ImageUtil;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Mockery\MockInterface;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use WithoutMiddleware;

    private ImageUtil $imageUtil;

    public function __construct(?string $name = null, array $data = [], $dataName = '')
    {
        parent::__construct($name, $data, $dataName);
        $this->imageUtil = app()->make(ImageUtil::class);
    }

    private function preparedProductImageUrls(array &$response, $imageName): void
    {
        $response['image_mini'] = $this->imageUtil
            ->getUrl(config('filesystems.path_inside_disk.products.images_mini') . $imageName);
        $response['image'] = $this->imageUtil
            ->getUrl(config('filesystems.path_inside_disk.products.images') . $imageName);
    }

     public function setUp(): void
     {
         parent::setUp();
     }
    public function testProductIndex()
    {
        Category::factory(10)->create()->toArray();
        $product = Product::factory()
            ->has(ProductCategory::factory()->count(8), 'categoryIds')
            ->create();
        $equalResponse = $product->toArray();
        $this->preparedProductImageUrls($equalResponse, $product['image']);
        $equalResponse['categories'] = $product->categoryIds->pluck('category_id')->toArray();
        $response = $this
            ->withHeaders(['Accept' => 'application/json'])
            ->get(route('api.products.index'));
        $response->assertStatus(
            Response::HTTP_OK
        );
        $response = $response->json();
        $this->assertEquals(array_shift($response), $equalResponse);
    }

    public function testProductFind()
    {
        Category::factory(10)->create()->toArray();
        $product = Product::factory()
            ->has(ProductCategory::factory()->count(8), 'categoryIds')
            ->create();
        $equalResponse = $product->toArray();
        $this->preparedProductImageUrls($equalResponse, $product['image']);
        $equalResponse['categories'] = $product->categoryIds->pluck('category_id')->toArray();
        $response = $this
            ->withHeaders(['Accept' => 'application/json'])
            ->get(route('api.products.show', $product['id']));
        $response->assertStatus(
            Response::HTTP_OK
        );
        $this->assertEquals($response->json(), $equalResponse);
    }

    public function testProductStore()
    {
        $category = Category::factory(10)->create();
        $product = Product::factory()->make();
        $requestData = $product->toArray();
        $requestData['image'] = UploadedFile::fake()->image('test.png', 1000, 1000);
        $requestData['categories'] = json_encode($category->pluck('id')->random(8)->toArray());
        $response = $this
            ->withHeaders(['Accept' => 'application/json'])
            ->post(route('api.products.store'), $requestData);
        $response->assertStatus(
            Response::HTTP_OK
        );
        $equalDatabaseProduct = $product->toArray();
        $imageName = last(explode('/', $response['image']));
        $equalDatabaseProduct['image'] = $imageName;
        $equalDatabaseProduct['id'] = $response['id'];
        $this->assertDatabaseHas('products', $equalDatabaseProduct);

        foreach ($response['categories'] as $category) {
            $this->assertDatabaseHas('product_categories',
                [
                    'product_id' => $response['id'],
                    'category_id' => $category
                ]
            );
        }

        $this->imageUtil->delete(
            config('filesystems.path_inside_disk.products.images') . $imageName,
            config('filesystems.path_inside_disk.products.images_mini') . $imageName
        );
    }

    public function testProductUpdateWithoutCategoryAndImage()
    {
        Category::factory(10)->create()->toArray();
        $product = Product::factory()
            ->has(ProductCategory::factory()->count(8), 'categoryIds')
            ->create()->toArray();

        $productUpdate = Product::factory()->make()->toArray();
        unset($productUpdate['image']);
        $productUpdate['categories'] = json_encode([]);
        $response = $this
            ->withHeaders(['Accept' => 'application/json'])
            ->post(route('api.products.update', $product['id']), $productUpdate);
        $response->assertStatus(
            Response::HTTP_OK
        );
        unset($productUpdate['categories']);
        $this->assertDatabaseHas('products', array_merge(['id' => $response['id']], $productUpdate));
    }

    public function testProductUpdateWithoutCategory()
    {
        Category::factory(10)->create()->toArray();
        $product = Product::factory()
            ->has(ProductCategory::factory()->count(8), 'categoryIds')
            ->create()->toArray();
        $productUpdate = Product::factory()->make()->toArray();
        $productUpdate['image'] = UploadedFile::fake()->image('test.png', 1000, 1000);
        $productUpdate['categories'] = json_encode([]);

        $response = $this
            ->withHeaders(['Accept' => 'application/json'])
            ->post(route('api.products.update', $product['id']), $productUpdate);
        $response->assertStatus(
            Response::HTTP_OK
        );

        $imageNameUpdate = last(explode('/', $response['image']));
        $this->assertNotEquals($product['image'], $imageNameUpdate);
        $this->imageUtil->delete(
            config('filesystems.path_inside_disk.products.images') . $imageNameUpdate,
            config('filesystems.path_inside_disk.products.images_mini') . $imageNameUpdate
        );
        unset($productUpdate['categories']);
        $productUpdate['image'] = $imageNameUpdate;
        $this->assertDatabaseHas('products', array_merge(['id' => $response['id']], $productUpdate));
    }

    public function testProductUpdate()
    {
        Category::factory(10)->create();
        $product = Product::factory()
            ->has(ProductCategory::factory()->count(8), 'categoryIds')
            ->create()->toArray();

        $productUpdate = Product::factory()->make()->toArray();
        $categoryUpdate = Category::factory(2)->create()->pluck('id')->toArray();
        $productUpdate['image'] = UploadedFile::fake()->image('test.png', 1000, 1000);
        $productUpdate['categories'] = json_encode($categoryUpdate);

        $response = $this
            ->withHeaders(['Accept' => 'application/json'])
            ->post(route('api.products.update', $product['id']), $productUpdate);
        $response->assertStatus(
            Response::HTTP_OK
        );

        $imageNameUpdate = last(explode('/', $response['image']));
        $this->assertNotEquals($product['image'], $imageNameUpdate);
        $this->imageUtil->delete(
            config('filesystems.path_inside_disk.products.images') . $imageNameUpdate,
            config('filesystems.path_inside_disk.products.images_mini') . $imageNameUpdate
        );

        $productCategoryDatabase = ProductCategory::where('product_id', $product['id'])
            ->get()
            ->pluck('category_id')
            ->toArray();
        $this->assertEquals($productUpdate['categories'], json_encode($productCategoryDatabase));

        unset($productUpdate['categories']);
        $productUpdate['image'] = $imageNameUpdate;
        $this->assertDatabaseHas('products', array_merge(['id' => $response['id']], $productUpdate));
        return $product['id'];
    }

    public function testProductUpdateWithoutImage()
    {
        Category::factory(10)->create();
        $product = Product::factory()
            ->has(ProductCategory::factory()->count(8), 'categoryIds')
            ->create()->toArray();

        $productUpdate = Product::factory()->make()->toArray();
        $categoryUpdate = Category::factory(2)->create()->pluck('id')->toArray();
        $productUpdate['categories'] = json_encode($categoryUpdate);
        unset($productUpdate['image']);

        $response = $this
            ->withHeaders(['Accept' => 'application/json'])
            ->post(route('api.products.update', $product['id']), $productUpdate);
        $response->assertStatus(
            Response::HTTP_OK
        );

        $productCategoryDatabase = ProductCategory::where('product_id', $product['id'])
            ->get()
            ->pluck('category_id')
            ->toArray();
        $this->assertEquals($productUpdate['categories'], json_encode($productCategoryDatabase));

        unset($productUpdate['categories']);
        $this->assertDatabaseHas('products', array_merge(['id' => $response['id']], $productUpdate));
    }

    public function testProductDestroy()
    {
        Category::factory(10)->create()->toArray();
        $product = Product::factory()
            ->has(ProductCategory::factory()->count(8), 'categoryIds')
            ->create();
        $response = $this
            ->withHeaders(['Accept' => 'application/json'])
            ->delete(route('api.products.destroy', $product['id']));
        $response->assertStatus(
            Response::HTTP_OK
        );
        $this->assertSoftDeleted('products', $product->toArray());
    }

    public function testStoreException()
    {
        $category = Category::factory(10)->create();
        $product = Product::factory()->make();
        $requestData = $product->toArray();
        $requestData['image'] = UploadedFile::fake()->image('test.png', 1000, 1000);
        $requestData['categories'] = json_encode($category->pluck('id')->random(8)->toArray());
        $this->mock(ProductRepository::class, function (MockInterface $mock) {
            $mock->shouldReceive('store')->andThrow(
                new NoReportException('test'),
            );
        });
        $countFilesBefore = count(Storage::disk('public')
            ->allFiles(config('filesystems.path_inside_disk.products.images')));
        $countMiniFilesBefore = count(Storage::disk('public')
            ->allFiles(config('filesystems.path_inside_disk.products.images_mini')));
        $response = $this
            ->withHeaders(['Accept' => 'application/json'])
            ->post(route('api.products.store'), $requestData);
        $response->assertStatus(
            Response::HTTP_INTERNAL_SERVER_ERROR
        );
        $countFilesAfter = count(Storage::disk('public')
            ->allFiles(config('filesystems.path_inside_disk.products.images')));
        $countMiniFilesAfter = count(Storage::disk('public')
            ->allFiles(config('filesystems.path_inside_disk.products.images_mini')));
        $this->assertTrue($countFilesBefore === $countFilesAfter);
        $this->assertTrue($countMiniFilesBefore === $countMiniFilesAfter);
        $this->assertTrue($response->json()['message'] === config('exceptions.product_is_not_stored.message'));
    }
    public function testDestroyException()
    {
        Category::factory(10)->create()->toArray();
        $product = Product::factory()
            ->has(ProductCategory::factory()->count(8), 'categoryIds')
            ->create();
        $this->mock(ProductCategoryRepository::class, function (MockInterface $mock) {
            $mock->shouldReceive('destroyByProductId')->andThrow(
                new NoReportException('test'),
            );
        });
        $response = $this
            ->withHeaders(['Accept' => 'application/json'])
            ->delete(route('api.products.destroy', $product['id']));
        $response->assertStatus(
            Response::HTTP_INTERNAL_SERVER_ERROR
        );
        $this->assertTrue($response->json()['message'] === config('exceptions.file_is_not_destroy.message'));

    }

    public function testUpdateExeption()
    {
        Category::factory(10)->create()->toArray();
        $product = Product::factory()->create();

        $productUpdate = Product::factory()->make()->toArray();
        $productUpdate['categories'] = json_encode([]);
        $productUpdate['image'] = UploadedFile::fake()->image('test.png', 1000, 1000);

        $this->mock(ProductCategoryRepository::class, function (MockInterface $mock) {
            $mock->shouldReceive('getByProductID')->andThrow(
                new NoReportException('test'),
            );
        });
        $countFilesBefore = count(Storage::disk('public')
            ->allFiles(config('filesystems.path_inside_disk.products.images')));
        $countMiniFilesBefore = count(Storage::disk('public')
            ->allFiles(config('filesystems.path_inside_disk.products.images_mini')));
        $response = $this
            ->withHeaders(['Accept' => 'application/json'])
            ->post(route('api.products.update', $product['id']), $productUpdate);
        $response->assertStatus(
            Response::HTTP_INTERNAL_SERVER_ERROR
        );

        $countFilesAfter = count(Storage::disk('public')
            ->allFiles(config('filesystems.path_inside_disk.products.images')));
        $countMiniFilesAfter = count(Storage::disk('public')
            ->allFiles(config('filesystems.path_inside_disk.products.images_mini')));
        $this->assertTrue($countFilesBefore === $countFilesAfter);
        $this->assertTrue($countMiniFilesBefore === $countMiniFilesAfter);
        $this->assertTrue($response->json()['message'] === config('exceptions.product_is_not_updated.message'));

    }


}
