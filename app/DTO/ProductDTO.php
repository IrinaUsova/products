<?php

namespace App\DTO;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Spatie\DataTransferObject\DataTransferObject;

class ProductDTO extends DataTransferObject
{
    public ?UploadedFile $image;
    public string $name;
    public float $price;
    public string $description;
    public array $categories;

    public static function formRequest(FormRequest $request): self
    {
        return new self([
            'image' => $request->file('image', null),
            'name' => $request->get('name'),
            'price' => floatval($request->get('price', 0)),
            'description' => $request->get('description'),
            'categories' => $request->get('categories'),
        ]);
    }
}
