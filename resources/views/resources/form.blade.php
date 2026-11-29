@extends('layouts.app')

@section('content')
<div class="page-head">
    <div><h1>{{ $record ? 'Edit' : 'Add' }} {{ \Illuminate\Support\Str::singular($title) }}</h1><div class="muted">Enter the details below.</div></div>
    <a class="btn btn-secondary" href="{{ route($resource.'.index') }}">Back to {{ strtolower($title) }}</a>
</div>
<section class="card">
    <form method="post" action="{{ $record ? route($resource.'.update', $record) : route($resource.'.store') }}">
        @csrf
        @if ($record) @method('PUT') @endif
        <div class="form-grid">
        @foreach ($fields as $name => $field)
            @php
                $value = old($name, $record?->{$name});
                if ($value instanceof \DateTimeInterface) $value = $value->format('Y-m-d');
                $inputType = $field['type'] === 'relation' ? 'select' : $field['type'];
            @endphp
            <div class="{{ in_array($inputType, ['textarea']) ? 'field-full' : '' }}">
                <label for="{{ $name }}">{{ $field['label'] }} @if (!($field['nullable'] ?? false))<span aria-hidden="true">*</span>@endif</label>
                @if ($inputType === 'textarea')
                    <textarea id="{{ $name }}" name="{{ $name }}" @if (!($field['nullable'] ?? false)) required @endif>{{ $value }}</textarea>
                @elseif ($inputType === 'select')
                    @php
                        $choices = isset($field['options']) && is_array($field['options']) ? $field['options'] : ($options[$field['options']] ?? []);
                    @endphp
                    <select id="{{ $name }}" name="{{ $name }}" @if (!($field['nullable'] ?? false)) required @endif>
                        @if ($field['nullable'] ?? false)<option value="">— Select —</option>@endif
                        @foreach ($choices as $optionValue => $optionLabel)
                            <option value="{{ $optionValue }}" @selected((string) $value === (string) $optionValue)>{{ $optionLabel }}</option>
                        @endforeach
                    </select>
                @else
                    <input id="{{ $name }}" name="{{ $name }}" type="{{ $inputType }}" value="{{ $value }}" @if (isset($field['step'])) step="{{ $field['step'] }}" @endif @if (!($field['nullable'] ?? false)) required @endif>
                @endif
                @error($name)<div class="field-error">{{ $message }}</div>@enderror
            </div>
        @endforeach
        </div>
        <div class="form-actions">
            <button class="btn" type="submit">Save {{ \Illuminate\Support\Str::singular(strtolower($title)) }}</button>
            <a class="btn btn-secondary" href="{{ route($resource.'.index') }}">Cancel</a>
        </div>
    </form>
</section>
@endsection
