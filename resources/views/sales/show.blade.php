@extends('layouts.app')

@section('title', 'Sale Details')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Sale Details</h1>
        <a href="{{ route('sales.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
            Back to List
        </a>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <h3 class="text-lg font-medium mb-2">Sale Information</h3>
                <div class="space-y-2">
                    <p><strong>Invoice Number:</strong> {{ $sale->invoice_number }}</p>
                    <p><strong>Sale Date:</strong> {{ $sale->sale_date->format('d M Y') }}</p>
                    <p><strong>Status:</strong> 
                        @if($sale->status === 'pending')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                        @elseif($sale->status === 'completed')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Completed</span>
                        @else
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Cancelled</span>
                        @endif
                    </p>
                    <p><strong>Payment Status:</strong> 
                        @if($sale->payment_status === 'pending')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                        @elseif($sale->payment_status === 'partial')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">Partial</span>
                        @else
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Paid</span>
                        @endif
                    </p>
                    @if($sale->notes)
                        <p><strong>Notes:</strong> {{ $sale->notes }}</p>
                    @endif
                </div>
            </div>

            <div>
                <h3 class="text-lg font-medium mb-2">Customer Information</h3>
                <div class="space-y-2">
                    <p><strong>Name:</strong> {{ $sale->customer->name }}</p>
                    <p><strong>Email:</strong> {{ $sale->customer->email ?? '-' }}</p>
                    <p><strong>Phone:</strong> {{ $sale->customer->phone }}</p>
                    <p><strong>Credit Limit:</strong> Rp {{ number_format($sale->customer->credit_limit, 2) }}</p>
                    @if($sale->customer->address)
                        <p><strong>Address:</strong> {{ $sale->customer->address }}</p>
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
                        @foreach($sale->saleDetails as $detail)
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
                        <p><strong>Subtotal:</strong> Rp {{ number_format($sale->total_amount, 2) }}</p>
                        <p><strong>Discount:</strong> Rp {{ number_format($sale->discount, 2) }}</p>
                        <p><strong>Tax:</strong> Rp {{ number_format($sale->tax, 2) }}</p>
                        <p><strong>Paid Amount:</strong> Rp {{ number_format($sale->paid_amount, 2) }}</p>
                        <p><strong>Remaining:</strong> Rp {{ number_format($sale->remaining_amount, 2) }}</p>
                        <p class="text-lg font-bold"><strong>Grand Total:</strong> Rp {{ number_format($sale->grand_total, 2) }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
