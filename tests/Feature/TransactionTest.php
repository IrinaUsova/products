<?php

namespace Tests\Feature;

use App\Jobs\TransferMoneyJob;
use App\Models\Status;
use App\Models\Transaction;
use App\Models\TransactionType;
use App\Models\User;
use App\Repositories\UserRepository;
use App\Services\TransactionService;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class TransactionTest extends TestCase
{
    use WithoutMiddleware;
    private TransactionService $transactionService;
    private UserRepository $userRepository;

    public function __construct(?string $name = null, array $data = [], $dataName = '')
    {
        parent::__construct($name, $data, $dataName);
        $this->transactionService = app()->make(TransactionService::class);
        $this->userRepository = app()->make(UserRepository::class);
    }

    public function testTransactionOutflow()
    {
        User::factory(10)->create();
        $transactions = Transaction::factory(100)->create();
        $userId = $transactions->pluck('from_user_id')->random();
        $user = $this->userRepository->find($userId);
        Auth::shouldReceive('user')->once()->andreturn($user);
        $balance = $this->transactionService->getBalanceUser($userId);
        $dataTransfer =  [
            'sum' => $balance/2
        ];
        $response = $this->withHeaders(['Accept' => 'application/json'])
            ->post(route('api.outflow', $userId), $dataTransfer);
        $response->assertStatus(
            Response::HTTP_OK
        );
        $responseBody = $response->json();

        $this->assertDatabaseHas('transactions', [
            'id' => $responseBody['id'],
            'from_user_id' => $userId,
            'amount' => $dataTransfer['sum'],
            'type_id' => TransactionType::OUTFLOW,
            'status_id' => Status::SUCCESS
        ]);
    }
    public function testExeptionOtflowNegativeBalance()
    {
        User::factory(10)->create();
        $transactions = Transaction::factory(100)->create();
        $userId = $transactions->pluck('from_user_id')->random();
        $user = $this->userRepository->find($userId);
        Auth::shouldReceive('user')->once()->andreturn($user);
        $balance = $this->transactionService->getBalanceUser($userId);
        $dataTransfer =  [
            'sum' => $balance + 1
        ];
        $response = $this->withHeaders(['Accept' => 'application/json'])
            ->post(route('api.outflow', $userId), $dataTransfer);

        $response->assertStatus(
            Response::HTTP_INTERNAL_SERVER_ERROR
        );

        $this->assertTrue($response->json()['message'] === "Недостаточно средств");
    }
    public function testTransactionTransfer()
    {
        Queue::fake();
        User::factory(10)->create();
        $transactions = Transaction::factory(10)->create();
        $userIdAll = $transactions->pluck('from_user_id');
        $userIdFrom = $userIdAll->random();
        $userIdTo = $userIdAll->forget($userIdAll->search($userIdFrom))->random();
        $user = $this->userRepository->find($userIdFrom);
        Auth::shouldReceive('user')->once()->andreturn($user);
        $balance = $this->transactionService->getBalanceUser($userIdFrom);
        $dateTransfer = date("Y-m-d H:i:s", strtotime(now(). ' + 3 minutes'));
        $dataTransfer =  [
            'sum' => $balance/4,
            'user_receiver' => $userIdTo,
            'date_transfer' => $dateTransfer,
        ];
        $response = $this->withHeaders(['Accept' => 'application/json'])
            ->post(route('api.transfer', $userIdFrom), $dataTransfer);
        $response->assertStatus(
            Response::HTTP_OK
        );
        $responseBody = $response->json();
        Queue::assertPushed(TransferMoneyJob::class, fn ($job) => !is_null($job->delay));
        $this->assertDatabaseHas('transactions', [
            'id' => $responseBody['id'],
            'from_user_id' => $userIdFrom,
            'to_user_id' => $userIdTo,
            'amount' => $dataTransfer['sum'],
            'after' => $dateTransfer,
            'type_id' => TransactionType::TRANSFER,
            'status_id' => Status::IN_PROCESS
        ]);
    }
    public function testExeptionTransfer()
    {
        User::factory(10)->create();
        $transactions = Transaction::factory(10)->create();
        $userIdAll = $transactions->pluck('from_user_id');
        $userIdFrom = $userIdAll->random();
        $userIdTo = $userIdAll->forget($userIdAll->search($userIdFrom))->random();
        $user = $this->userRepository->find($userIdFrom);
        Auth::shouldReceive('user')->once()->andreturn($user);
        $balance = $this->transactionService->getBalanceUser($userIdFrom);
        $dateTransfer = date("Y-m-d H:i:s", strtotime(now(). ' + 3 minutes'));
        $dataTransfer =  [
            'sum' => $balance + 1,
            'user_receiver' => $userIdTo,
            'date_transfer' => $dateTransfer,
        ];
        $response = $this->withHeaders(['Accept' => 'application/json'])
            ->post(route('api.transfer', $userIdFrom), $dataTransfer);
        $response->assertStatus(
            Response::HTTP_INTERNAL_SERVER_ERROR
        );
        $this->assertTrue($response->json()['message'] === "Недостаточно средств");
    }

}
