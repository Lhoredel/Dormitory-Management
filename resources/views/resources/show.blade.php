@extends('layouts.app')

@section('content')
<div class="page-head">
    <div><h1>{{ \Illuminate\Support\Str::singular($title) }} details</h1><div class="muted">Record #{{ $record->getKey() }}</div></div>
    <div class="actions">
        <a class="btn btn-secondary" href="{{ route($resource.'.index') }}">Back</a>
        <a class="btn" href="{{ route($resource.'.edit', $record) }}">Edit</a>
    </div>
</div>
<section class="card"><div class="form-grid">
    @foreach ($fields as $name => $field)
        @php
            $value = data_get($record, $name);
            if ($value instanceof \DateTimeInterface) $value = $value->format('Y-m-d');
        @endphp
        <div><label>{{ $field['label'] }}</label><div>{{ $value ?: '—' }}</div></div>
    @endforeach
</div></section>
@endsection
