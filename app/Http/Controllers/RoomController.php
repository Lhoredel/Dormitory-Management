<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class RoomController extends ResourceController
{
    protected string $modelClass = Room::class;
    protected string $resource = 'rooms';
    protected string $title = 'Rooms';
    protected array $with = ['beds'];
    protected array $columns = ['room_number' => 'Room', 'building' => 'Building', 'floor' => 'Floor', 'capacity' => 'Capacity', 'monthly_rate' => 'Monthly rate', 'status' => 'Status'];
    protected array $fields = [
        'room_number' => ['label' => 'Room number', 'type' => 'text'],
        'building' => ['label' => 'Building', 'type' => 'text', 'nullable' => true],
        'floor' => ['label' => 'Floor', 'type' => 'number'],
        'capacity' => ['label' => 'Capacity', 'type' => 'number'],
        'monthly_rate' => ['label' => 'Monthly rate', 'type' => 'number', 'step' => '0.01'],
        'status' => ['label' => 'Status', 'type' => 'select', 'options' => ['available' => 'Available', 'occupied' => 'Occupied', 'maintenance' => 'Maintenance']],
        'description' => ['label' => 'Description', 'type' => 'textarea', 'nullable' => true],
    ];

    protected function rules(?Model $record = null): array
    {
        return [
            'room_number' => ['required', 'string', 'max:50', Rule::unique('rooms')->ignore($record?->getKey())],
            'building' => ['nullable', 'string', 'max:100'],
            'floor' => ['required', 'integer', 'min:0', 'max:100'],
            'capacity' => ['required', 'integer', 'min:1', 'max:500'],
            'monthly_rate' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(['available', 'occupied', 'maintenance'])],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }

    protected function deletionMessage(Model $record): ?string
    {
        /** @var Room $record */
        if ($record->beds()->where(fn ($query) => $query->whereHas('allocations')->orWhereHas('reservations'))->exists()) {
            return 'This room contains a bed with allocation or reservation history and cannot be deleted.';
        }

        return null;
    }
}
