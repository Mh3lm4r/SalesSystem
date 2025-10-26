@extends('layouts.app')

@section('title', 'Sale #' . $sale->id)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-receipt me-2"></i>Sale #{{ $sale->id }}</h1>
    <div>
        <a href="{{ route('sales.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i>Back to Sales
        </a>
        @if($sale->status === 'pending')
            <a href="{{ route('sales.edit', $sale) }}" class="btn btn-warning">
                <i class="fas fa-edit me-1"></i>Edit Sale
            </a>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Sale Details</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Customer Information</h6>
                        <p><strong>Name:</strong> {{ $sale->customer->name }}</p>
                        <p><strong>Email:</strong> {{ $sale->customer->email }}</p>
                        @if($sale->customer->phone)
                            <p><strong>Phone:</strong> {{ $sale->customer->phone }}</p>
                        @endif
                        @if($sale->customer->full_address)
                            <p><strong>Address:</strong> {{ $sale->customer->full_address }}</p>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <h6>Sale Information</h6>
                        <p><strong>Date:</strong> {{ $sale->sale_date->format('M d, Y H:i') }}</p>
                        <p><strong>Status:</strong> 
                            <span class="badge bg-{{ $sale->status === 'completed' ? 'success' : ($sale->status === 'pending' ? 'warning' : 'danger') }}">
                                {{ ucfirst($sale->status) }}
                            </span>
                        </p>
                        <p><strong>Salesperson:</strong> {{ $sale->user->name }}</p>
                    </div>
                </div>
                
                @if($sale->notes)
                    <hr>
                    <h6>Notes</h6>
                    <p>{{ $sale->notes }}</p>
                @endif
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Sale Items</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>SKU</th>
                                <th>Quantity</th>
                                <th>Unit Price</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sale->saleItems as $item)
                                <tr>
                                    <td>{{ $item->product->name }}</td>
                                    <td>{{ $item->product->sku }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>${{ number_format($item->unit_price, 2) }}</td>
                                    <td>${{ number_format($item->total_price, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Sale Summary</h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal:</span>
                    <span>${{ number_format($sale->saleItems->sum('total_price'), 2) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Tax:</span>
                    <span>${{ number_format($sale->tax_amount, 2) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Discount:</span>
                    <span>${{ number_format($sale->discount_amount, 2) }}</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between fw-bold fs-5">
                    <span>Total:</span>
                    <span>${{ number_format($sale->total_amount, 2) }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
