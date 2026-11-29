<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Database\Eloquent\Model;

class ExpenseController extends ResourceController
{
    protected string $modelClass = Expense::class;
    protected string $resource = 'expenses';
    protected string $title = 'Expenses';
    protected array $columns = ['category' => 'Category', 'description' => 'Description', 'amount' => 'Amount', 'expense_date' => 'Date', 'vendor' => 'Vendor'];
    protected array $fields = [
        'category' => ['label' => 'Category', 'type' => 'text'],
        'description' => ['label' => 'Description', 'type' => 'text'],
        'amount' => ['label' => 'Amount', 'type' => 'number', 'step' => '0.01'],
        'expense_date' => ['label' => 'Expense date', 'type' => 'date'],
        'vendor' => ['label' => 'Vendor', 'type' => 'text', 'nullable' => true],
        'reference' => ['label' => 'Reference', 'type' => 'text', 'nullable' => true],
    ];

    protected function rules(?Model $record = null): array
    {
        return [
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'expense_date' => ['required', 'date'],
            'vendor' => ['nullable', 'string', 'max:150'],
            'reference' => ['nullable', 'string', 'max:100'],
        ];
    }
}
