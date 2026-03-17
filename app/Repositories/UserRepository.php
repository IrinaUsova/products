<?php


namespace App\Repositories;

use App\Models\User;

/**
 * Class CategoriesItemRepository
 * @package App\Repositories
 */
class UserRepository extends CoreRepository
{
    public function getModelClass(): string
    {
        return User::class;
    }

    public function findByEmail(string $email)
    {
        return $this->model->where('email', $email)->firstOrFail();
    }
}
