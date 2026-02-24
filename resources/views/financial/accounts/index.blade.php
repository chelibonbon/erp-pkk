@extends('layouts.app')

@section('title', 'Financial Accounts')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Financial Accounts</h1>
        <a href="{{ route('financial.accounts.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            <i class="fas fa-plus mr-2"></i>Add Account
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        @foreach($accounts as $account)
            <div class="bg-white shadow rounded-lg p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">{{ $account->name }}</h3>
                        <p class="text-sm text-gray-500">{{ $account->type }}</p>
                    </div>
                    @if($account->is_active)
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                    @else
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Inactive</span>
                    @endif
                </div>
                
                <div class="mb-4">
                    <p class="text-2xl font-bold text-gray-900">{{ $account->formatted_balance }}</p>
                    <p class="text-sm text-gray-600">{{ $account->account_number }}</p>
                    @if($account->bank_name)
                        <p class="text-sm text-gray-600">{{ $account->bank_name }}</p>
                    @endif
                </div>
                
                <div class="flex space-x-2">
                    <a href="{{ route('financial.accounts.show', $account) }}" class="flex-1 text-center bg-blue-600 text-white px-3 py-2 rounded hover:bg-blue-700 text-sm">
                        View
                    </a>
                    <a href="{{ route('financial.accounts.edit', $account) }}" class="flex-1 text-center bg-gray-600 text-white px-3 py-2 rounded hover:bg-gray-700 text-sm">
                        Edit
                    </a>
                </div>
            </div>
        @endforeach
    </div>
    
    <div class="bg-white shadow rounded-lg">
        <div class="p-6">
            <h3 class="text-lg font-semibold mb-4">Recent Transactions</h3>
            <div class="space-y-2">
                @foreach($accounts as $account)
                    @if($account->transactions->count() > 0)
                        @foreach($account->transactions->take(3) as $transaction)
                            <div class="flex justify-between items-center py-2 border-b">
                                <div>
                                    <p class="font-medium">{{ $transaction->description }}</p>
                                    <p class="text-sm text-gray-600">{{ $transaction->transaction_date->format('d M Y') }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold {{ $transaction->type === 'expense' ? 'text-red-600' : 'text-green-600' }}">
                                        {{ $transaction->formatted_amount }}
                                    </p>
                                    <p class="text-sm text-gray-600">{{ $transaction->category }}</p>
                                </div>
                            </div>
                        @endforeach
                    @endif
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
