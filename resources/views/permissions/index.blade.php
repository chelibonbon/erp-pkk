@extends('layouts.app')

@section('title', 'Permission Management')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Permission Management</h1>
        <p class="text-gray-600 mt-2">Manage role-based access control for system menus</p>
    </div>

    <!-- Role Selection -->
    <div class="bg-white shadow rounded-lg p-6 mb-6">
        <div class="flex space-x-4 mb-6">
            @foreach($roles as $role)
                <button onclick="showRolePermissions('{{ $role }}')" 
                        class="px-4 py-2 rounded-md font-medium transition-colors
                               @if(request('role') == $role) 
                                   bg-blue-600 text-white 
                               @else 
                                   bg-gray-200 text-gray-700 hover:bg-gray-300 
                               @endif">
                    {{ ucfirst($role) }}
                </button>
            @endforeach
        </div>

        @if(request('role'))
            @php
                // Get current permissions for this role
                $currentRole = request('role');
                $sampleUser = \App\Models\User::where('role', $currentRole)->first();
                $currentPermissions = $sampleUser ? $sampleUser->permissions : [];
            @endphp
            
            <form method="POST" action="{{ route('permissions.update') }}">
                @csrf
                <input type="hidden" name="role" value="{{ request('role') }}">
                
                <div class="mb-4">
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                        <i class="fas fa-save mr-2"></i>Save Menu Permissions
                    </button>
                </div>

                <!-- Menu Permissions Grid -->
                <div class="space-y-6">
                    <div class="border border-gray-200 rounded-lg p-4">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Menu Access Permissions</h3>
                        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                            @foreach($menuPermissions as $permission => $label)
                                <label class="flex items-center space-x-2 cursor-pointer hover:bg-gray-50 p-3 rounded border border-gray-200">
                                    <input type="checkbox" 
                                           name="permissions[]" 
                                           value="{{ $permission }}"
                                           class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 h-4 w-4"
                                           @if(in_array($permission, $currentPermissions))
                                               checked
                                           @endif>
                                    <span class="text-sm font-medium text-gray-700">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            </form>
        @else
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-shield-alt text-4xl mb-4"></i>
                <p class="text-lg">Select a role to manage menu permissions</p>
                <p class="text-sm mt-2">Choose a role above to view and edit its menu access permissions</p>
            </div>
        @endif
    </div>
</div>

<script>
function showRolePermissions(role) {
    const url = new URL(window.location);
    url.searchParams.set('role', role);
    window.location.href = url.toString();
}

// Auto-check all permissions for superadmin
document.addEventListener('DOMContentLoaded', function() {
    const roleSelect = document.querySelector('input[name="role"]');
    if (roleSelect && roleSelect.value === 'superadmin') {
        const checkboxes = document.querySelectorAll('input[type="checkbox"]');
        checkboxes.forEach(checkbox => {
            checkbox.checked = true;
            checkbox.disabled = true;
        });
    }
});
</script>
@endsection
