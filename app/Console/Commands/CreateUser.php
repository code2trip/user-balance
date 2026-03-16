<?php

namespace App\Console\Commands;

use App\Models\Balance;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Exception;

class CreateUser extends Command
{
    protected $signature = 'balance:create-user
        {login : Логин пользователя}
        {name : Имя пользователя}
        {email : Email пользователя}
        {password : Пароль пользователя}';

    protected $description = 'Создать пользователя и баланс';

    public function handle()
    {
        try {
            $user = User::query()->create([
                'login' => $this->argument('login'),
                'name' => $this->argument('name'),
                'email' => $this->argument('email'),
                'password' => Hash::make($this->argument('password')),
            ]);
        } catch (Exception $e) {
            $this->error('Ошибка при создании пользователя: ' . $e->getMessage());
            return self::FAILURE;
        }

        try {
            Balance::query()->create([
                'user_id' => $user->id,
                'amount' => 0,
            ]);
        } catch (Exception $e) {
            $this->error('Ошибка при создании баланса: ' . $e->getMessage());
            return self::FAILURE;
        }

        Log::info('Создан новый пользователь', ['login' => $user->login]);
        $this->info('Пользователь ' . $user->login . ' успешно создан.');

        return self::SUCCESS;
    }
}
