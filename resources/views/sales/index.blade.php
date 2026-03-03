@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h2><i class="bi bi-clock-history"></i> Sales History</h2>
    </div>
</div>

<!-- Date Filter -->
<div class="row mb-3">
    <div class="col-md-4">
        <form action="{{ route('sales.index') }}" method="GET">
            <div class="input-group">
                <input type="date" 
                       name="date" 
                       class="form-control" 
                       value="{{ request('date') }}">
                <button class="btn btn-outline-secondary" type="submit">
                    <i class="bi bi-filter"></i> Filter
                </button>
                @if(request('date'))
                    <a href="{{ route('sales.index') }}" class="btn btn-outline-danger">
                        <i class="bi bi-x"></i> Clear
                    </a>
                @endif
            </div>
        </form>
    </div>

    @if($dailyTotal !== null)
    <div class="col-md-8 text-end">
        <div class="alert alert-info mb-0">
            <strong>Total Sales for {{ request('date') }}:</strong> 
            {{ format_currency($dailyTotal) }}
        </div>
    </div>
@endif

</div>

<div class="card">
    <div class="card-body">
        @if($sales->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Sale ID</th>
                            <th>Date & Time</th>
                            <th>Cashier</th>
                            <th>Items</th>
                            <th>Total Amount</th>
                            <th>Amount Paid</th>
                            <th>Change</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sales as $sale)

                        <tr>
                            <td><strong>#{{ $sale->id }}</strong></td>
                            <td>{{ $sale->sale_date->format('M d, Y h:i A') }}</td>
                            <td>{{ $sale->user->name }}</td>
                            <td>
                                <span class="badge bg-secondary">
                                    {{ $sale->saleItems->count() }} item(s)
                                </span>
                            </td>
                            <td><strong>{{ format_currency($sale->total_amount, 2) }}</strong></td>
                            <td>{{ format_currency($sale->amount_paid, 2) }}</td>
                            <td>{{ format_currency($sale->balance, 2) }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('sales.show', $sale->id) }}" 
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                    <a href="{{ route('pos.receipt', $sale->id) }}" 
                                       class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-receipt"></i> Receipt
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                    <tfoot>
    <tr class="table-light">
        <td colspan="4" class="text-end"><strong>Total Revenue:</strong></td>
        <td><strong>{{ format_currency($sales->sum('total_amount')) }}</strong></td>
        <td colspan="3"></td>
    </tr>
</tfoot>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-3">
                {{ $sales->appends(request()->query())->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-cart-x" style="font-size: 3rem; color: #ccc;"></i>
                <p class="text-muted mt-3">
                    @if(request('date'))
                        No sales found for {{ request('date') }}.
                    @else
                        No sales recorded yet.
                    @endif
                </p>
            </div>
        @endif
    </div>
</div>
@endsection