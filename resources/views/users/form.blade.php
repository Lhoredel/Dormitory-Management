@extends('layouts.app')

@section('content')
<div class="page-head">
    <div><h1>{{ $user ? 'Edit user' : 'Add user' }}</h1><div class="muted">Administrator accounts can manage users.</div></div>
    <a class="btn btn-secondary" href="{{ route('users.index') }}">Back to users</a>
</div>
<section class="card">
    <form method="post" action="{{ $user ? route('users.update', $user) : route('users.store') }}">
        @csrf @if ($user) @method('PUT') @endif
        <div class="form-grid">
            <div><label for="name">Name</label><input id="name" name="name" value="{{ old('name', $user?->name) }}" required>@error('name')<div class="field-error">{{ $message }}</div>@enderror</div>
            <div><label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email', $user?->email) }}" required>@error('email')<div class="field-error">{{ $message }}</div>@enderror</div>
            <div><label for="password">Password {{ $user ? '(leave blank to keep current)' : '' }}</label><input id="password" name="password" type="password" @if (!$user) required @endif autocomplete="new-password">@error('password')<div class="field-error">{{ $message }}</div>@enderror</div>
            <div><label for="password_confirmation">Confirm password</label><input id="password_confirmation" name="password_confirmation" type="password" @if (!$user) required @endif autocomplete="new-password"></div>
            <div><label for="role">Role</label><select id="role" name="role" required><option value="staff" @selected(old('role', $user?->role ?? 'staff') === 'staff')>Staff</option><option value="admin" @selected(old('role', $user?->role) === 'admin')>Administrator</option><option value="resident" @selected(old('role', $user?->role) === 'resident')>Resident (portal pending)</option></select>@error('role')<div class="field-error">{{ $message }}</div>@enderror</div>
        </div>
        <div class="form-actions"><button class="btn" type="submit">Save user</button><a class="btn btn-secondary" href="{{ route('users.index') }}">Cancel</a></div>
    </form>
</section>
@endsection
