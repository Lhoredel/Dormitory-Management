@extends('layouts.app')

@section('content')
<div class="page-head"><div><h1>Financial reports</h1><div class="muted">Review payments and expenses for a date range.</div></div></div>
<section class="card" style="margin-bottom:18px">
    <form class="inline-form" method="get" action="{{ route('reports.index') }}">
        <div class="field"><label for="from">From</label><input id="from" type="date" name="from" value="{{ $from }}" required></div>
        <div class="field"><label for="to">To</label><input id="to" type="date" name="to" value="{{ $to }}" required></div>
        <button class="btn" type="submit">Apply range</button>
    </form>
</section>
<div class="stats">
    <div class="stat"><div class="stat-label">Payments received</div><div class="stat-value">{{ number_format((float) $paymentTotal, 2) }}</div></div>
    <div class="stat"><div class="stat-label">Expenses</div><div class="stat-value">{{ number_format((float) $expenseTotal, 2) }}</div></div>
    <div class="stat"><div class="stat-label">Net</div><div class="stat-value">{{ number_format((float) $paymentTotal - (float) $expenseTotal, 2) }}</div></div>
</div>
<div class="two-col">
    <section class="card"><h2>Payments</h2><div class="table-wrap"><table><thead><tr><th>Date</th><th>Resident</th><th>Amount</th><th>Status</th></tr></thead><tbody>
        @forelse ($payments as $payment)<tr><td>{{ $payment->payment_date->format('Y-m-d') }}</td><td>{{ $payment->resident->full_name }}</td><td>{{ number_format((float) $payment->amount, 2) }}</td><td>{{ ucfirst($payment->status) }}</td></tr>
        @empty<tr><td colspan="4" class="muted">No payments for this range.</td></tr>@endforelse
    </tbody></table></div></section>
    <section class="card"><h2>Expenses</h2><div class="table-wrap"><table><thead><tr><th>Date</th><th>Category</th><th>Description</th><th>Amount</th></tr></thead><tbody>
        @forelse ($expenses as $expense)<tr><td>{{ $expense->expense_date->format('Y-m-d') }}</td><td>{{ $expense->category }}</td><td>{{ $expense->description }}</td><td>{{ number_format((float) $expense->amount, 2) }}</td></tr>
        @empty<tr><td colspan="4" class="muted">No expenses for this range.</td></tr>@endforelse
    </tbody></table></div></section>
</div>
@endsection
