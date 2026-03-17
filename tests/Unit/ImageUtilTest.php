<?php

namespace Tests\Unit;

use App\Exceptions\NoReportException;
use App\Utils\ImageUtil;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;
use Tests\TestCase;

class ImageUtilTest extends TestCase
{
    use WithFaker;

    private ImageUtil $imageUtil;

    public function setUp(): void
    {
        parent::setUp();
        $this->imageUtil = app()->make(ImageUtil::class);
    }

    public function testStore()
    {
        $fileForSave = UploadedFile::fake()->image('test.png', 1000, 1000);
        $nameFile = $this->imageUtil->save(
            $fileForSave,
            '/tests/'
        );
        $this->assertTrue(Storage::disk('public')->exists('/tests/' . $nameFile));
        Storage::disk('public')->delete('/tests/' . $nameFile);
    }

    public function testSaveTwoFiles()
    {
        $fileForSave = UploadedFile::fake()->image('test.png', 1000, 1000);
        $nameFile = $this->imageUtil->save(
            $fileForSave,
            '/tests/',
            '/tests/mini/'
        );
        $this->assertTrue(Storage::disk('public')->exists('/tests/' . $nameFile));
        $this->assertTrue(Storage::disk('public')->exists('/tests/mini/' . $nameFile));
        Storage::disk('public')->delete('/tests/' . $nameFile);
        Storage::disk('public')->delete('/tests/mini/' . $nameFile);

    }

    public function testSaveWithSpecialName()
    {
        $fileForSave = UploadedFile::fake()->image('test.png', 1000, 1000);
        $nameFile = 'картинка.jpg';
        $this->imageUtil->save(
            $fileForSave,
            '/tests/',
            '/tests/mini/',
            'public',
            $nameFile
        );
        $this->assertTrue(Storage::disk('public')->exists('/tests/' . $nameFile));
        $this->assertTrue(Storage::disk('public')->exists('/tests/mini/' . $nameFile));
        Storage::disk('public')->delete('/tests/' . $nameFile);
        Storage::disk('public')->delete('/tests/mini/' . $nameFile);
    }

    public function testSaveWithSpecialDisk()
    {
        $fileForSave = UploadedFile::fake()->image('test.png', 1000, 1000);
        $nameFile = $this->imageUtil->save(
            $fileForSave,
            '/tests/',
            '/tests/mini/',
            'local',
        );
        $this->assertTrue(Storage::disk('local')->exists('/tests/' . $nameFile));
        $this->assertTrue(Storage::disk('local')->exists('/tests/mini/' . $nameFile));
        Storage::disk('local')->delete('/tests/' . $nameFile);
        Storage::disk('local')->delete('/tests/mini/' . $nameFile);
    }

    public function testDelete()
    {
        $fileForSave = UploadedFile::fake()->image('test.png', 1000, 1000);
        $nameFile = $this->imageUtil->save(
            $fileForSave,
            '/tests/'
        );
        $this->imageUtil->delete(
            '/tests/' . $nameFile,
        );
        $this->assertFalse(Storage::disk('public')->exists('/tests/' . $nameFile));
    }

    public function testDeleteTwoFiles()
    {
        $fileForSave = UploadedFile::fake()->image('test.png', 1000, 1000);
        $nameFile = $this->imageUtil->save(
            $fileForSave,
            '/tests/',
            '/tests/mini/',
        );
        $this->imageUtil->delete(
            '/tests/' . $nameFile,
            '/tests/mini/' . $nameFile,
        );
        $this->assertFalse(Storage::disk('public')->exists('/tests/' . $nameFile));
        $this->assertFalse(Storage::disk('public')->exists('/tests/mini/' . $nameFile));
    }

    public function testDeleteWithSpecialDisk()
    {
        $fileForSave = UploadedFile::fake()->image('test.png', 1000, 1000);
        $nameFile = $this->imageUtil->save(
            $fileForSave,
            '/tests/',
            '/tests/mini/',
            'local',
        );
        $this->imageUtil->delete(
            '/tests/' . $nameFile,
            '/tests/mini/' . $nameFile,
            'local'
        );
        $this->assertFalse(Storage::disk('local')->exists('/tests/mini/' . $nameFile));
    }

    public function testGenerateUrl()
    {
        $path = '/tests/';
        $fileForSave = UploadedFile::fake()->image('test.png', 1000, 1000);
        $nameFile = $this->imageUtil->save(
            $fileForSave,
            $path,
        );
        $url = $this->imageUtil->getUrl($path . $nameFile);

        $this->assertEquals(
            $url,
            config('app.url') . '/storage' . $path . $nameFile,
        );
        Storage::disk('public')->delete($path . $nameFile);
    }

    public function testStoreException()
    {
        $fileForSave = UploadedFile::fake()->image('test.png', 1000, 1000);
        $nameFile = $this->imageUtil->save(
            $fileForSave,
            '/tests/',
            '/tests/mini/'
        );
        Image::shouldReceive('make')->andThrow(
            new NoReportException('test'),
        );
        try {
            $this->imageUtil->save(
                $fileForSave,
                '/tests/',
                '/tests/mini/',
                'public',
                $nameFile
            );
            $this->markTestIncomplete();
        } catch (\Throwable $exception) {
            $this->assertTrue($exception->getMessage() === config('exceptions.file_is_not_stored.message'));
            $this->assertFalse(Storage::disk('public')->exists('/tests/' . $nameFile));
            $this->assertFalse(Storage::disk('public')->exists('/tests/mini/' . $nameFile));
        }
    }

    public function testDeleteException()
    {
        Storage::shouldReceive('delete')->andThrow(
            new NoReportException('test'),
        );
        try {
            $this->imageUtil->delete();
            $this->markTestIncomplete();
        } catch (\Throwable $exception) {
            $this->assertTrue($exception->getMessage() === config('exceptions.file_is_not_destroy.message'));
        }
    }
}
