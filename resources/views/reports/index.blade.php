@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h2><i class="bi bi-graph-up"></i> Reports & Analytics</h2>
    </div>
    <div class="col-md-6 text-end">
        <div class="btn-group">
            <a href="{{ route('reports.export.sales', ['start_date' => $startDate, 'end_date' => $endDate]) }}" 
               class="btn btn-success">
                <i class="bi bi-file-earmark-excel"></i> Export Sales
            </a>
            <a href="{{ route('reports.export.inventory') }}" 
               class="btn btn-info">
                <i class="bi bi-file-earmark-spreadsheet"></i> Export Inventory
            </a>
        </div>
    </div>
</div>

<!-- Date Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('reports.index') }}" method="GET" class="row g-3">
            <div class="col-md-4">
                <label for="start_date" class="form-label">Start Date</label>
                <input type="date" 
                       class="form-control" 
                       id="start_date" 
                       name="start_date" 
                       value="{{ $startDate }}">
            </div>
            <div class="col-md-4">
                <label for="end_date" class="form-label">End Date</label>
                <input type="date" 
                       class="form-control" 
                       id="end_date" 
                       name="end_date" 
                       value="{{ $endDate }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">&nbsp;</label>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-funnel"></i> Apply Filter
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Summary Cards -->
<div class="row g-3 mb-4">
    <!-- Total Sales -->
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-uppercase mb-0">Total Sales</h6>
                        <h2 class="mb-0">{{ $totalSales }}</h2>
                        <small>Transactions</small>
                    </div>
                    <div class="fs-1">
                        <i class="bi bi-cart-check"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Revenue -->
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-uppercase mb-0">Total Revenue</h6>
                        <h2 class="mb-0">{{ format_currency($totalRevenue) }}</h2>
                        <small>{{ \Carbon\Carbon::parse($startDate)->format('M d') }} - {{ \Carbon\Carbon::parse($endDate)->format('M d') }}</small>
                    </div>
                    <div class="fs-1">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Average Sale -->
    <div class="col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-uppercase mb-0">Average Sale</h6>
                        <h2 class="mb-0">{{ format_currency($averageSale) }}</h2>
                        <small>Per Transaction</small>
                    </div>
                    <div class="fs-1">
                        <i class="bi bi-calculator"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Growth -->
    <div class="col-md-3">
        <div class="card text-white {{ $monthlyGrowth >= 0 ? 'bg-success' : 'bg-danger' }}">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-uppercase mb-0">Monthly Growth</h6>
                        <h2 class="mb-0">{{ number_format($monthlyGrowth, 1) }}%</h2>
                        <small>vs Last Month</small>
                    </div>
                    <div class="fs-1">
                        <i class="bi bi-graph-{{ $monthlyGrowth >= 0 ? 'up' : 'down' }}-arrow"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row mb-4">
    <!-- Daily Sales Chart -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-graph-up"></i> Daily Sales Trend</h5>
            </div>
            <div class="card-body">
                @if($dailySales->count() > 0)
                    <canvas id="dailySalesChart" height="250"></canvas>
                @else
                    <p class="text-muted text-center">No sales data available for selected period</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Category Sales Chart -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-pie-chart"></i> Sales by Category</h5>
            </div>
            <div class="card-body">
                @if($categorySales->count() > 0)
                    <canvas id="categorySalesChart" height="250"></canvas>
                @else
                    <p class="text-muted text-center">No category sales data available</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Top Products -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-trophy"></i> Top 10 Selling Products</h5>
            </div>
            <div class="card-body">
                @if($topProducts->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Rank</th>
                                    <th>Product Name</th>
                                    <th class="text-center">Quantity Sold</th>
                                    <th class="text-end">Revenue</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topProducts as $index => $product)
                                <tr>
                                    <td>
                                        @if($index == 0)
                                            <span class="badge bg-warning">🥇 #1</span>
                                        @elseif($index == 1)
                                            <span class="badge bg-secondary">🥈 #2</span>
                                        @elseif($index == 2)
                                            <span class="badge bg-danger">🥉 #3</span>
                                        @else
                                            <span class="badge bg-light text-dark">#{{ $index + 1 }}</span>
                                        @endif
                                    </td>
                                    <td><strong>{{ $product->product_name }}</strong></td>
                                    <td class="text-center">
                                        <span class="badge bg-primary">{{ $product->total_quantity }}</span>
                                    </td>
                                    <td class="text-end">
                                        <strong>{{ format_currency($product->total_revenue) }}</strong>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center">No product sales data available</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Cashier Performance -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-people"></i> Cashier Performance</h5>
            </div>
            <div class="card-body">
                @if($cashierPerformance->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Cashier</th>
                                    <th class="text-center">Sales</th>
                                    <th class="text-end">Revenue</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cashierPerformance as $cashier)
                                <tr>
                                    <td><strong>{{ $cashier->cashier_name }}</strong></td>
                                    <td class="text-center">
                                        <span class="badge bg-info">{{ $cashier->total_sales }}</span>
                                    </td>
                                    <td class="text-end">{{ format_currency($cashier->total_revenue) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center">No cashier performance data available</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Category Performance -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-tags"></i> Category Performance</h5>
            </div>
            <div class="card-body">
                @if($categorySales->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Category</th>
                                    <th class="text-center">Items Sold</th>
                                    <th class="text-end">Revenue</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($categorySales as $category)
                                <tr>
                                    <td><strong>{{ $category->category_name }}</strong></td>
                                    <td class="text-center">
                                        <span class="badge bg-secondary">{{ $category->total_quantity }}</span>
                                    </td>
                                    <td class="text-end">{{ format_currency($category->total_revenue) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center">No category sales data available</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Inventory Alerts -->
<div class="row">
    <!-- Low Stock -->
    <div class="col-md-6">
        <div class="card border-warning">
            <div class="card-header bg-warning text-white">
                <h5 class="mb-0"><i class="bi bi-exclamation-triangle"></i> Low Stock Alert</h5>
            </div>
            <div class="card-body">
                @if($lowStockProducts->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Category</th>
                                    <th class="text-center">Stock</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($lowStockProducts as $product)
                                <tr>
                                    <td><strong>{{ $product->product_name }}</strong></td>
                                    <td>{{ $product->category->name }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-warning">{{ $product->quantity_in_stock }}</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-success text-center mb-0">
                        <i class="bi bi-check-circle"></i> All products have sufficient stock
                    </p>
                @endif
            </div>
        </div>
    </div>

    <!-- Out of Stock -->
    <div class="col-md-6">
        <div class="card border-danger">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0"><i class="bi bi-x-circle"></i> Out of Stock</h5>
            </div>
            <div class="card-body">
                @if($outOfStockProducts->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Category</th>
                                    <th class="text-center">Stock</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($outOfStockProducts as $product)
                                <tr>
                                    <td><strong>{{ $product->product_name }}</strong></td>
                                    <td>{{ $product->category->name }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-danger">0</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-success text-center mb-0">
                        <i class="bi bi-check-circle"></i> No products out of stock
                    </p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
// Daily Sales Chart
@if($dailySales->count() > 0)
const dailySalesCtx = document.getElementById('dailySalesChart');
new Chart(dailySalesCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode($dailySales->pluck('date')->map(fn($date) => \Carbon\Carbon::parse($date)->format('M d'))) !!},
        datasets: [{
            label: 'Revenue (FCFA)',
            data: {!! json_encode($dailySales->pluck('revenue')) !!},
            borderColor: 'rgb(75, 192, 192)',
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            tension: 0.1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: true,
                position: 'top',
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return value.toLocaleString() + ' FCFA';
                    }
                }
            }
        }
    }
});
@endif

// Category Sales Chart
@if($categorySales->count() > 0)
const categorySalesCtx = document.getElementById('categorySalesChart');
new Chart(categorySalesCtx, {
    type: 'doughnut',
    data: {
        labels: {!! json_encode($categorySales->pluck('category_name')) !!},
        datasets: [{
            label: 'Revenue (FCFA)',
            data: {!! json_encode($categorySales->pluck('total_revenue')) !!},
            backgroundColor: [
                'rgba(255, 99, 132, 0.8)',
                'rgba(54, 162, 235, 0.8)',
                'rgba(255, 206, 86, 0.8)',
                'rgba(75, 192, 192, 0.8)',
                'rgba(153, 102, 255, 0.8)',
                'rgba(255, 159, 64, 0.8)'
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: true,
                position: 'right',
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return context.label + ': ' + context.parsed.toLocaleString() + ' FCFA';
                    }
                }
            }
        }
    }
});
@endif
</script>
@endpush