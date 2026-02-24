<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ERP System') - ERP usaha panpancorner</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .bg-pattern {
            background-image: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(147, 51, 234, 0.1) 100%),
                              url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%239C92AC" fill-opacity="0.1"%3E%3Cpath d="M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');
            background-size: auto, 60px 60px;
            background-position: center, 0 0;
            background-repeat: repeat, repeat;
        }
        
        .sidebar-gradient {
            background: linear-gradient(180deg, #1f2937 0%, #111827 100%);
        }
        
        .menu-item {
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }
        
        .menu-item:hover {
            border-left-color: #3b82f6;
            transform: translateX(2px);
        }
        
        .menu-item.active {
            border-left-color: #3b82f6;
            background: rgba(59, 130, 246, 0.1);
        }
        
        .card-shadow {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body class="bg-pattern min-h-screen">
    @auth
        <div class="flex min-h-screen">
            <!-- Sidebar -->
            <aside class="w-64 sidebar-gradient text-white flex flex-col shadow-2xl">
                <div class="p-6 border-b border-gray-700">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-chart-line text-white"></i>
                        </div>
                        <h1 class="text-xl font-bold">Usaha ERP</h1>
                    </div>
                </div>
                
                <!-- Navigation Menu - Scrollable -->
                <nav class="flex-1 overflow-y-auto mt-4 px-3">
                    <a href="{{ route('dashboard') }}" class="menu-item block px-4 py-3 rounded-lg mb-1 {{ request()->routeIs('dashboard') ? 'active' : 'hover:bg-gray-700' }}">
                        <i class="fas fa-tachometer-alt mr-3 w-5"></i> 
                        <span class="font-medium">Dashboard</span>
                    </a>
                    
                    <div class="px-4 py-2 text-gray-400 text-xs font-semibold uppercase tracking-wider mt-4 mb-2">Master Data</div>
                    @if(auth()->user()->hasPermission('categories'))
                        <a href="{{ route('categories.index') }}" class="menu-item block px-4 py-3 rounded-lg mb-1 {{ request()->routeIs('categories.*') ? 'active' : 'hover:bg-gray-700' }}">
                            <i class="fas fa-tags mr-3 w-5"></i> 
                            <span class="font-medium">Categories</span>
                        </a>
                    @endif
                    @if(auth()->user()->hasPermission('products'))
                        <a href="{{ route('products.index') }}" class="menu-item block px-4 py-3 rounded-lg mb-1 {{ request()->routeIs('products.*') ? 'active' : 'hover:bg-gray-700' }}">
                            <i class="fas fa-box mr-3 w-5"></i> 
                            <span class="font-medium">Products</span>
                        </a>
                    @endif
                    
                    @if(auth()->user()->hasPermission('customers'))
                        <a href="{{ route('customers.index') }}" class="menu-item block px-4 py-3 rounded-lg mb-1 {{ request()->routeIs('customers.*') ? 'active' : 'hover:bg-gray-700' }}">
                            <i class="fas fa-users mr-3 w-5"></i> 
                            <span class="font-medium">Customers</span>
                        </a>
                    @endif
                    
                    @if(auth()->user()->hasPermission('inventory-movements'))
                        <a href="{{ route('inventory-movements.index') }}" class="menu-item block px-4 py-3 rounded-lg mb-1 {{ request()->routeIs('inventory-movements.*') ? 'active' : 'hover:bg-gray-700' }}">
                            <i class="fas fa-exchange-alt mr-3 w-5"></i> 
                            <span class="font-medium">Inventory Movements</span>
                        </a>
                    @endif
                    @if(auth()->user()->hasPermission('suppliers'))
                        <a href="{{ route('suppliers.index') }}" class="menu-item block px-4 py-3 rounded-lg mb-1 {{ request()->routeIs('suppliers.*') ? 'active' : 'hover:bg-gray-700' }}">
                            <i class="fas fa-truck mr-3 w-5"></i> 
                            <span class="font-medium">Suppliers</span>
                        </a>
                    @endif
                    
                    <div class="px-4 py-2 text-gray-400 text-xs font-semibold uppercase tracking-wider mt-4 mb-2">Transactions</div>
                    @if(auth()->user()->hasPermission('purchases'))
                        <a href="{{ route('purchases.index') }}" class="menu-item block px-4 py-3 rounded-lg mb-1 {{ request()->routeIs('purchases.*') ? 'active' : 'hover:bg-gray-700' }}">
                            <i class="fas fa-shopping-cart mr-3 w-5"></i> 
                            <span class="font-medium">Purchases</span>
                        </a>
                    @endif
                    
                    @if(auth()->user()->hasPermission('sales'))
                        <a href="{{ route('sales.index') }}" class="menu-item block px-4 py-3 rounded-lg mb-1 {{ request()->routeIs('sales.*') ? 'active' : 'hover:bg-gray-700' }}">
                            <i class="fas fa-cash-register mr-3 w-5"></i> 
                            <span class="font-medium">Sales</span>
                        </a>
                    @endif
                    
                    
                    <div class="px-4 py-2 text-gray-400 text-xs font-semibold uppercase tracking-wider mt-4 mb-2">Financial</div>
                    @if(auth()->user()->hasPermission('financial-reports'))
                        <a href="{{ route('financial-reports.index') }}" class="menu-item block px-4 py-3 rounded-lg mb-1 {{ request()->routeIs('financial-reports.*') ? 'active' : 'hover:bg-gray-700' }}">
                            <i class="fas fa-chart-line mr-3 w-5"></i> 
                            <span class="font-medium">Financial Reports</span>
                        </a>
                    @endif
                    
                    @if(auth()->user()->hasPermission('payroll'))
                        <a href="{{ route('payroll.index') }}" class="menu-item block px-4 py-3 rounded-lg mb-1 {{ request()->routeIs('payroll.*') ? 'active' : 'hover:bg-gray-700' }}">
                            <i class="fas fa-money-check-alt mr-3 w-5"></i> 
                            <span class="font-medium">Payroll Management</span>
                        </a>
                    @endif
                    
                    @if(auth()->user()->hasPermission('users'))
                        <div class="px-4 py-2 text-gray-400 text-xs font-semibold uppercase tracking-wider mt-4 mb-2">User Management</div>
                        <a href="{{ route('users.index') }}" class="menu-item block px-4 py-3 rounded-lg mb-1 {{ request()->routeIs('users.*') ? 'active' : 'hover:bg-gray-700' }}">
                            <i class="fas fa-user-cog mr-3 w-5"></i> 
                            <span class="font-medium">User Management</span>
                        </a>
                    @endif
                    
                    <div class="px-4 py-2 text-gray-400 text-xs font-semibold uppercase tracking-wider mt-4 mb-2">System</div>
                    @if(auth()->user()->hasPermission('activity-logs'))
                        <a href="{{ route('activity-logs.index') }}" class="menu-item block px-4 py-3 rounded-lg mb-1 {{ request()->routeIs('activity-logs.*') ? 'active' : 'hover:bg-gray-700' }}">
                            <i class="fas fa-history mr-3 w-5"></i> 
                            <span class="font-medium">Activity Logs</span>
                        </a>
                    @endif
                    @if(auth()->user()->role === 'superadmin')
                        <a href="{{ route('permissions.index') }}" class="menu-item block px-4 py-3 rounded-lg mb-1 {{ request()->routeIs('permissions.*') ? 'active' : 'hover:bg-gray-700' }}">
                            <i class="fas fa-shield-alt mr-3 w-5"></i> 
                            <span class="font-medium">Permission Management</span>
                        </a>
                    @endif
                </nav>
                
                <!-- User Menu - Fixed at Bottom -->
                <div class="p-4 border-t border-gray-700">
                    <div class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-700 transition-colors">
                        <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-white text-sm"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-gray-400">{{ ucfirst(Auth::user()->role) }}</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-gray-400 hover:text-white transition-colors">
                                <i class="fas fa-sign-out-alt"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </aside>

            <!-- Main Content -->
            <main class="flex-1 p-6">
                @if(session('success'))
                    <div class="glass-effect rounded-lg p-4 mb-6 border border-green-200">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                            <span class="text-green-700 font-medium">{{ session('success') }}</span>
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="glass-effect rounded-lg p-4 mb-6 border border-red-200">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle text-red-500 mr-3"></i>
                            <span class="text-red-700 font-medium">{{ session('error') }}</span>
                        </div>
                    </div>
                @endif

                @if($errors->any())
                    <div class="glass-effect rounded-lg p-4 mb-6 border border-red-200">
                        <div class="flex items-start">
                            <i class="fas fa-exclamation-triangle text-red-500 mr-3 mt-1"></i>
                            <div>
                                <p class="text-red-700 font-medium mb-2">Please fix the following errors:</p>
                                <ul class="list-disc list-inside text-red-600 text-sm">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    @else
        @yield('content')
    @endauth
</body>
</html>
