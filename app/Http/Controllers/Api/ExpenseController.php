<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Expense;

class ExpenseController extends Controller
{
    // Add Expense
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'amount' => 'required|numeric',
            'expense_date' => 'required|date'
        ]);

        $expense = Expense::create([
            'user_id' => auth()->id(),
            'category_id' => $request->category_id,
            'amount' => $request->amount,
            'note' => $request->note,
            'expense_date' => $request->expense_date
        ]);

        return response()->json([
            'message' => 'Expense added',
            'data' => $expense
        ]);
    }

    // List Expenses
    public function index()
    {
        $expenses = Expense::with('category')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return response()->json($expenses);
    }

    public function update(Request $request, $id)
    {
        $expense = Expense::findOrFail($id);

        $expense->update([
            'amount' => $request->amount,
            'category_id' => $request->category_id,
            'expense_date' => $request->expense_date,
            'note' => $request->note,
        ]);

        return response()->json([
            'message' => 'Expense updated successfully'
        ]);
    }

    // Delete Expense
    public function destroy($id)
    {
        $expense = Expense::where('user_id', auth()->id())
            ->findOrFail($id);

        $expense->delete();

        return response()->json([
            'message' => 'Expense deleted'
        ]);
    }
}
