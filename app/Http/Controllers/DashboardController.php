<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Get today's date range
        $today = Carbon::today();
        
        // Dashboard statistics
        $totalProducts = Product::count();
        $totalSalesToday = Sale::whereDate('sale_date', $today)->count();
        $totalRevenueToday = Sale::whereDate('sale_date', $today)->sum('total_amount');
        
        // Recent transactions (latest 10)
        $recentTransactions = Sale::with('saleItems.product')
            ->latest('sale_date')
            ->take(10)
            ->get();
        
        return view('dashboard', compact(
            'totalProducts',
            'totalSalesToday',
            'totalRevenueToday',
            'recentTransactions'
        ));
    }
}