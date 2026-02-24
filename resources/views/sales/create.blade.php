@extends('layouts.app')

@section('title', 'Create Sale')

@section('content')
<div class="max-w-4xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Create Sale</h1>
    
    <div class="bg-white shadow rounded-lg p-6">
        <form action="{{ route('sales.store') }}" method="POST" id="saleForm">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div>
                    <label for="customer_id" class="block text-sm font-medium text-gray-700 mb-2">Customer</label>
                    <select name="customer_id" id="customer_id" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Select Customer</option>
                        @foreach($customers as $id => $name)
                            <option value="{{ $id }}">{{ $name }}</option>
                        @endforeach
                    </select>
                    @error('customer_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="sale_date" class="block text-sm font-medium text-gray-700 mb-2">Sale Date</label>
                    <input type="date" name="sale_date" id="sale_date" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           value="{{ old('sale_date', now()->format('Y-m-d')) }}">
                    @error('sale_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mb-6">
                <h3 class="text-lg font-medium mb-4">Products</h3>
                <div id="productsContainer" class="space-y-4">
                    <div class="product-row grid grid-cols-12 gap-2 items-end">
                        <div class="col-span-5">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Product</label>
                            <select name="products[0][id]" class="product-select w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                <option value="">Select Product</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}" data-price="{{ $product->selling_price }}" data-stock="{{ $product->stock_quantity }}">{{ $product->name }} ({{ $product->sku }}) - Stock: {{ $product->stock_quantity }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                            <input type="number" name="products[0][quantity]" class="product-quantity w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" min="1" required>
                        </div>
                        <div class="col-span-3">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Unit Price</label>
                            <input type="number" name="products[0][unit_price]" class="product-price w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" step="0.01" min="0" required>
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Total</label>
                            <input type="text" class="product-total w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-50" readonly>
                        </div>
                    </div>
                </div>
                
                <button type="button" id="addProduct" class="mt-4 px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                    <i class="fas fa-plus mr-2"></i>Add Product
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div>
                    <label for="discount" class="block text-sm font-medium text-gray-700 mb-2">Discount</label>
                    <input type="number" name="discount" id="discount" step="0.01" min="0"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           value="{{ old('discount', 0) }}">
                </div>
                <div>
                    <label for="tax" class="block text-sm font-medium text-gray-700 mb-2">Tax</label>
                    <input type="number" name="tax" id="tax" step="0.01" min="0"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           value="{{ old('tax', 0) }}">
                </div>
                <div>
                    <label for="paid_amount" class="block text-sm font-medium text-gray-700 mb-2">Paid Amount</label>
                    <input type="number" name="paid_amount" id="paid_amount" step="0.01" min="0"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           value="{{ old('paid_amount', 0) }}">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Grand Total</label>
                    <input type="text" id="grandTotal" class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-50" readonly>
                </div>
            </div>

            <div class="mb-6">
                <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                <textarea name="notes" id="notes" rows="3"
                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('notes') }}</textarea>
            </div>

            <div class="flex justify-end space-x-3">
                <a href="{{ route('sales.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                    Cancel
                </a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    Create Sale
                </button>
            </div>
        </form>
    </div>
</div>

<script>
let productIndex = 1;

document.getElementById('addProduct').addEventListener('click', function() {
    const container = document.getElementById('productsContainer');
    const newRow = document.createElement('div');
    newRow.className = 'product-row grid grid-cols-12 gap-2 items-end';
    newRow.innerHTML = `
        <div class="col-span-5">
            <label class="block text-sm font-medium text-gray-700 mb-1">Product</label>
            <select name="products[${productIndex}][id]" class="product-select w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                <option value="">Select Product</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}" data-price="{{ $product->selling_price }}" data-stock="{{ $product->stock_quantity }}">{{ $product->name }} ({{ $product->sku }}) - Stock: {{ $product->stock_quantity }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
            <input type="number" name="products[${productIndex}][quantity]" class="product-quantity w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" min="1" required>
        </div>
        <div class="col-span-3">
            <label class="block text-sm font-medium text-gray-700 mb-1">Unit Price</label>
            <input type="number" name="products[${productIndex}][unit_price]" class="product-price w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" step="0.01" min="0" required>
        </div>
        <div class="col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Total</label>
            <input type="text" class="product-total w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-50" readonly>
        </div>
        <div class="col-span-1">
            <button type="button" class="remove-product px-2 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    `;
    container.appendChild(newRow);
    productIndex++;
    attachProductListeners();
});

function attachProductListeners() {
    document.querySelectorAll('.product-select').forEach(select => {
        select.removeEventListener('change', handleProductChange);
        select.addEventListener('change', handleProductChange);
    });
    
    document.querySelectorAll('.product-quantity, .product-price').forEach(input => {
        input.removeEventListener('input', calculateTotals);
        input.addEventListener('input', calculateTotals);
    });
    
    document.querySelectorAll('.remove-product').forEach(button => {
        button.addEventListener('click', function() {
            this.closest('.product-row').remove();
            calculateTotals();
        });
    });
}

function handleProductChange(e) {
    const price = e.target.options[e.target.selectedIndex].dataset.price;
    const stock = e.target.options[e.target.selectedIndex].dataset.stock;
    const priceInput = e.target.closest('.product-row').querySelector('.product-price');
    const quantityInput = e.target.closest('.product-row').querySelector('.product-quantity');
    
    if (price && priceInput) {
        priceInput.value = price;
    }
    if (stock && quantityInput) {
        quantityInput.max = stock;
    }
    calculateTotals();
}

function calculateTotals() {
    let totalAmount = 0;
    
    document.querySelectorAll('.product-row').forEach(row => {
        const quantity = parseFloat(row.querySelector('.product-quantity').value) || 0;
        const price = parseFloat(row.querySelector('.product-price').value) || 0;
        const total = quantity * price;
        row.querySelector('.product-total').value = total.toFixed(2);
        totalAmount += total;
    });
    
    const discount = parseFloat(document.getElementById('discount').value) || 0;
    const tax = parseFloat(document.getElementById('tax').value) || 0;
    const grandTotal = totalAmount - discount + tax;
    
    document.getElementById('grandTotal').value = grandTotal.toFixed(2);
}

document.getElementById('discount').addEventListener('input', calculateTotals);
document.getElementById('tax').addEventListener('input', calculateTotals);
document.getElementById('paid_amount').addEventListener('input', function() {
    const grandTotal = parseFloat(document.getElementById('grandTotal').value) || 0;
    const paidAmount = parseFloat(this.value) || 0;
    
    if (paidAmount > grandTotal) {
        this.value = grandTotal;
    }
});

attachProductListeners();
</script>
@endsection
