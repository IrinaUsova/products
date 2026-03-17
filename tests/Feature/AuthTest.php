<?php

namespace Tests\Feature;

use App\Exceptions\NoReportException;
use App\Models\User;
use App\Repositories\UserRepository;
use App\Utils\ImageUtil;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Mockery\MockInterface;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use WithoutMiddleware;

    private ImageUtil $imageUtil;
    private array $user;

    public function __construct(?string $name = null, array $data = [], $dataName = '')
    {
        parent::__construct($name, $data, $dataName);
        $this->imageUtil = app()->make(ImageUtil::class);
    }

     public function setUp(): void
     {
         parent::setUp();
         $this->user = User::factory()->make()->getAttributes();
     }

     public function testRegister()
     {
         $this->user['image'] = UploadedFile::fake()->image('test.png', 1000, 1000);
         $response = $this->withHeaders(['Accept' => 'application/json'])
             ->post(route('api.register'), $this->user);
         $response->assertStatus(Response::HTTP_OK);

         $response = $response->json();
         $this->user['id'] = $response['id'];
         unset( $this->user['password']);
         $imageName = last(explode('/', $response['image']));
         $this->user['image'] = $imageName;

         $this->assertDatabaseHas('users', $this->user);

         $this->imageUtil->delete(
             config('filesystems.path_inside_disk.products.images') . $imageName,
             config('filesystems.path_inside_disk.products.images_mini') . $imageName
         );
     }
     public function testExeptionRegister()
     {
         $this->user['image'] = UploadedFile::fake()->image('test.png', 1000, 1000);
         $this->mock(UserRepository::class, function (MockInterface $mock) {
             $mock->shouldReceive('store')->andThrow(
                 new NoReportException('test'),
             );
         });

         $countFilesBefore = count(Storage::disk('public')
             ->allFiles(config('filesystems.path_inside_disk.products.images')));
         $countMiniFilesBefore = count(Storage::disk('public')
             ->allFiles(config('filesystems.path_inside_disk.products.images_mini')));

         $response = $this->withHeaders(['Accept' => 'application/json'])
             ->post(route('api.register'), $this->user);

         $countFilesAfter = count(Storage::disk('public')
             ->allFiles(config('filesystems.path_inside_disk.products.images')));
         $countMiniFilesAfter = count(Storage::disk('public')
             ->allFiles(config('filesystems.path_inside_disk.products.images_mini')));

         $this->assertTrue($countFilesBefore === $countFilesAfter);
         $this->assertTrue($countMiniFilesBefore === $countMiniFilesAfter);
         $response->assertStatus(Response::HTTP_BAD_REQUEST);
         $this->assertTrue($response->json()['message'] === config('exceptions.user_already_exists.message'));
     }

    public function testLoginUser()
    {
        $user = User::factory()->create()->getAttributes();
        $response = $this->withSession([
            'Accept' => 'application/json',
            'X-API-KEY' => config('auth.x_api_key')
        ])->post(route('api.login'), [
                'email' => $user['email'],
                'password' => 'password'
            ]);
        $response->assertStatus(Response::HTTP_OK);

        unset($user['password']);
        unset($user['created_at']);
        unset($user['updated_at']);
        $user['token'] = $response->json()['token'];
        $this->assertEquals($response->json(), $user);
    }
    public function testExeptionLogin()
    {
        $user = User::factory()->create()->getAttributes();

        $response = $this->withHeaders([
            'Accept' => 'application/json',
            'x-api-key' => config('auth.x_api_key')
        ])->post(route('api.login'), [
                'email' => $user['email'],
                'password' => 'invalid_password'
            ]);

        $response->assertStatus(Response::HTTP_UNAUTHORIZED);
    }
}
