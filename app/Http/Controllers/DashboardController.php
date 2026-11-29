<?php

namespace App\Http\Controllers;

use App\Models\Allocation;
use App\Models\Bed;
use App\Models\Expense;
use App\Models\Maintenance;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\Resident;
use App\Models\Room;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('dashboard.index', [
            'stats' => [
                'rooms' => Room::count(),
                'beds' => Bed::count(),
                'available_beds' => Bed::where('status', 'available')->count(),
                'residents' => Resident::where('status', 'active')->count(),
                'active_allocations' => Allocation::where('status', 'active')->count(),
                'pending_reservations' => Reservation::where('status', 'pending')->count(),
                'open_maintenance' => Maintenance::whereIn('status', ['open', 'in_progress'])->count(),
                'payments_this_month' => Payment::where('status', 'paid')->whereMonth('payment_date', now()->month)->whereYear('payment_date', now()->year)->sum('amount'),
                'expenses_this_month' => Expense::whereMonth('expense_date', now()->month)->whereYear('expense_date', now()->year)->sum('amount'),
            ],
            'recentPayments' => Payment::with('resident')->latest('payment_date')->limit(5)->get(),
            'recentMaintenance' => Maintenance::with('room')->whereIn('status', ['open', 'in_progress'])->latest()->limit(5)->get(),
        ]);
    }
}
