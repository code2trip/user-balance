<?php

namespace App\Services;

use App\Models\Balance;
use App\Models\Operation;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class BalanceService
{
    public function processByLogin($login, $type, $amount, $description)
    {
        return DB::transaction(function () use ($login, $type, $amount, $description) {
            $user = User::query()->where('login', $login)->first();
            if ($user === null) {
                throw new ModelNotFoundException('Пользователь не найден.');
            }

            $balance = Balance::query()
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->first();

            if ($balance === null) {
                $balance = Balance::query()->create([
                    'user_id' => $user->id,
                    'amount' => 0,
                ]);
            }

            $operation = Operation::query()->create([
                'user_id' => $user->id,
                'type' => $type,
                'amount' => $amount,
                'description' => $description,
                'status' => Operation::STATUS_PENDING,
            ]);

            if ($type === Operation::TYPE_DEBIT && bccomp((string) $balance->amount, (string) $amount, 2) < 0) {
                $operation->status = Operation::STATUS_FAILED;
                $operation->save();

                Log::warning('Операция отклонена: недостаточно средств', [
                    'login' => $login,
                    'amount' => $amount,
                ]);

                throw new RuntimeException('Недостаточно средств для списания.');
            }

            if ($type === Operation::TYPE_CREDIT) {
                $balance->amount = bcadd((string) $balance->amount, (string) $amount, 2);
            } else {
                $balance->amount = bcsub((string) $balance->amount, (string) $amount, 2);
            }

            $balance->save();
            $operation->status = Operation::STATUS_COMPLETED;
            $operation->save();

            Log::info('Операция по балансу выполнена', [
                'login' => $login,
                'type' => $type,
                'amount' => $amount,
            ]);

            return $operation->fresh();
        });
    }
}
