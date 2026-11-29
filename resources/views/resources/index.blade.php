@extends('layouts.app')

@section('content')
<div class="page-head">
    <div><h1>{{ $title }}</h1><div class="muted">Manage {{ strtolower($title) }} records.</div></div>
    <a class="btn" href="{{ route($resource.'.create') }}">＋ Add {{ \Illuminate\Support\Str::singular($title) }}</a>
</div>
<section class="card">
    <div class="table-wrap">
        <table>
            <thead><tr>@foreach ($columns as $label)<th>{{ $label }}</th>@endforeach<th>Actions</th></tr></thead>
            <tbody>
            @forelse ($records as $record)
                <tr>
                    @foreach ($columns as $key => $label)
                        <td>{{ data_get($record, $key) ?: '—' }}</td>
                    @endforeach
                    <td><div class="actions">
                        <a class="btn btn-small btn-secondary" href="{{ route($resource.'.show', $record) }}">View</a>
                        <a class="btn btn-small btn-secondary" href="{{ route($resource.'.edit', $record) }}">Edit</a>
                        <form method="post" action="{{ route($resource.'.destroy', $record) }}" onsubmit="return confirm('Delete this record?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-small btn-danger" type="submit">Delete</button>
                        </form>
                    </div></td>
                </tr>
            @empty
                <tr><td colspan="{{ count($columns) + 1 }}" class="muted">No records yet. Add one to get started.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination"><span>Showing {{ $records->firstItem() ?? 0 }}–{{ $records->lastItem() ?? 0 }} of {{ $records->total() }}</span>{{ $records->links() }}</div>
</section>
@endsection
