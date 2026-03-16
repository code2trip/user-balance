<?php

namespace App\Http\Controllers;

use App\Models\Operation;
use Illuminate\Http\Request;

class OperationController extends Controller
{
    public function index()
    {
        return view('operations');
    }

    public function list(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'sort' => ['nullable', 'in:asc,desc'],
        ]);

        $query = Operation::query()->where('user_id', $request->user()->id);

        if (!empty($validated['search'])) {
            $query->where('description', 'like', '%' . $validated['search'] . '%');
        }

        $sort = $validated['sort'] ?? 'desc';
        $operations = $query
            ->orderBy('created_at', $sort)
            ->paginate(15)
            ->withQueryString();

        return response()->json($operations);
    }
}
