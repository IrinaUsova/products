<?php

namespace App\Jobs;

use App\Models\Status;
use App\Repositories\TransactionRepository;
use App\Services\TransactionService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Log\Logger;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class TransferMoneyJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable;

    public $tries = 3;
    private int $idTransaction;

    public function __construct(int $idTransaction)
    {
        $this->idTransaction = $idTransaction;
    }

    public function handle(TransactionService $transactionService, TransactionRepository $transactionRepository)
    {
        $transaction = $transactionRepository->find($this->idTransaction);
        $balance = $transactionService->getBalanceUser($transaction->from_user_id);
        if (($balance - ($transaction->sumTransfer)) < 0) {
            throw new \Exception('Недостаточно средств' . json_encode($transaction->toArray()));
        }
        $transaction->fill([
            'status_id' => Status::SUCCESS,
        ])->save();
    }

    public function failed(\Throwable $e, TransactionRepository $transactionRepository): void
    {
        $transactionRepository->update($this->idTransaction, [
            'status_id' => Status::FAILED
        ]);
    }

}
