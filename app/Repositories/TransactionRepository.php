<?php


namespace App\Repositories;

use App\Models\Status;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class CategoriesItemRepository
 * @package App\Repositories
 */
class TransactionRepository extends CoreRepository
{
    public function getModelClass(): string
    {
        return Transaction::class;
    }

    public function getTransactionUserId(int $id, int $typeTransaction): Collection
    {
        return $this->model
            ->statusTransaction(Status::SUCCESS)
            ->typeTransaction($typeTransaction)
            ->where('from_user_id', $id)->get();
    }
    public function getIncomeByTransfer(int $id, int $typeTransaction): Collection
    {
        return $this->model
            ->statusTransaction(Status::SUCCESS)
            ->typeTransaction($typeTransaction)
            ->where('to_user_id', $id)
            ->get();
    }
    public function getTransactionLessDate(string $date): Collection
    {
        return $this->model
            ->where('after', null)
            ->orWhere('after', '<=', $date)
            ->statusTransaction(Status::NEW)
            ->get();
    }
}
