<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Budget;

class BudgetController extends Controller
{
    public function setBudget(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric',
            'month' => 'required|integer',
            'year' => 'required|integer'
        ]);

        $budget = Budget::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'month' => $request->month,
                'year' => $request->year
            ],
            [
                'amount' => $request->amount
            ]
        );

        return response()->json([
            'message' => 'Budget saved',
            'data' => $budget
        ]);
    }
}
