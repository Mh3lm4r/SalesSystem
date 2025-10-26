@extends('layouts.app')

@section('title', $customer->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-user me-2"></i>{{ $customer->name }}</h1>
    <div>
        <a href="{{ route('customers.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i>Back to Customers
        </a>
        <a href="{{ route('customers.edit', $customer) }}" class="btn btn-warning">
            <i class="fas fa-edit me-1"></i>Edit Customer
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Customer Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Contact Information</h6>
                        <p><strong>Name:</strong> {{ $customer->name }}</p>
                        <p><strong>Email:</strong> {{ $customer->email }}</p>
                        @if($customer->phone)
                            <p><strong>Phone:</strong> {{ $customer->phone }}</p>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <h6>Address</h6>
                        @if($customer->full_address)
                            <p>{{ $customer->full_address }}</p>
                        @else
                            <p class="text-muted">No address provided</p>
                        @endif
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-md-6">
                        <p><strong>Member Since:</strong> {{ $customer->created_at->format('M d, Y') }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Total Sales:</strong> 
                            <span class="badge bg-primary">{{ $customer->sales->count() }} sales</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        @if($customer->sales->count() > 0)
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Sales History</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Sale ID</th>
                                    <th>Date</th>
                                    <th>Total Amount</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($customer->sales as $sale)
                                    <tr>
                                        <td>#{{ $sale->id }}</td>
                                        <td>{{ $sale->sale_date->format('M d, Y') }}</td>
                                        <td>${{ number_format($sale->total_amount, 2) }}</td>
                                        <td>
                                            <span class="badge bg-{{ $sale->status === 'completed' ? 'success' : ($sale->status === 'pending' ? 'warning' : 'danger') }}">
                                                {{ ucfirst($sale->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('sales.show', $sale) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('customers.edit', $customer) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-1"></i>Edit Customer
                    </a>
                    <a href="{{ route('sales.create') }}?customer_id={{ $customer->id }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>Create Sale
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
