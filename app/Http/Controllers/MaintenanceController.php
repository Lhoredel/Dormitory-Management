<?php

namespace App\Http\Controllers;

use App\Models\Maintenance;
use App\Models\Room;
use Illuminate\Database\Eloquent\Model;

class MaintenanceController extends ResourceController
{
    protected string $modelClass = Maintenance::class;
    protected string $resource = 'maintenance';
    protected string $title = 'Maintenance';
    protected array $with = ['room'];
    protected array $columns = ['title' => 'Issue', 'room.room_number' => 'Room', 'priority' => 'Priority', 'status' => 'Status', 'reported_at' => 'Reported'];
    protected array $fields = [
        'room_id' => ['label' => 'Room', 'type' => 'relation', 'options' => 'rooms', 'nullable' => true],
        'title' => ['label' => 'Issue title', 'type' => 'text'],
        'description' => ['label' => 'Description', 'type' => 'textarea', 'nullable' => true],
        'priority' => ['label' => 'Priority', 'type' => 'select', 'options' => ['low' => 'Low', 'medium' => 'Medium', 'high' => 'High', 'urgent' => 'Urgent']],
        'status' => ['label' => 'Status', 'type' => 'select', 'options' => ['open' => 'Open', 'in_progress' => 'In progress', 'completed' => 'Completed']],
        'reported_at' => ['label' => 'Reported date', 'type' => 'date'],
        'completed_at' => ['label' => 'Completed date', 'type' => 'date', 'nullable' => true],
        'cost' => ['label' => 'Cost', 'type' => 'number', 'step' => '0.01', 'nullable' => true],
        'assigned_to' => ['label' => 'Assigned to', 'type' => 'text', 'nullable' => true],
    ];

    protected function options(): array
    {
        return ['rooms' => Room::orderBy('room_number')->pluck('room_number', 'id')->all()];
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'room_id' => ['nullable', 'exists:rooms,id'],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'priority' => ['required', 'in:low,medium,high,urgent'],
            'status' => ['required', 'in:open,in_progress,completed'],
            'reported_at' => ['required', 'date'],
            'completed_at' => ['nullable', 'date', 'after_or_equal:reported_at'],
            'cost' => ['nullable', 'numeric', 'min:0'],
            'assigned_to' => ['nullable', 'string', 'max:150'],
        ];
    }
}
