<?php

namespace Tests\Feature;

use App\Models\Category;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Illuminate\Http\Response;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use WithoutMiddleware;

    public function testCategoryIndex()
    {
        $category = Category::factory(10)->create()->toArray();
        $response = $this
            ->withHeaders(['Accept' => 'application/json'])
            ->get(route('api.categories.index'));
        $response->assertStatus(
            Response::HTTP_OK
        );
        $this->assertEquals($response->json(), $category);
    }
    public function testCategoryStore()
    {
        $category = Category::factory()->make()->toArray();
        $response = $this
            ->withHeaders(['Accept' => 'application/json'])
            ->post(route('api.categories.store'), $category);
        $response->assertStatus(
            Response::HTTP_OK
        );
        $this->assertDatabaseHas('categories', array_merge(['id' => $response['id']], $category));
    }

    public function testCategoryFind()
    {
        $category = Category::factory()->create()->toArray();
        $response = $this
            ->withHeaders(['Accept' => 'application/json'])
            ->get(route('api.categories.show', $category['id']));
        $response->assertStatus(
            Response::HTTP_OK
        );
        $this->assertEquals($response->json(), $category);
    }

     public function testCategoryUpdate()
     {
         $category = Category::factory()->create()->toArray();
         $categoryUpdate = Category::factory()->make()->toArray();
         $response = $this
             ->withHeaders(['Accept' => 'application/json'])
             ->put(route('api.categories.update', $category['id']), $categoryUpdate);
         $response->assertStatus(
             Response::HTTP_OK
         );
         $this->assertDatabaseHas('categories', array_merge(['id' => $response['id']], $categoryUpdate));
     }

     public function testCategoryDestroy()
     {
         $category = Category::factory()->create()->toArray();
         $response = $this
             ->withHeaders(['Accept' => 'application/json'])
             ->delete(route('api.categories.destroy', $category['id']));
         $response->assertStatus(
             Response::HTTP_OK
         );
         $this->assertSoftDeleted('categories', $category);
     }


}
