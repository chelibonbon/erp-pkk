@extends('layouts.app')

@section('title', 'Purchase Details')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Purchase Details</h1>
        <div class="space-x-2">
            @if($purchase->status === 'pending')
                <form action="{{ route('purchases.receive', $purchase) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700" onclick="return confirm('Mark this purchase as received?')">
                        <i class="fas fa-check mr-2"></i>Mark as Received
                    </button>
                </form>
            @endif
            <a href="{{ route('purchases.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
                Back to List
            </a>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <h3 class="text-lg font-medium mb-2">Purchase Information</h3>
                <div class="space-y-2">
                    <p><strong>Invoice Number:</strong> {{ $purchase->invoice_number }}</p>
                    <p><strong>Purchase Date:</strong> {{ $purchase->purchase_date->format('d M Y') }}</p>
                    <p><strong>Status:</strong> 
                        @if($purchase->status === 'pending')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                        @elseif($purchase->status === 'received')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Received</span>
                        @else
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Cancelled</span>
                        @endif
                    </p>
                    @if($purchase->notes)
                        <p><strong>Notes:</strong> {{ $purchase->notes }}</p>
                    @endif
                </div>
            </div>

            <div>
                <h3 class="text-lg font-medium mb-2">Supplier Information</h3>
                <div class="space-y-2">
                    <p><strong>Name:</strong> {{ $purchase->supplier->name }}</p>
                    <p><strong>Email:</strong> {{ $purchase->supplier->email ?? '-' }}</p>
                    <p><strong>Phone:</strong> {{ $purchase->supplier->phone }}</p>
                    @if($purchase->supplier->address)
                        <p><strong>Address:</strong> {{ $purchase->supplier->address }}</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="mb-6">
            <h3 class="text-lg font-medium mb-4">Products</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">SKU</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Unit Price</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($purchase->purchaseDetails as $detail)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $detail->product->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $detail->product->sku }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $detail->quantity }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">Rp {{ number_format($detail->unit_price, 2) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">Rp {{ number_format($detail->total_price, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="border-t pt-4">
            <div class="flex justify-end">
                <div class="text-right">
                    <div class="space-y-2">
                        <p><strong>Subtotal:</strong> Rp {{ number_format($purchase->total_amount, 2) }}</p>
                        <p><strong>Discount:</strong> Rp {{ number_format($purchase->discount, 2) }}</p>
                        <p><strong>Tax:</strong> Rp {{ number_format($purchase->tax, 2) }}</p>
                        <p class="text-lg font-bold"><strong>Grand Total:</strong> Rp {{ number_format($purchase->grand_total, 2) }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
