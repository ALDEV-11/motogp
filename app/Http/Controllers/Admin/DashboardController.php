<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Order;
use App\Models\Event;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalOrders = Order::count();
        $totalPaidOrders = Order::where('status', 'paid')->count();
        $totalRevenue = Order::where('status', 'paid')->sum('total_harga');
        $latestEvents = Event::latest()->take(5)->get();

        // Data for Pie Chart (Order Status)
        $orderStats = Order::selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->get();
        
        $chartLabels = $orderStats->pluck('status')->map(fn($s) => ucfirst($s));
        $chartData = $orderStats->pluck('count');

        return view('222.admin.dashboard', compact(
            'totalUsers', 
            'totalOrders', 
            'totalPaidOrders', 
            'totalRevenue', 
            'latestEvents',
            'chartLabels',
            'chartData'
        ));
    }
}
