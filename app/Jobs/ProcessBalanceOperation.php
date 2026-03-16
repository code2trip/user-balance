<?php

namespace App\Jobs;

use App\Services\BalanceService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessBalanceOperation implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    private $login;
    private $type;
    private $amount;
    private $description;

    public function __construct($login, $type, $amount, $description)
    {
        $this->login = $login;
        $this->type = $type;
        $this->amount = (float) $amount;
        $this->description = $description;
    }

    public function handle(BalanceService $balanceService)
    {
        $balanceService->processByLogin(
            $this->login,
            $this->type,
            $this->amount,
            $this->description
        );

        Log::info('Операция по балансу выполнена через очередь', [
            'login' => $this->login,
            'type' => $this->type,
            'amount' => $this->amount,
        ]);
    }
}
