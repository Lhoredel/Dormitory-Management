<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $from = $validated['from'] ?? now()->startOfMonth()->toDateString();
        $to = $validated['to'] ?? now()->endOfMonth()->toDateString();

        $payments = Payment::with('resident')->whereBetween('payment_date', [$from, $to])->orderByDesc('payment_date')->get();
        $expenses = Expense::whereBetween('expense_date', [$from, $to])->orderByDesc('expense_date')->get();

        return view('reports.index', [
            'from' => $from,
            'to' => $to,
            'payments' => $payments,
            'expenses' => $expenses,
            'paymentTotal' => $payments->where('status', 'paid')->sum('amount'),
            'expenseTotal' => $expenses->sum('amount'),
        ]);
    }
}
