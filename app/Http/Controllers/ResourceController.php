<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

abstract class ResourceController extends Controller
{
    protected string $modelClass;
    protected string $resource;
    protected string $title;
    protected array $fields = [];
    protected array $columns = [];
    protected array $with = [];

    abstract protected function rules(?Model $record = null): array;

    protected function options(): array
    {
        return [];
    }

    protected function deletionMessage(Model $record): ?string
    {
        return null;
    }

    protected function records()
    {
        $model = $this->modelClass;

        return $model::query()->with($this->with);
    }

    protected function formData(?Model $record = null): array
    {
        return [
            'title' => $this->title,
            'resource' => $this->resource,
            'fields' => $this->fields,
            'options' => $this->options(),
            'record' => $record,
        ];
    }

    public function index(): View
    {
        return view('resources.index', [
            'title' => $this->title,
            'resource' => $this->resource,
            'columns' => $this->columns,
            'records' => $this->records()->latest()->paginate(15)->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return view('resources.form', $this->formData());
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $model = $this->modelClass;
        $model::create($validated);

        return redirect()->route($this->resource.'.index')->with('success', $this->title.' created successfully.');
    }

    public function show(int $id): View
    {
        return view('resources.show', [
            'title' => $this->title,
            'resource' => $this->resource,
            'record' => $this->records()->findOrFail($id),
            'fields' => $this->fields,
        ]);
    }

    public function edit(int $id): View
    {
        $record = $this->records()->findOrFail($id);

        return view('resources.form', $this->formData($record));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $record = $this->records()->findOrFail($id);
        $record->update($request->validate($this->rules($record)));

        return redirect()->route($this->resource.'.index')->with('success', $this->title.' updated successfully.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $record = $this->records()->findOrFail($id);
        if ($message = $this->deletionMessage($record)) {
            return back()->with('error', $message);
        }
        $record->delete();

        return redirect()->route($this->resource.'.index')->with('success', $this->title.' deleted successfully.');
    }
}
