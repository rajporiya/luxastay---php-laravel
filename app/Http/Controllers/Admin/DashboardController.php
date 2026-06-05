<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use App\Models\Review;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    public function index()
    {
        $totalRooms = Room::count();
        $availableRooms = Room::where('status', 'available')->count();
        $bookedRooms = Booking::where('status', 'confirmed')
            ->where('check_in_date', '<=', now())
            ->where('check_out_date', '>=', now())
            ->distinct('room_id')
            ->count('room_id');

        $totalUsers = User::where('role', '!=', 'admin')->count();
        $totalBookings = Booking::count();
        $totalRevenue = Payment::where('status', 'completed')->sum('amount');

        $todayBookings = Booking::whereDate('created_at', today())->count();
        $todayCheckIns = Booking::whereDate('check_in_date', today())->where('status', 'confirmed')->count();
        $todayCheckOuts = Booking::whereDate('check_out_date', today())->count();

        // Revenue data for chart
        $revenueData = Payment::where('status', 'completed')
            ->whereDate('payment_date', '>=', now()->subDays(30))
            ->selectRaw('DATE(payment_date) as date, SUM(amount) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Occupancy data
        $occupancyData = $this->getOccupancyData();

        return view('admin.dashboard.index', compact(
            'totalRooms',
            'availableRooms',
            'bookedRooms',
            'totalUsers',
            'totalBookings',
            'totalRevenue',
            'todayBookings',
            'todayCheckIns',
            'todayCheckOuts',
            'revenueData',
            'occupancyData'
        ));
    }

    private function getOccupancyData()
    {
        return Booking::where('status', '!=', 'cancelled')
            ->selectRaw('DATE(check_in_date) as date, COUNT(DISTINCT room_id) as occupied_rooms')
            ->whereDate('check_in_date', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }
}
