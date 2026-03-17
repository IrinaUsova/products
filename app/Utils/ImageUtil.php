<?php

namespace App\Utils;

use App\Exceptions\BaseException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class ImageUtil
{
    public function save(
        UploadedFile $file,
        string       $path = '',
        string       $pathMini = null,
        string       $disk = 'public',
        string       $inName = null
    ): string
    {
        $name = is_null($inName) ? uniqid('image_', true) . '.jpg' : $inName;
        try {
            $image = Image::make($file);
            $image->resize(700, 700)->save();
            Storage::disk($disk)->putFileAs($path, $image->basePath(), $name);
            if (is_null($pathMini)) {
                return $name;
            }
            $image->resize(200, 200)->save();
            Storage::disk($disk)->putFileAs($pathMini, $image->basePath(), $name);
            return $name;
        } catch (\Throwable $exception) {
            Storage::disk($disk)->delete($path . $name);
            Storage::disk($disk)->delete($pathMini . $name);
            throw new BaseException('file_is_not_stored', $exception);
        }
    }

    public function delete(
        string $path = '',
        string $pathMini = null,
        string $disk = 'public'
    ): void
    {
        try {
            Storage::disk($disk)->delete($path);
            if ($pathMini) {
                Storage::disk($disk)->delete($pathMini);
            }
        } catch (\Throwable $exception) {
            throw new BaseException('file_is_not_destroy', $exception);
        }
    }

    public function getUrl(
        string $path,
        string $disk = 'public'
    ): string
    {
        return Storage::disk($disk)->url($path);
    }
}
