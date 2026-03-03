@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body" id="receiptContent">
                <!-- Receipt Header -->
                <div class="text-center mb-4">
                    <h2><i class="bi bi-shop"></i> RAHIMA'S SHOP </h2>
                    <p class="mb-0">123 Shop Address, Douala</p>
                    <p class="mb-0">Tel: +237 670 83 70 09</p>
                    <p class="mb-0">Sales Receipt</p>
                    <hr>
                </div>

                <!-- Sale Information -->
                <div class="row mb-3">
                    <div class="col-6">
                        <strong>Receipt #:</strong> {{ $sale->id }}
                    </div>
                    <div class="col-6 text-end">
                        <strong>Date:</strong> {{ $sale->sale_date->format('d/m/Y') }}
                    </div>
                </div>
                <div class="row mb-4">
                    <div class="col-6">
                        <strong>Cashier:</strong> {{ $sale->user->name }}
                    </div>
                    <div class="col-6 text-end">
                        <strong>Time:</strong> {{ $sale->sale_date->format('H:i') }}
                    </div>
                </div>

                <!-- Items Table -->
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Price</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sale->saleItems as $item)
                        <tr>
                            <td>{{ $item->product->product_name }}</td>
                            <td class="text-center">{{ $item->quantity }}</td>
                            <td class="text-end">{{ format_currency($item->unit_price) }}</td>
                            <td class="text-end">{{ format_currency($item->subtotal) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- Totals -->
                <div class="row">
                    <div class="col-6 offset-6">
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Total Amount:</strong></td>
                                <td class="text-end">
                                    <strong>{{ format_currency($sale->total_amount) }}</strong>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Amount Paid:</strong></td>
                                <td class="text-end">{{ format_currency($sale->amount_paid) }}</td>
                            </tr>
                            <tr class="table-success">
                                <td><strong>Change:</strong></td>
                                <td class="text-end">
                                    <strong>{{ format_currency($sale->balance) }}</strong>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <hr>
                
                <!-- Footer -->
                <div class="text-center">
                    <p class="mb-0">Thank you for your purchase!</p>
                    <p class="mb-0">Please come again</p>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="card-footer bg-white">
                <div class="d-flex gap-2 justify-content-center">
                    <button onclick="window.print()" class="btn btn-primary">
                        <i class="bi bi-printer"></i> Print Receipt
                    </button>
                    <a href="{{ route('pos.index') }}" class="btn btn-success">
                        <i class="bi bi-cart-plus"></i> New Sale
                    </a>
                    <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-clock-history"></i> View Sales
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    @media print {
        .navbar, .card-footer, .btn { display: none !important; }
        .card { border: none !important; box-shadow: none !important; }
    }
</style>
@endpush