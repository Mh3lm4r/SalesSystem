@extends('layouts.app')

@section('title', 'Edit Sale #' . $sale->id)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-edit me-2"></i>Edit Sale #{{ $sale->id }}</h1>
    <a href="{{ route('sales.show', $sale) }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Back to Sale
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Sale Details</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('sales.update', $sale) }}" method="POST" id="saleForm">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="customer_id" class="form-label">Customer *</label>
                                <select class="form-select" id="customer_id" name="customer_id" required>
                                    <option value="">Select a customer</option>
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}" {{ (old('customer_id', $sale->customer_id) == $customer->id) ? 'selected' : '' }}>
                                            {{ $customer->name }} ({{ $customer->email }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="sale_date" class="form-label">Sale Date *</label>
                                <input type="datetime-local" class="form-control" id="sale_date" name="sale_date" 
                                       value="{{ old('sale_date', $sale->sale_date->format('Y-m-d\TH:i')) }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tax_amount" class="form-label">Tax Amount</label>
                                <input type="number" class="form-control" id="tax_amount" name="tax_amount" 
                                       value="{{ old('tax_amount', $sale->tax_amount) }}" step="0.01" min="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="discount_amount" class="form-label">Discount Amount</label>
                                <input type="number" class="form-control" id="discount_amount" name="discount_amount" 
                                       value="{{ old('discount_amount', $sale->discount_amount) }}" step="0.01" min="0">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3">{{ old('notes', $sale->notes) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <h5>Sale Items</h5>
                        <div id="sale-items">
                            @foreach($sale->saleItems as $index => $item)
                                <div class="sale-item row mb-3">
                                    <div class="col-md-4">
                                        <label class="form-label">Product</label>
                                        <select class="form-select product-select" name="items[{{ $index }}][product_id]" required>
                                            <option value="">Select a product</option>
                                            @foreach($products as $product)
                                                <option value="{{ $product->id }}" 
                                                        data-price="{{ $product->price }}" 
                                                        data-stock="{{ $product->stock_quantity }}"
                                                        {{ (old('items.'.$index.'.product_id', $item->product_id) == $product->id) ? 'selected' : '' }}>
                                                    {{ $product->name }} - ${{ number_format($product->price, 2) }} (Stock: {{ $product->stock_quantity }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Quantity</label>
                                        <input type="number" class="form-control quantity-input" 
                                               name="items[{{ $index }}][quantity]" 
                                               value="{{ old('items.'.$index.'.quantity', $item->quantity) }}"
                                               min="1" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Unit Price</label>
                                        <input type="number" class="form-control unit-price" 
                                               value="{{ old('items.'.$index.'.unit_price', $item->unit_price) }}"
                                               step="0.01" readonly>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Total</label>
                                        <input type="number" class="form-control total-price" 
                                               value="{{ old('items.'.$index.'.total_price', $item->total_price) }}"
                                               step="0.01" readonly>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">&nbsp;</label>
                                        <button type="button" class="btn btn-danger btn-sm d-block remove-item">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <button type="button" class="btn btn-outline-primary" id="add-item">
                            <i class="fas fa-plus me-1"></i>Add Item
                        </button>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Update Sale
                        </button>
                    </div>
                </form>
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
                    <span id="subtotal">$0.00</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Tax:</span>
                    <span id="tax-display">$0.00</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Discount:</span>
                    <span id="discount-display">$0.00</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between fw-bold">
                    <span>Total:</span>
                    <span id="total-display">$0.00</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let itemIndex = {{ $sale->saleItems->count() - 1 }};
    
    // Add item functionality
    document.getElementById('add-item').addEventListener('click', function() {
        itemIndex++;
        const itemsContainer = document.getElementById('sale-items');
        const newItem = document.querySelector('.sale-item').cloneNode(true);
        
        // Update names and clear values
        newItem.querySelectorAll('select, input').forEach(input => {
            if (input.name) {
                input.name = input.name.replace(/\[\d+\]/, '[' + itemIndex + ']');
            }
            if (input.type !== 'hidden') {
                input.value = '';
            }
        });
        
        itemsContainer.appendChild(newItem);
        updateRemoveButtons();
    });
    
    // Remove item functionality
    function updateRemoveButtons() {
        document.querySelectorAll('.remove-item').forEach(btn => {
            btn.addEventListener('click', function() {
                if (document.querySelectorAll('.sale-item').length > 1) {
                    this.closest('.sale-item').remove();
                    updateTotals();
                }
            });
        });
    }
    
    // Product selection change
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('product-select')) {
            const option = e.target.selectedOptions[0];
            const unitPriceInput = e.target.closest('.sale-item').querySelector('.unit-price');
            const quantityInput = e.target.closest('.sale-item').querySelector('.quantity-input');
            
            if (option && option.dataset.price) {
                unitPriceInput.value = option.dataset.price;
                quantityInput.max = option.dataset.stock;
                updateItemTotal(e.target.closest('.sale-item'));
            }
        }
    });
    
    // Quantity change
    document.addEventListener('input', function(e) {
        if (e.target.classList.contains('quantity-input')) {
            updateItemTotal(e.target.closest('.sale-item'));
        }
    });
    
    // Tax and discount change
    document.getElementById('tax_amount').addEventListener('input', updateTotals);
    document.getElementById('discount_amount').addEventListener('input', updateTotals);
    
    function updateItemTotal(itemElement) {
        const quantity = parseFloat(itemElement.querySelector('.quantity-input').value) || 0;
        const unitPrice = parseFloat(itemElement.querySelector('.unit-price').value) || 0;
        const totalPrice = quantity * unitPrice;
        
        itemElement.querySelector('.total-price').value = totalPrice.toFixed(2);
        updateTotals();
    }
    
    function updateTotals() {
        let subtotal = 0;
        
        document.querySelectorAll('.total-price').forEach(input => {
            subtotal += parseFloat(input.value) || 0;
        });
        
        const tax = parseFloat(document.getElementById('tax_amount').value) || 0;
        const discount = parseFloat(document.getElementById('discount_amount').value) || 0;
        const total = subtotal + tax - discount;
        
        document.getElementById('subtotal').textContent = '$' + subtotal.toFixed(2);
        document.getElementById('tax-display').textContent = '$' + tax.toFixed(2);
        document.getElementById('discount-display').textContent = '$' + discount.toFixed(2);
        document.getElementById('total-display').textContent = '$' + total.toFixed(2);
    }
    
    // Initialize
    updateRemoveButtons();
    updateTotals();
    
    // Initialize existing items
    document.querySelectorAll('.sale-item').forEach(item => {
        updateItemTotal(item);
    });
});
</script>
@endsection
