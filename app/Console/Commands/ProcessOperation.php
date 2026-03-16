<?php

namespace App\Console\Commands;

use App\Jobs\ProcessBalanceOperation;
use App\Models\Operation;
use App\Services\BalanceService;
use Illuminate\Console\Command;
use Throwable;

class ProcessOperation extends Command
{
    protected $signature = 'balance:process-operation
        {login : Логин пользователя}
        {type : Тип операции credit/debit}
        {amount : Сумма операции}
        {description : Описание операции}
        {--queued : Выполнить через очередь}';

    protected $description = 'Провести операцию по балансу пользователя';

    public function handle(BalanceService $balanceService)
    {
        $type = (string) $this->argument('type');
        if (!is_numeric($this->argument('amount'))) {
            $this->error('Сумма должна быть числом.');
            return self::FAILURE;
        }

        $amount = (float) $this->argument('amount');

        if (!in_array($type, [Operation::TYPE_CREDIT, Operation::TYPE_DEBIT], true)) {
            $this->error('Тип операции должен быть credit или debit.');
            return self::FAILURE;
        }

        if ($amount <= 0) {
            $this->error('Сумма операции должна быть больше нуля.');
            return self::FAILURE;
        }

        $login = (string) $this->argument('login');
        $description = (string) $this->argument('description');

        if ($this->option('queued')) {
            ProcessBalanceOperation::dispatch($login, $type, $amount, $description);
            $this->info('Операция добавлена в очередь.');
            return self::SUCCESS;
        }

        try {
            $balanceService->processByLogin($login, $type, $amount, $description);
        } catch (Throwable $exception) {
            $this->error($exception->getMessage());
            return self::FAILURE;
        }

        $this->info('Операция выполнена успешно.');
        return self::SUCCESS;
    }
}
