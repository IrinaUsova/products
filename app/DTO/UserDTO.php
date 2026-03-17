<?php

namespace App\DTO;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Spatie\DataTransferObject\DataTransferObject;

class UserDTO extends DataTransferObject
{
    public ?UploadedFile $image;
    public ?string $fio;
    public ?string $email;
    public ?string $password;
    public ?string $phone;
    public ?string $userAgent;

    public static function formRequest(FormRequest $request): self
    {
        return new self([
            'image' => $request->file('image', null),
            'fio' => $request->get('fio', null),
            'email' => $request->get('email', null),
            'password' => $request->get('password', null),
            'phone' => $request->get('phone', null),
            'userAgent' => $request->userAgent() ?? '',
        ]);
    }
}
