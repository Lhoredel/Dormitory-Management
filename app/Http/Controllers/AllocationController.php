<?php

namespace App\Http\Controllers;

use App\Models\Allocation;
use App\Models\Bed;
use App\Models\Resident;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AllocationController extends ResourceController
{
    protected string $modelClass = Allocation::class;
    protected string $resource = 'allocations';
    protected string $title = 'Allocations';
    protected array $with = ['resident', 'bed.room'];
    protected array $columns = ['resident.full_name' => 'Resident', 'bed.bed_number' => 'Bed', 'start_date' => 'Start date', 'end_date' => 'End date', 'status' => 'Status'];
    protected array $fields = [
        'resident_id' => ['label' => 'Resident', 'type' => 'relation', 'options' => 'residents'],
        'bed_id' => ['label' => 'Bed', 'type' => 'relation', 'options' => 'beds'],
        'start_date' => ['label' => 'Start date', 'type' => 'date'],
        'end_date' => ['label' => 'End date', 'type' => 'date', 'nullable' => true],
        'status' => ['label' => 'Status', 'type' => 'select', 'options' => ['active' => 'Active', 'ended' => 'Ended']],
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
            'status' => ['required', 'in:active,ended'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        DB::transaction(function () use ($validated): void {
            $bed = Bed::query()->lockForUpdate()->findOrFail($validated['bed_id']);
            if ($validated['status'] === 'active') {
                $this->ensureAvailable($validated, $bed);
            }

            Allocation::create($validated);
            if ($validated['status'] === 'active') {
                $bed->update(['status' => 'occupied']);
            }
        });

        return redirect()->route($this->resource.'.index')->with('success', $this->title.' created successfully.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        DB::transaction(function () use ($id, $validated): void {
            $allocation = Allocation::query()->lockForUpdate()->findOrFail($id);
            $previousBedId = $allocation->bed_id;
            $bedIds = array_unique([$previousBedId, $validated['bed_id']]);
            $beds = Bed::query()->whereIn('id', $bedIds)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $bed = $beds->get($validated['bed_id']);

            if ($validated['status'] === 'active') {
                $this->ensureAvailable($validated, $bed, $allocation);
            }

            $allocation->update($validated);
            foreach ($bedIds as $bedId) {
                $this->syncBedStatus($beds->get($bedId));
            }
        });

        return redirect()->route($this->resource.'.index')->with('success', $this->title.' updated successfully.');
    }

    public function destroy(int $id): RedirectResponse
    {
        DB::transaction(function () use ($id): void {
            $allocation = Allocation::query()->lockForUpdate()->findOrFail($id);
            $bed = Bed::query()->lockForUpdate()->findOrFail($allocation->bed_id);
            $allocation->delete();
            $this->syncBedStatus($bed);
        });

        return redirect()->route($this->resource.'.index')->with('success', $this->title.' deleted successfully.');
    }

    private function ensureAvailable(array $validated, Bed $bed, ?Allocation $current = null): void
    {
        if ($bed->status !== 'available' && ! ($current?->status === 'active' && $current->bed_id === $bed->id)) {
            throw ValidationException::withMessages(['bed_id' => 'This bed is not available.']);
        }

        $overlap = fn (Builder $query) => $query
            ->where('status', 'active')
            ->where('start_date', '<=', $validated['end_date'] ?? '9999-12-31')
            ->where(fn (Builder $dates) => $dates->whereNull('end_date')->orWhereDate('end_date', '>=', $validated['start_date']));

        $bedConflict = Allocation::query()->where('bed_id', $bed->id)->where($overlap);
        if ($current) {
            $bedConflict->where('id', '!=', $current->getKey());
        }
        if ($bedConflict->exists()) {
            throw ValidationException::withMessages(['bed_id' => 'This bed already has an overlapping active allocation.']);
        }

        $residentConflict = Allocation::query()->where('resident_id', $validated['resident_id'])->where($overlap);
        if ($current) {
            $residentConflict->where('id', '!=', $current->getKey());
        }
        if ($residentConflict->exists()) {
            throw ValidationException::withMessages(['resident_id' => 'This resident already has an overlapping active allocation.']);
        }
    }

    private function syncBedStatus(Bed $bed): void
    {
        if ($bed->status === 'maintenance') {
            return;
        }

        $bed->update([
            'status' => Allocation::query()->where('bed_id', $bed->id)->where('status', 'active')->exists()
                ? 'occupied'
                : 'available',
        ]);
    }
}
