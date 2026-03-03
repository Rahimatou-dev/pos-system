@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <h2 class="mb-4"><i class="bi bi-speedometer2"></i> Dashboard</h2>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row g-3 mb-4">
    <!-- Total Products -->
    <div class="col-md-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-uppercase mb-0">Total Products</h6>
                        <h2 class="mb-0">{{ $totalProducts }}</h2>
                    </div>
                    <div class="fs-1">
                        <i class="bi bi-box-seam"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sales Today -->
    <div class="col-md-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-uppercase mb-0">Sales Today</h6>
                        <h2 class="mb-0">{{ $totalSalesToday }}</h2>
                    </div>
                    <div class="fs-1">
                        <i class="bi bi-cart-check"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

   <!-- Revenue Today Card -->
<div class="col-md-4">
    <div class="card text-white bg-info">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="card-title text-uppercase mb-0">Revenue Today</h6>
                    <h2 class="mb-0">{{ format_currency($totalRevenueToday) }}</h2>
                </div>
                <div class="fs-1">
                    <i class="bi bi-cash-stack"></i>
                </div>
            </div>
        </div>
    </div>
</div>
    
</div>

<!-- Recent Transactions -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-clock-history"></i> Recent Transactions</h5>
            </div>
            <div class="card-body">
                @if($recentTransactions->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Sale ID</th>
                                    <th>Date & Time</th>
                                    <th>Items</th>
                                    <th>Total Amount</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentTransactions as $sale)
                                <tr>
                                    <td>#{{ $sale->id }}</td>
                                    <td>{{ $sale->sale_date->format('M d, Y h:i A') }}</td>
                                    <td>{{ $sale->saleItems->count() }} item(s)</td>
                                    <td><strong>{{ format_currency($sale->total_amount) }}</strong></td>
                                    <td>
                                        <a href="{{ route('sales.show', $sale->id) }}" 
                                           class="btn btn-sm btn-primary">
                                            <i class="bi bi-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center mb-0">No transactions yet.</p>
                @endif

                <!-- Add this after the statistics cards -->
<div class="row mb-4">
    <div class="col-12">
        @if(auth()->user()->isAdmin())
        <div class="card bg-light">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-1"><i class="bi bi-graph-up"></i> Detailed Reports & Analytics</h5>
                        <p class="mb-0 text-muted">View comprehensive sales reports, inventory status, and performance metrics</p>
                    </div>
                    <a href="{{ route('reports.index') }}" class="btn btn-primary">
                        View Reports <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
            </div>
        </div>
    </div>
</div>
@endsection