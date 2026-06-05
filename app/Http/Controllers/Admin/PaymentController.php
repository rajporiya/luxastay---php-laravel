<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Booking;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PaymentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    public function index()
    {
        $payments = Payment::with(['user', 'booking'])->latest()->paginate(15);
        return view('admin.payments.index', compact('payments'));
    }

    public function reports()
    {
        $totalRevenue = Payment::where('status', 'completed')->sum('amount');
        
        $dailyRevenue = Payment::where('status', 'completed')
            ->whereDate('payment_date', '>=', now()->subDays(30))
            ->selectRaw('DATE(payment_date) as date, SUM(amount) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $monthlyRevenue = Payment::where('status', 'completed')
            ->whereDate('payment_date', '>=', now()->subMonths(12))
            ->selectRaw('DATE_FORMAT(payment_date, "%Y-%m") as month, SUM(amount) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $paymentMethodStats = Payment::where('status', 'completed')
            ->selectRaw('payment_method, COUNT(*) as count, SUM(amount) as total')
            ->groupBy('payment_method')
            ->get();

        return view('admin.reports.revenue', compact('totalRevenue', 'dailyRevenue', 'monthlyRevenue', 'paymentMethodStats'));
    }

    public function bookingReports()
    {
        $totalBookings = Booking::count();
        $confirmedBookings = Booking::where('status', 'confirmed')->count();
        $completedBookings = Booking::where('status', 'checked_out')->count();
        $cancelledBookings = Booking::where('status', 'cancelled')->count();

        $bookingsByMonth = Booking::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as count')
            ->whereDate('created_at', '>=', now()->subMonths(12))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('admin.reports.bookings', compact('totalBookings', 'confirmedBookings', 'completedBookings', 'cancelledBookings', 'bookingsByMonth'));
    }

    public function occupancyReports()
    {
        $occupancyData = Booking::where('status', '!=', 'cancelled')
            ->selectRaw('DATE(check_in_date) as date, COUNT(DISTINCT room_id) as occupied_rooms')
            ->whereDate('check_in_date', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('admin.reports.occupancy', compact('occupancyData'));
    }
}
