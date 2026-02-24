<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'action',
        'module',
        'description',
        'ip_address',
        'user_agent',
        'old_values',
        'new_values',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getActionLabelAttribute(): string
    {
        return match($this->action) {
            'create' => 'Created',
            'update' => 'Updated',
            'delete' => 'Deleted',
            'login' => 'Logged In',
            'logout' => 'Logged Out',
            'view' => 'Viewed',
            'export' => 'Exported',
            'print' => 'Printed',
            'send' => 'Sent',
            'approve' => 'Approved',
            'reject' => 'Rejected',
            default => ucfirst($this->action)
        };
    }

    public function getActionColorAttribute(): string
    {
        return match($this->action) {
            'create' => 'green',
            'update' => 'blue',
            'delete' => 'red',
            'login' => 'green',
            'logout' => 'yellow',
            'view' => 'gray',
            'export' => 'purple',
            'print' => 'purple',
            'send' => 'blue',
            'approve' => 'green',
            'reject' => 'red',
            default => 'gray'
        };
    }

    public function getModuleLabelAttribute(): string
    {
        return match($this->module) {
            'products' => 'Products',
            'categories' => 'Categories',
            'customers' => 'Customers',
            'suppliers' => 'Suppliers',
            'purchases' => 'Purchases',
            'sales' => 'Sales',
            'invoices' => 'Invoices',
            'payroll' => 'Payroll',
            'users' => 'Users',
            'financial' => 'Financial Reports',
            'inventory' => 'Inventory',
            default => ucfirst($this->module)
        };
    }

    public static function logActivity($action, $module, $description, $oldValues = null, $newValues = null)
    {
        return static::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'module' => $module,
            'description' => $description,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'old_values' => $oldValues,
            'new_values' => $newValues,
        ]);
    }
}
