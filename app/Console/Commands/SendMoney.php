<?php

namespace App\Console\Commands;

use App\Jobs\TransferMoneyJob;
use App\Models\Status;
use App\Repositories\TransactionRepository;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SendMoney extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'send:jobs';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send money to user';
    private $transactionRepository;

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(TransactionRepository $transactionRepository)
    {
        $transactions = $transactionRepository->getTransactionLessDate(now());
        $queue = DB::table('jobs')->count();
        foreach ($transactions as $transaction) {
            if ($queue <= env('QUEUE_MAX')) {
                $transaction->fill([
                    'status_id' => Status::IN_PROCESS,
                ])->save();
                TransferMoneyJob::dispatch($transaction->id);
                $queue++;
            }
        }
        if ($transactions->count() > 0) {
            $this->line('Added ' . $transactions->count() . ' transactions in jobs.');
            $this->line(now());
            $this->line('id: ' . $transactions->pluck('id'));
        } else {
            $this->line('Nothing added in jobs.');
        }
    }
}
