<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Purchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'supplier_id',
        'purchase_date',
        'total_amount',
        'discount',
        'tax',
        'grand_total',
        'status',
        'notes',
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'total_amount' => 'decimal:2',
        'discount' => 'decimal:2',
        'tax' => 'decimal:2',
        'grand_total' => 'decimal:2',
    ];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function purchaseDetails(): HasMany
    {
        return $this->hasMany(PurchaseDetail::class);
    }

    protected static function booted()
    {
        static::updated(function ($purchase) {
            if ($purchase->wasChanged('status') && $purchase->status === 'received') {
                foreach ($purchase->purchaseDetails as $detail) {
                    $product = $detail->product;
                    $product->addStock($detail->quantity, 'purchase', 'Purchase #' . $purchase->id);
                }
            }
        });
    }
}
