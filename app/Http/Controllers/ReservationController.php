<?php

namespace App\Http\Controllers;

use App\Models\Bed;
use App\Models\Resident;
use App\Models\Reservation;
use Illuminate\Database\Eloquent\Model;

class ReservationController extends ResourceController
{
    protected string $modelClass = Reservation::class;
    protected string $resource = 'reservations';
    protected string $title = 'Reservations';
    protected array $with = ['resident', 'bed.room'];
    protected array $columns = ['resident.full_name' => 'Resident', 'bed.bed_number' => 'Bed', 'start_date' => 'Start date', 'end_date' => 'End date', 'status' => 'Status'];
    protected array $fields = [
        'resident_id' => ['label' => 'Resident', 'type' => 'relation', 'options' => 'residents'],
        'bed_id' => ['label' => 'Bed', 'type' => 'relation', 'options' => 'beds'],
        'start_date' => ['label' => 'Start date', 'type' => 'date'],
        'end_date' => ['label' => 'End date', 'type' => 'date', 'nullable' => true],
        'status' => ['label' => 'Status', 'type' => 'select', 'options' => ['pending' => 'Pending', 'confirmed' => 'Confirmed', 'cancelled' => 'Cancelled', 'completed' => 'Completed']],
        'notes' => ['label' => 'Notes', 'type' => 'textarea', 'nullable' => true],
    ];

    protected function options(): array
    {
        return [
            'residents' => Resident::orderBy('last_name')->get()->mapWithKeys(fn (Resident $resident) => [$resident->id => $resident->full_name])->all(),
            'beds' => Bed::with('room')->orderBy('bed_number')->get()->mapWithKeys(fn (Bed $bed) => [$bed->id => $bed->room->room_number.' - '.$bed->bed_number])->all(),
        ];
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'resident_id' => ['required', 'exists:residents,id'],
            'bed_id' => ['required', 'exists:beds,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status' => ['required', 'in:pending,confirmed,cancelled,completed'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
