@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h2><i class="bi bi-receipt"></i> Sale Details #{{ $sale->id }}</h2>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('sales.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Sales
        </a>
        <a href="{{ route('pos.receipt', $sale->id) }}" class="btn btn-primary">
            <i class="bi bi-printer"></i> Print Receipt
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <!-- Sale Items -->
        <div class="card mb-3">
            <div class="card-header bg-white">
                <h5 class="mb-0">Sale Items</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Category</th>
                                <th class="text-center">Quantity</th>
                                <th class="text-end">Unit Price</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sale->saleItems as $item)
                            <tr>
                                <td><strong>{{ $item->product->product_name }}</strong></td>
                                <td>
                                    <span class="badge bg-info">
                                        {{ $item->product->category->name }}
                                    </span>
                                </td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-end">{{ format_currency($item->unit_price) }}</td>
                                <td class="text-end"><strong>{{ format_currency($item->subtotal) }}</strong></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Sale Information -->
        <div class="card mb-3">
            <div class="card-header bg-white">
                <h5 class="mb-0">Sale Information</h5>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-6">Sale ID:</dt>
                    <dd class="col-sm-6">#{{ $sale->id }}</dd>

                    <dt class="col-sm-6">Date:</dt>
                    <dd class="col-sm-6">{{ $sale->sale_date->format('M d, Y') }}</dd>

                    <dt class="col-sm-6">Time:</dt>
                    <dd class="col-sm-6">{{ $sale->sale_date->format('h:i A') }}</dd>

                    <dt class="col-sm-6">Cashier:</dt>
                    <dd class="col-sm-6">{{ $sale->user->name }}</dd>

                    <dt class="col-sm-6">Total Items:</dt>
                    <dd class="col-sm-6">
                        <span class="badge bg-secondary">
                            {{ $sale->saleItems->sum('quantity') }}
                        </span>
                    </dd>
                </dl>
            </div>
        </div>

        <!-- Payment Summary -->
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Payment Summary</h5>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
    <dt class="col-sm-6">Subtotal:</dt>
    <dd class="col-sm-6 text-end">
        {{ format_currency($sale->total_amount) }}
    </dd>

    <dt class="col-sm-6">Total Amount:</dt>
    <dd class="col-sm-6 text-end">
        <strong>{{ format_currency($sale->total_amount) }}</strong>
    </dd>

    <dt class="col-sm-6">Amount Paid:</dt>
    <dd class="col-sm-6 text-end">
        {{ format_currency($sale->amount_paid) }}
    </dd>

    <dt class="col-sm-6 border-top pt-2">Change:</dt>
    <dd class="col-sm-6 text-end border-top pt-2">
        <strong class="text-success">
            {{ format_currency($sale->balance) }}
        </strong>
    </dd>
</dl>
            </div>
        </div>
    </div>
</div>
@endsection