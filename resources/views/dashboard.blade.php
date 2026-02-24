@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Dashboard</h1>
        <p class="text-gray-600">Welcome back, {{ auth()->user()->name }}! Here's your business overview.</p>
    </div>
    
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="glass-effect rounded-xl p-6 card-shadow hover:shadow-lg transition-shadow">
            <div class="flex items-center">
                <div class="p-3 bg-blue-500 rounded-xl">
                    <i class="fas fa-box text-white text-lg"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600 font-medium">Total Products</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalProducts }}</p>
                </div>
            </div>
        </div>
        
        <div class="glass-effect rounded-xl p-6 card-shadow hover:shadow-lg transition-shadow">
            <div class="flex items-center">
                <div class="p-3 bg-green-500 rounded-xl">
                    <i class="fas fa-users text-white text-lg"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600 font-medium">Customers</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalCustomers }}</p>
                </div>
            </div>
        </div>
        
        <div class="glass-effect rounded-xl p-6 card-shadow hover:shadow-lg transition-shadow">
            <div class="flex items-center">
                <div class="p-3 bg-purple-500 rounded-xl">
                    <i class="fas fa-truck text-white text-lg"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600 font-medium">Suppliers</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalSuppliers }}</p>
                </div>
            </div>
        </div>
        
        <div class="glass-effect rounded-xl p-6 card-shadow hover:shadow-lg transition-shadow">
            <div class="flex items-center">
                <div class="p-3 bg-orange-500 rounded-xl">
                    <i class="fas fa-shopping-cart text-white text-lg"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Customers</p>
                    <p class="text-2xl font-bold">{{ $totalCustomers }}</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Activities -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="glass-effect rounded-xl p-6 card-shadow">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Recent Sales</h2>
            <div class="space-y-3">
                @if($recentSales->count() > 0)
                    @foreach($recentSales as $sale)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div>
                                <p class="font-medium text-gray-900">{{ $sale->invoice_number }}</p>
                                <p class="text-sm text-gray-600">{{ $sale->customer->name ?? 'N/A' }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold text-gray-900">Rp {{ number_format($sale->grand_total, 0, ',', '.') }}</p>
                                <p class="text-xs text-gray-500">{{ $sale->created_at->format('d M Y') }}</p>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-gray-500 text-center py-8">No recent sales found</p>
                @endif
            </div>
        </div>
        
        <div class="glass-effect rounded-xl p-6 card-shadow">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Recent Purchases</h2>
            <div class="space-y-3">
                @if($recentPurchases->count() > 0)
                    @foreach($recentPurchases as $purchase)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div>
                                <p class="font-medium text-gray-900">{{ $purchase->invoice_number }}</p>
                                <p class="text-sm text-gray-600">{{ $purchase->supplier->name ?? 'N/A' }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold text-gray-900">Rp {{ number_format($purchase->grand_total, 0, ',', '.') }}</p>
                                <p class="text-xs text-gray-500">{{ $purchase->created_at->format('d M Y') }}</p>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-gray-500 text-center py-8">No recent purchases found</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
