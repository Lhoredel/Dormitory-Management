@extends('layouts.app')

@section('content')
<div class="page-head"><div><h1>Resident portal</h1><div class="muted">Welcome, {{ auth()->user()->name }}.</div></div></div>
<section class="card">
    <h2>Your account is ready</h2>
    <p class="muted">Your resident profile has not been linked to this login yet. For your privacy, resident records and staff management pages are unavailable until an administrator links your account to your resident profile.</p>
    <p>Please contact your dormitory administrator for assistance.</p>
</section>
@endsection
