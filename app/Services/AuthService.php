<?php

namespace App\Services;

use App\DTO\UserDTO;
use App\Exceptions\NoReportException;
use App\Repositories\UserRepository;
use App\Utils\ImageUtil;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    private UserRepository $userRepository;
    private ImageUtil $imageUtil;
    private string $pathToImages;
    private string $pathToImagesMini;


    /**
     * @param UserRepository $userRepository
     * @param ImageUtil $imageUtil
     */
    public function __construct(
        UserRepository $userRepository,
        ImageUtil      $imageUtil
    )
    {
        $this->userRepository = $userRepository;
        $this->imageUtil = $imageUtil;
        $this->pathToImages = config('filesystems.path_inside_disk.products.images');
        $this->pathToImagesMini = config('filesystems.path_inside_disk.products.images_mini');
    }

    public function registerUser(UserDTO $userDTO): array
    {
        $imageName = null;
        try {
            $imageName = $this->imageUtil->save($userDTO->image, $this->pathToImages, $this->pathToImagesMini);
            $user = $this->userRepository->store([
                'image' => $imageName,
                'fio' => $userDTO->fio,
                'email' => $userDTO->email,
                'password' => Hash::make($userDTO->password),
                'phone' => $userDTO->phone,
            ]);
            $user['image_mini'] = $this->imageUtil->getUrl($this->pathToImagesMini . $user->image);
            $user['image'] = $this->imageUtil->getUrl($this->pathToImages . $user->image);

        } catch (\Throwable $exception) {
            if (!is_null($imageName)) {
                $this->imageUtil->delete(
                    $this->pathToImages . $imageName,
                    $this->pathToImagesMini . $imageName
                );
            }
            throw new NoReportException('user_already_exists', $exception);
        }

        //сразу авторизуем пользователя
        $result = $user;
        $result['token'] = $user->createToken($userDTO->userAgent, [])->plainTextToken;
        return $result->toArray();
    }

    public function loginUser(UserDTO $userDTO): array
    {
        $user = $this->userRepository->findByEmail($userDTO->email);
        if (!Hash::check($userDTO->password, $user->password)) {
            throw new NoReportException('invalid_login');
        }
        //авторизуем пользователя
        $result = $user;
        $result['token'] = $user->createToken($userDTO->userAgent, [])->plainTextToken;
        return $result->toArray();
    }

}
