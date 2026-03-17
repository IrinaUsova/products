<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Transaction\OutflowRequest;
use App\Http\Requests\Transaction\TransferRequest;
use App\Jobs\TransferMoneyJob;
use App\Models\TransactionType;
use App\Repositories\TransactionRepository;
use App\Services\TransactionService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;

class TransactionController extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
    private TransactionRepository $transactionRepository;
    private TransactionService $transactionService;

    public function __construct(TransactionRepository $transactionRepository, TransactionService $transactionService)
    {
        $this->transactionRepository = $transactionRepository;
        $this->transactionService = $transactionService;
    }
    public function index(Request $request, int $userId)
    {
        $authUserId = auth()->user()->id;
        if ($userId !== $authUserId) {
            throw new \Exception('Допускается совершать операции только со своим счётом') ;
        }
        return response()->json($this->transactionService->getBalanceUser($request->userId));
    }
    public function outflow(OutflowRequest $request, int $userId)
    {
        $authUserId = auth()->user()->id;
        if ($userId !== $authUserId) {
            throw new \Exception('Допускается совершать операции только со своим счётом') ;
        }
        return response()->json($this->transactionService->outflowMoney($authUserId, $request->validated()));
    }
    public function transfer(TransferRequest $request, int $userId)
    {
        $authUserId = auth()->user()->id;
        if ($userId !== $authUserId) {
            throw new \Exception('Допускается совершать операции только со своим счётом') ;
        }
        return response()->json($this->transactionService->transactionTransfer($authUserId, $request->validated()));
    }
}
