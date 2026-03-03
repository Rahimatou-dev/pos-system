<?php
namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SaleController extends Controller
{
    /**
     * Display sales history
     */
    public function index(Request $request)
    {
        $query = Sale::with(['user', 'saleItems']);

        // Date filter
        if ($request->has('date') && $request->date != '') {
            $date = Carbon::parse($request->date);
            $query->whereDate('sale_date', $date);
        }

        // Get sales with pagination
        $sales = $query->latest('sale_date')->paginate(20);

        // Calculate daily total if date filter is applied
        $dailyTotal = null;
        if ($request->has('date') && $request->date != '') {
            $dailyTotal = Sale::whereDate('sale_date', $date)->sum('total_amount');
        }

        return view('sales.index', compact('sales', 'dailyTotal'));
    }

    /**
     * Show sale details
     */
    public function show($id)
    {
        $sale = Sale::with(['saleItems.product', 'user'])
            ->findOrFail($id);

        return view('sales.show', compact('sale'));
    }
}