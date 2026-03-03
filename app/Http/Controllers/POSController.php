<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class POSController extends Controller
{
    /**
     * Display the POS interface
     */
    public function index()
    {
        return view('pos.index');
    }

    /**
 * Search products for POS (AJAX + Barcode Support)
 */
public function searchProducts(Request $request)
{
    $search = trim($request->get('search', ''));

    if (!$search) {
        return response()->json([]);
    }

    $products = Product::with('category')
        ->where('quantity_in_stock', '>', 0)
        ->where(function ($query) use ($search) {
            $query->where('barcode', $search) // exact barcode match
                  ->orWhere('product_name', 'like', '%' . $search . '%');
        })
        ->limit(10)
        ->get();

    return response()->json($products);
}

    /**
     * Process checkout and create sale
     */
    public function checkout(Request $request)
    {
        $validated = $request->validate([
            'cart' => 'required|array|min:1',
            'cart.*.product_id' => 'required|exists:products,id',
            'cart.*.quantity' => 'required|integer|min:1',
            'cart.*.price' => 'required|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
            'amount_paid' => 'required|numeric|min:0'
        ]);

        // Validate amount paid
        if ($validated['amount_paid'] < $validated['total_amount']) {
            return response()->json([
                'success' => false,
                'message' => 'Amount paid is less than total amount!'
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Create sale record
            $sale = Sale::create([
                'user_id' => auth()->id(),
                'total_amount' => $validated['total_amount'],
                'amount_paid' => $validated['amount_paid'],
                'balance' => $validated['amount_paid'] - $validated['total_amount'],
                'sale_date' => now()
            ]);

            // Create sale items and reduce stock
            foreach ($validated['cart'] as $item) {
                $product = Product::findOrFail($item['product_id']);

                // Check stock availability
                if (!$product->isInStock($item['quantity'])) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => "Insufficient stock for {$product->product_name}!"
                    ], 422);
                }

                // Create sale item
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['price'],
                    'subtotal' => $item['price'] * $item['quantity']
                ]);

                // Reduce stock
                $product->reduceStock($item['quantity']);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Sale completed successfully!',
                'sale_id' => $sale->id
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Error processing sale: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display receipt
     */
    public function receipt($id)
    {
        $sale = Sale::with(['saleItems.product', 'user'])
            ->findOrFail($id);

        return view('pos.receipt', compact('sale'));
    }
}





