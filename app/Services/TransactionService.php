<?php

namespace App\Services;

use App\Models\Status;
use App\Models\TransactionType;
use App\Repositories\TransactionRepository;

class TransactionService
{
    private TransactionRepository $transactionRepository;

    public function __construct(TransactionRepository $transactionRepository)
    {
        $this->transactionRepository = $transactionRepository;
    }

    public function getBalanceUser(int $userId)
    {
        $sumIncome = $this->transactionRepository
            ->getTransactionUserId($userId, TransactionType::INCOME)
            ->pluck('amount')->sum();
        $sumOutflow = $this->transactionRepository
            ->getTransactionUserId($userId, TransactionType::OUTFLOW)
            ->pluck('amount')->sum();
        $sumTransferSent = $this->transactionRepository
            ->getTransactionUserId($userId, TransactionType::TRANSFER)
            ->pluck('amount')->sum();
        $sumTransferAccept = $this->transactionRepository
            ->getIncomeByTransfer($userId, TransactionType::TRANSFER)
            ->pluck('amount')->sum();
        return $sumIncome - $sumOutflow - $sumTransferSent + $sumTransferAccept;
    }

    public function transactionTransfer(int $userIdSender, array $dataTransfer)
    {
        $dateTransfer = $dataTransfer['date_transfer'] ?? null;
        $balance = $this->getBalanceUser($userIdSender);
        if (($balance - $dataTransfer['sum']) < 0) {
            throw new \Exception('Недостаточно средств');
        }
        $transaction = $this->transactionRepository->store([
            'amount' => $dataTransfer['sum'],
            'from_user_id' => $userIdSender,
            'to_user_id' => $dataTransfer['user_receiver'],
            'type_id' => TransactionType::TRANSFER,
            'status_id' => Status::NEW,
            'after' => $dateTransfer
        ]);
        return $transaction;
    }

    public function outflowMoney(int $userIdSender, array $dataTransfer)
    {
        $balance = $this->getBalanceUser($userIdSender);
        if (($balance - $dataTransfer['sum']) < 0) {
            throw new \Exception('Недостаточно средств');
        }
        $transaction = $this->transactionRepository->store([
            'amount' => $dataTransfer['sum'],
            'from_user_id' => $userIdSender,
            'type_id' => TransactionType::OUTFLOW,
            'status_id' => Status::NEW,
        ]);
        return $transaction;
    }
}
