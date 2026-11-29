@extends('layouts.app')

@section('content')
<div class="page-head"><div><h1>Dashboard</h1><div class="muted">Dormitory overview for {{ now()->format('F Y') }}.</div></div></div>
<div class="stats">
    <div class="stat"><div class="stat-label">Rooms</div><div class="stat-value">{{ number_format($stats['rooms']) }}</div></div>
    <div class="stat"><div class="stat-label">Beds</div><div class="stat-value">{{ number_format($stats['beds']) }}</div></div>
    <div class="stat"><div class="stat-label">Available beds</div><div class="stat-value">{{ number_format($stats['available_beds']) }}</div></div>
    <div class="stat"><div class="stat-label">Active residents</div><div class="stat-value">{{ number_format($stats['residents']) }}</div></div>
    <div class="stat"><div class="stat-label">Active allocations</div><div class="stat-value">{{ number_format($stats['active_allocations']) }}</div></div>
    <div class="stat"><div class="stat-label">Pending reservations</div><div class="stat-value">{{ number_format($stats['pending_reservations']) }}</div></div>
    <div class="stat"><div class="stat-label">Open maintenance</div><div class="stat-value">{{ number_format($stats['open_maintenance']) }}</div></div>
    <div class="stat"><div class="stat-label">Paid this month</div><div class="stat-value">{{ number_format((float) $stats['payments_this_month'], 2) }}</div></div>
    <div class="stat"><div class="stat-label">Expenses this month</div><div class="stat-value">{{ number_format((float) $stats['expenses_this_month'], 2) }}</div></div>
</div>
<div class="two-col">
    <section class="card"><h2>Recent payments</h2><div class="table-wrap"><table><thead><tr><th>Resident</th><th>Date</th><th>Amount</th><th>Status</th></tr></thead><tbody>
        @forelse ($recentPayments as $payment)<tr><td>{{ $payment->resident->full_name }}</td><td>{{ $payment->payment_date->format('M j, Y') }}</td><td>{{ number_format((float) $payment->amount, 2) }}</td><td>{{ ucfirst($payment->status) }}</td></tr>
        @empty<tr><td colspan="4" class="muted">No payments recorded.</td></tr>@endforelse
    </tbody></table></div></section>
    <section class="card"><h2>Open maintenance</h2><div class="table-wrap"><table><thead><tr><th>Issue</th><th>Room</th><th>Priority</th><th>Status</th></tr></thead><tbody>
        @forelse ($recentMaintenance as $item)<tr><td>{{ $item->title }}</td><td>{{ $item->room?->room_number ?? '—' }}</td><td>{{ ucfirst($item->priority) }}</td><td>{{ str_replace('_', ' ', ucfirst($item->status)) }}</td></tr>
        @empty<tr><td colspan="4" class="muted">No open maintenance issues.</td></tr>@endforelse
    </tbody></table></div></section>
</div>
@endsection
