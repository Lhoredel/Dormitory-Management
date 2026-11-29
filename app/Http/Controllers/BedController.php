<?php

namespace App\Http\Controllers;

use App\Models\Bed;
use App\Models\Room;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class BedController extends ResourceController
{
    protected string $modelClass = Bed::class;
    protected string $resource = 'beds';
    protected string $title = 'Beds';
    protected array $with = ['room'];
    protected array $columns = ['room.room_number' => 'Room', 'bed_number' => 'Bed', 'status' => 'Status'];
    protected array $fields = [
        'room_id' => ['label' => 'Room', 'type' => 'relation', 'options' => 'rooms'],
        'bed_number' => ['label' => 'Bed number', 'type' => 'text'],
        'status' => ['label' => 'Status', 'type' => 'select', 'options' => ['available' => 'Available', 'occupied' => 'Occupied', 'maintenance' => 'Maintenance']],
    ];

    protected function options(): array
    {
        return ['rooms' => Room::orderBy('room_number')->pluck('room_number', 'id')->all()];
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'room_id' => ['required', 'exists:rooms,id'],
            'bed_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('beds', 'bed_number')->where('room_id', request()->input('room_id'))->ignore($record?->getKey()),
            ],
            'status' => ['required', 'in:available,occupied,maintenance'],
        ];
    }

    protected function deletionMessage(Model $record): ?string
    {
        /** @var Bed $record */
        if ($record->allocations()->exists() || $record->reservations()->exists()) {
            return 'This bed is linked to an allocation or reservation and cannot be deleted.';
        }

        return null;
    }
}
