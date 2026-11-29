<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Resident;
use Illuminate\Database\Eloquent\Model;

class PaymentController extends ResourceController
{
    protected string $modelClass = Payment::class;
    protected string $resource = 'payments';
    protected string $title = 'Payments';
    protected array $with = ['resident'];
    protected array $columns = ['resident.full_name' => 'Resident', 'amount' => 'Amount', 'payment_date' => 'Date', 'payment_method' => 'Method', 'status' => 'Status'];
    protected array $fields = [
        'resident_id' => ['label' => 'Resident', 'type' => 'relation', 'options' => 'residents'],
        'amount' => ['label' => 'Amount', 'type' => 'number', 'step' => '0.01'],
        'payment_date' => ['label' => 'Payment date', 'type' => 'date'],
        'payment_method' => ['label' => 'Method', 'type' => 'select', 'options' => ['cash' => 'Cash', 'bank_transfer' => 'Bank transfer', 'card' => 'Card', 'mobile_money' => 'Mobile money']],
        'reference' => ['label' => 'Reference', 'type' => 'text', 'nullable' => true],
        'period' => ['label' => 'Billing period', 'type' => 'text', 'nullable' => true],
        'status' => ['label' => 'Status', 'type' => 'select', 'options' => ['paid' => 'Paid', 'pending' => 'Pending', 'refunded' => 'Refunded']],
        'notes' => ['label' => 'Notes', 'type' => 'textarea', 'nullable' => true],
    ];

    protected function options(): array
    {
        return ['residents' => Resident::orderBy('last_name')->get()->mapWithKeys(fn (Resident $resident) => [$resident->id => $resident->full_name])->all()];
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'resident_id' => ['required', 'exists:residents,id'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'payment_date' => ['required', 'date'],
            'payment_method' => ['required', 'in:cash,bank_transfer,card,mobile_money'],
            'reference' => ['nullable', 'string', 'max:100'],
            'period' => ['nullable', 'string', 'max:30'],
            'status' => ['required', 'in:paid,pending,refunded'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
