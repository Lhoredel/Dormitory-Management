<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class ResidentController extends ResourceController
{
    protected string $modelClass = Resident::class;
    protected string $resource = 'residents';
    protected string $title = 'Residents';
    protected array $columns = ['first_name' => 'First name', 'last_name' => 'Last name', 'email' => 'Email', 'phone' => 'Phone', 'status' => 'Status'];
    protected array $fields = [
        'first_name' => ['label' => 'First name', 'type' => 'text'],
        'last_name' => ['label' => 'Last name', 'type' => 'text'],
        'email' => ['label' => 'Email', 'type' => 'email', 'nullable' => true],
        'phone' => ['label' => 'Phone', 'type' => 'text', 'nullable' => true],
        'gender' => ['label' => 'Gender', 'type' => 'select', 'nullable' => true, 'options' => ['female' => 'Female', 'male' => 'Male', 'other' => 'Other']],
        'date_of_birth' => ['label' => 'Date of birth', 'type' => 'date', 'nullable' => true],
        'emergency_contact_name' => ['label' => 'Emergency contact name', 'type' => 'text', 'nullable' => true],
        'emergency_contact_phone' => ['label' => 'Emergency contact phone', 'type' => 'text', 'nullable' => true],
        'address' => ['label' => 'Address', 'type' => 'textarea', 'nullable' => true],
        'status' => ['label' => 'Status', 'type' => 'select', 'options' => ['active' => 'Active', 'inactive' => 'Inactive']],
    ];

    protected function rules(?Model $record = null): array
    {
        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('residents')->ignore($record?->getKey())],
            'phone' => ['nullable', 'string', 'max:30'],
            'gender' => ['nullable', Rule::in(['female', 'male', 'other'])],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'emergency_contact_name' => ['nullable', 'string', 'max:150'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ];
    }

    protected function deletionMessage(Model $record): ?string
    {
        /** @var Resident $record */
        if ($record->payments()->exists() || $record->allocations()->exists() || $record->reservations()->exists()) {
            return 'This resident has financial or housing history and cannot be deleted.';
        }

        return null;
    }
}
