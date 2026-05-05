<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\Budget;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function monthly(Request $request)
    {
        $month = $request->month;
        $year = $request->year;
        $userId = auth()->id();

        // Total Expense
        $totalExpense = Expense::where('user_id', $userId)
            ->whereMonth('expense_date', $month)
            ->whereYear('expense_date', $year)
            ->sum('amount');

        // Budget
        $budget = Budget::where('user_id', $userId)
            ->where('month', $month)
            ->where('year', $year)
            ->first();

        $budgetAmount = $budget ? $budget->amount : 0;

        return response()->json([
            'month' => $month,
            'year' => $year,
            'total_expense' => $totalExpense,
            'budget' => $budgetAmount,
            'status' => $totalExpense > $budgetAmount ? 'Over Budget' : 'Within Budget'
        ]);
    }

    public function categoryWise(Request $request)
    {
        $month = $request->month;
        $year = $request->year;
        $userId = auth()->id();

        $data = Expense::selectRaw('category_id, SUM(amount) as total')
            ->where('user_id', $userId)
            ->whereMonth('expense_date', $month)
            ->whereYear('expense_date', $year)
            ->groupBy('category_id')
            ->with('category', function ($query) {
                $query->select('id', 'name');
            })
            ->get();

        return response()->json($data);
    }

    public function pieChart(Request $request)
    {
        $month = $request->month;
        $year = $request->year;
        $userId = auth()->id();

        $data = Expense::selectRaw('category_id, SUM(amount) as total')
            ->where('user_id', $userId)
            ->whereMonth('expense_date', $month)
            ->whereYear('expense_date', $year)
            ->groupBy('category_id')
            ->with('category')
            ->get();

        $labels = [];
        $values = [];

        foreach ($data as $item) {
            $labels[] = $item->category->name;
            $values[] = $item->total;
        }

        return response()->json([
            'labels' => $labels,
            'values' => $values
        ]);
    }

    public function dailyTrend(Request $request)
    {
        $month = $request->month;
        $year = $request->year;
        $userId = auth()->id();

        $data = Expense::selectRaw('DATE(expense_date) as date, SUM(amount) as total')
            ->where('user_id', $userId)
            ->whereMonth('expense_date', $month)
            ->whereYear('expense_date', $year)
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return response()->json($data);
    }
}