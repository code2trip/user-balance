<?php

namespace App\Http\Controllers;

use App\Models\Balance;
use App\Models\Operation;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard');
    }

    public function data(Request $request)
    {
        $user = $request->user();

        $balance = Balance::query()->where('user_id', $user->id)->value('amount');
        $operations = Operation::query()
            ->where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->limit(5)
            ->get(['id', 'type', 'amount', 'description', 'status', 'created_at']);

        return response()->json([
            'balance' => (float) ($balance ?? 0),
            'operations' => $operations,
        ]);
    }
}
