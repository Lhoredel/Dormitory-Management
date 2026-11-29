@extends('layouts.app')

@section('content')
<div class="page-head">
    <div><h1>Users</h1><div class="muted">Manage staff accounts and administrator access.</div></div>
    <a class="btn" href="{{ route('users.create') }}">＋ Add user</a>
</div>
<section class="card"><div class="table-wrap">
    <table><thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Created</th><th>Actions</th></tr></thead><tbody>
    @forelse ($users as $user)
        <tr><td>{{ $user->name }}</td><td>{{ $user->email }}</td><td><span class="tag">{{ ucfirst($user->role) }}</span></td><td>{{ $user->created_at->format('M j, Y') }}</td>
            <td><div class="actions">
                <a class="btn btn-small btn-secondary" href="{{ route('users.edit', $user) }}">Edit</a>
                @if ($user->id !== auth()->id())
                    <form method="post" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Delete this user?')">@csrf @method('DELETE')<button class="btn btn-small btn-danger" type="submit">Delete</button></form>
                @endif
            </div></td>
        </tr>
    @empty<tr><td colspan="5" class="muted">No users found.</td></tr>@endforelse
    </tbody></table>
</div><div class="pagination"><span>Showing {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }} of {{ $users->total() }}</span>{{ $users->links() }}</div></section>
@endsection
