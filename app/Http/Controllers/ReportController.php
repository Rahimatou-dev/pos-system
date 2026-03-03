<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Display reports dashboard
     */
    public function index(Request $request)
    {
        // Get date range from request or default to current month
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));

        // Convert to Carbon instances
        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();

        // ===== SALES SUMMARY =====
        $totalSales = Sale::whereBetween('sale_date', [$start, $end])->count();
        $totalRevenue = Sale::whereBetween('sale_date', [$start, $end])->sum('total_amount');
        $averageSale = $totalSales > 0 ? $totalRevenue / $totalSales : 0;

        // ===== DAILY SALES (Last 7 days) =====
        $dailySales = Sale::whereBetween('sale_date', [$start, $end])
            ->select(
                DB::raw('DATE(sale_date) as date'),
                DB::raw('COUNT(*) as total_sales'),
                DB::raw('SUM(total_amount) as revenue')
            )
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        // ===== TOP SELLING PRODUCTS =====
        $topProducts = DB::table('sale_items')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->whereBetween('sales.sale_date', [$start, $end])
            ->select(
                'products.product_name',
                DB::raw('SUM(sale_items.quantity) as total_quantity'),
                DB::raw('SUM(sale_items.subtotal) as total_revenue')
            )
            ->groupBy('products.id', 'products.product_name')
            ->orderBy('total_quantity', 'desc')
            ->limit(10)
            ->get();

        // ===== CATEGORY SALES =====
        $categorySales = DB::table('sale_items')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->whereBetween('sales.sale_date', [$start, $end])
            ->select(
                'categories.name as category_name',
                DB::raw('SUM(sale_items.quantity) as total_quantity'),
                DB::raw('SUM(sale_items.subtotal) as total_revenue')
            )
            ->groupBy('categories.id', 'categories.name')
            ->orderBy('total_revenue', 'desc')
            ->get();

        // ===== LOW STOCK PRODUCTS =====
        $lowStockProducts = Product::where('quantity_in_stock', '<=', 10)
            ->where('quantity_in_stock', '>', 0)
            ->with('category')
            ->orderBy('quantity_in_stock', 'asc')
            ->get();

        // ===== OUT OF STOCK PRODUCTS =====
        $outOfStockProducts = Product::where('quantity_in_stock', '=', 0)
            ->with('category')
            ->get();

        // ===== CASHIER PERFORMANCE =====
        $cashierPerformance = DB::table('sales')
            ->join('users', 'sales.user_id', '=', 'users.id')
            ->whereBetween('sales.sale_date', [$start, $end])
            ->select(
                'users.name as cashier_name',
                DB::raw('COUNT(*) as total_sales'),
                DB::raw('SUM(sales.total_amount) as total_revenue')
            )
            ->groupBy('users.id', 'users.name')
            ->orderBy('total_revenue', 'desc')
            ->get();

        // ===== MONTHLY COMPARISON (Current vs Previous Month) =====
        $currentMonthRevenue = Sale::whereMonth('sale_date', Carbon::now()->month)
            ->whereYear('sale_date', Carbon::now()->year)
            ->sum('total_amount');

        $previousMonthRevenue = Sale::whereMonth('sale_date', Carbon::now()->subMonth()->month)
            ->whereYear('sale_date', Carbon::now()->subMonth()->year)
            ->sum('total_amount');

        $monthlyGrowth = $previousMonthRevenue > 0 
            ? (($currentMonthRevenue - $previousMonthRevenue) / $previousMonthRevenue) * 100 
            : 0;

        return view('reports.index', compact(
            'startDate',
            'endDate',
            'totalSales',
            'totalRevenue',
            'averageSale',
            'dailySales',
            'topProducts',
            'categorySales',
            'lowStockProducts',
            'outOfStockProducts',
            'cashierPerformance',
            'currentMonthRevenue',
            'previousMonthRevenue',
            'monthlyGrowth'
        ));
    }

    /**
     * Export sales report to CSV
     */
    public function exportSales(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));

        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();

        $sales = Sale::with(['user', 'saleItems.product'])
            ->whereBetween('sale_date', [$start, $end])
            ->orderBy('sale_date', 'desc')
            ->get();

        $filename = "sales_report_" . $startDate . "_to_" . $endDate . ".csv";

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function() use ($sales) {
            $file = fopen('php://output', 'w');
            
            // Header row
            fputcsv($file, ['Sale ID', 'Date', 'Time', 'Cashier', 'Items Count', 'Total Amount (FCFA)', 'Amount Paid (FCFA)', 'Change (FCFA)']);

            // Data rows
            foreach ($sales as $sale) {
                fputcsv($file, [
                    $sale->id,
                    $sale->sale_date->format('Y-m-d'),
                    $sale->sale_date->format('H:i:s'),
                    $sale->user->name,
                    $sale->saleItems->count(),
                    number_format($sale->total_amount, 0, '', ''),
                    number_format($sale->amount_paid, 0, '', ''),
                    number_format($sale->balance, 0, '', '')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export inventory report to CSV
     */
    public function exportInventory()
    {
        $products = Product::with('category')->orderBy('product_name')->get();

        $filename = "inventory_report_" . date('Y-m-d') . ".csv";

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function() use ($products) {
            $file = fopen('php://output', 'w');
            
            // Header row
            fputcsv($file, ['Product ID', 'Product Name', 'Category', 'Price (FCFA)', 'Stock Quantity', 'Status']);

            // Data rows
            foreach ($products as $product) {
                $status = $product->quantity_in_stock > 10 ? 'In Stock' : 
                         ($product->quantity_in_stock > 0 ? 'Low Stock' : 'Out of Stock');

                fputcsv($file, [
                    $product->id,
                    $product->product_name,
                    $product->category->name,
                    number_format($product->price, 0, '', ''),
                    $product->quantity_in_stock,
                    $status
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}